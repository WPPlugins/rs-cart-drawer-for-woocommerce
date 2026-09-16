<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Checkout order bump (Pro): a one-click add-on offer rendered on the checkout
 * page. Shopper ticks the box, product is added at a discounted price via a
 * fee-style adjustment handled through cart item pricing filters.
 */
class BoostCart_OrderBump {

    const BUMP_FLAG = 'boostcart_order_bump';

    public static function init() {
        $options = BoostCart_Settings::get_options();
        if (($options['enable_order_bump'] ?? 'no') !== 'yes' || absint($options['order_bump_product_id'] ?? 0) <= 0) {
            return;
        }

        // Render bump on both shortcode and block checkout.
        add_action('woocommerce_review_order_before_submit', array(__CLASS__, 'render_bump'));
        add_action('woocommerce_after_order_notes', array(__CLASS__, 'render_bump_fallback'));

        // Toggle handling.
        add_action('wp_ajax_boostcart_toggle_bump', array(__CLASS__, 'handle_toggle'));
        add_action('wp_ajax_nopriv_boostcart_toggle_bump', array(__CLASS__, 'handle_toggle'));

        // Discounted pricing while bump is active.
        add_action('woocommerce_before_calculate_totals', array(__CLASS__, 'apply_bump_pricing'), 20);

        // Attribution + cleanup at checkout.
        add_action('woocommerce_checkout_create_order', array(__CLASS__, 'attach_to_order'), 20, 2);
    }

    private static function get_bump_product_id() {
        $options = BoostCart_Settings::get_options();
        $product_id = absint($options['order_bump_product_id']);
        $product = $product_id ? wc_get_product($product_id) : false;

        if (!$product || !$product->is_purchasable() || !$product->is_type('simple')) {
            return 0;
        }
        return $product_id;
    }

    public static function render_bump() {
        self::render();
    }

    /**
     * Fallback hook position for themes that don't fire review_order_before_submit.
     * Guarded so it never renders twice.
     */
    public static function render_bump_fallback() {
        if (did_action('woocommerce_review_order_before_submit') === 0) {
            self::render();
        }
    }

    private static function render() {
        $product_id = self::get_bump_product_id();
        if (!$product_id || !WC()->cart) {
            return;
        }

        // Don't show the bump for a product already naturally in the cart as a standard item.
        foreach (WC()->cart->get_cart() as $item) {
            if (absint($item['product_id']) === $product_id && empty($item[self::BUMP_FLAG])) {
                return;
            }
        }

        $product  = wc_get_product($product_id);
        $options  = BoostCart_Settings::get_options();

        $regular_price   = floatval($product->get_price());
        $discount_pct    = max(0, min(90, floatval($options['order_bump_discount_percent'])));
        $discounted      = $regular_price * (1 - ($discount_pct / 100));
        $message         = str_replace('{product}', '<strong>' . esc_html($product->get_name()) . '</strong>', esc_html($options['order_bump_message']));
        $checked         = (bool) WC()->session->get(self::BUMP_FLAG);

        ?>
        <div class="boostcart-order-bump" id="boostcart-order-bump">
            <label class="boostcart-order-bump-label">
                <input type="checkbox"
                       id="boostcart-order-bump-checkbox"
                       <?php checked($checked); ?> />
                <span class="boostcart-order-bump-box-text">
                    <strong><?php echo esc_html($options['order_bump_title']); ?></strong>
                    <span class="boostcart-order-bump-message"><?php echo wp_kses_post($message); ?>
                        <em class="boostcart-order-bump-price">
                            <del><?php echo wp_kses_post(wc_price($regular_price)); ?></del>
                            <?php echo wp_kses_post(wc_price($discounted)); ?>
                        </em>
                    </span>
                </span>
            </label>
        </div>
        <?php
    }

    public static function handle_toggle() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        if (!WC()->session || !WC()->cart) {
            wp_send_json_error();
        }

        $is_active  = isset($_POST['is_active']) && $_POST['is_active'] === 'true';
        $product_id = self::get_bump_product_id();
        WC()->session->set(self::BUMP_FLAG, $is_active);

        if ($is_active) {
            if ($product_id && !self::cart_has_bump()) {
                WC()->cart->add_to_cart($product_id, 1, 0, array(), array(self::BUMP_FLAG => true));
            }
            BoostCart_Stats::track('order_bump_added');
            $product = $product_id ? wc_get_product($product_id) : null;
            BoostCart_Stats::record_touch('bump', $product ? floatval($product->get_price()) : 0.0);
        } else {
            foreach (WC()->cart->get_cart() as $key => $item) {
                if (!empty($item[self::BUMP_FLAG]) || ($product_id && absint($item['product_id']) === $product_id)) {
                    WC()->cart->remove_cart_item($key);
                }
            }
        }

        WC()->cart->calculate_totals();
        wp_send_json_success(array('message' => __('Updated.', 'rs-cart-drawer-for-woocommerce')));
    }

    private static function cart_has_bump() {
        if (!WC()->cart) {
            return false;
        }
        $product_id = self::get_bump_product_id();
        foreach (WC()->cart->get_cart() as $item) {
            if (!empty($item[self::BUMP_FLAG]) || (absint($item['product_id']) === $product_id && (bool) WC()->session->get(self::BUMP_FLAG))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Tag the bumped cart item and zero/discount its price.
     */
    public static function apply_bump_pricing($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }
        if (!WC()->session) {
            return;
        }

        $active = (bool) WC()->session->get(self::BUMP_FLAG);
        if (!$active) {
            return;
        }

        $product_id = self::get_bump_product_id();
        if (!$product_id) {
            return;
        }

        $options       = BoostCart_Settings::get_options();
        $discount_pct  = max(0, min(90, floatval($options['order_bump_discount_percent'])));

        foreach ($cart->get_cart() as $key => $item) {
            if (absint($item['product_id']) !== $product_id) {
                continue;
            }
            if ($discount_pct > 0) {
                $price = floatval($item['data']->get_price());
                $item['data']->set_price($price * (1 - ($discount_pct / 100)));
            }
        }
    }

    public static function attach_to_order($order, $data = array()) {
        if (WC()->session && (bool) WC()->session->get(self::BUMP_FLAG)) {
            $order->update_meta_data('_boostcart_order_bump', 'yes');
            WC()->session->__unset(self::BUMP_FLAG);
        }
    }
}
