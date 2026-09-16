<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Ajax {

    public static function init() {
        $actions = array(
            'boostcart_get_cart',
            'boostcart_update_quantity',
            'boostcart_remove_item',
            'boostcart_apply_coupon',
            'boostcart_remove_coupon',
            'boostcart_add_upsell',
            'boostcart_save_notes',
            'boostcart_toggle_addon'
        );

        foreach ($actions as $action) {
            add_action('wp_ajax_' . $action, array(__CLASS__, str_replace('boostcart_', 'handle_', $action)));
            add_action('wp_ajax_nopriv_' . $action, array(__CLASS__, str_replace('boostcart_', 'handle_', $action)));
        }
    }

    public static function handle_get_cart() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');
        wp_send_json_success(self::get_cart_payload());
    }

    public static function handle_update_quantity() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field(wp_unslash($_POST['cart_item_key'])) : '';
        $quantity = isset($_POST['quantity']) ? max(0, intval($_POST['quantity'])) : 1;

        if (!$cart_item_key || !isset(WC()->cart->get_cart()[$cart_item_key])) {
            wp_send_json_error(array('message' => __('Cart item not found.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        if ($quantity === 0) {
            WC()->cart->remove_cart_item($cart_item_key);
        } else {
            $cart_item = WC()->cart->get_cart()[$cart_item_key];
            $product   = $cart_item['data'];
            $max_qty   = $product ? $product->get_max_purchase_quantity() : -1;
            
            if ($max_qty > 0 && $quantity > $max_qty) {
                $quantity = $max_qty;
            }

            WC()->cart->set_quantity($cart_item_key, $quantity, true);
        }

        WC()->cart->calculate_totals();
        wp_send_json_success(self::get_cart_payload());
    }

    public static function handle_remove_item() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field(wp_unslash($_POST['cart_item_key'])) : '';
        if (!$cart_item_key || !isset(WC()->cart->get_cart()[$cart_item_key])) {
            wp_send_json_error(array('message' => __('Cart item not found.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        WC()->cart->remove_cart_item($cart_item_key);
        WC()->cart->calculate_totals();
        wp_send_json_success(self::get_cart_payload());
    }

    public static function handle_apply_coupon() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $coupon_code = isset($_POST['coupon_code']) ? sanitize_text_field(wp_unslash($_POST['coupon_code'])) : '';
        if (empty($coupon_code)) {
            wp_send_json_error(array('message' => __('Please enter a coupon code.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        if (WC()->cart->has_discount($coupon_code)) {
            wp_send_json_error(array('message' => __('Coupon already applied.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        $applied = WC()->cart->apply_coupon($coupon_code);
        if ($applied) {
            WC()->cart->calculate_totals();
            wp_send_json_success(array_merge(
                array('message' => __('Coupon applied successfully!', 'rs-cart-drawer-for-woocommerce')),
                self::get_cart_payload()
            ));
        } else {
            $errors = wc_get_notices('error');
            wc_clear_notices();
            $msg = !empty($errors) ? wp_strip_all_tags($errors[0]['notice']) : __('Invalid coupon code.', 'rs-cart-drawer-for-woocommerce');
            wp_send_json_error(array('message' => $msg));
        }
    }

    public static function handle_remove_coupon() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $coupon_code = isset($_POST['coupon_code']) ? sanitize_text_field(wp_unslash($_POST['coupon_code'])) : '';
        if (!$coupon_code) {
            wp_send_json_error(array('message' => __('Coupon code missing.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        WC()->cart->remove_coupon($coupon_code);
        WC()->cart->calculate_totals();
        wp_send_json_success(array_merge(
            array('message' => __('Coupon removed.', 'rs-cart-drawer-for-woocommerce')),
            self::get_cart_payload()
        ));
    }

    public static function handle_add_upsell() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        if (!$product_id) {
            wp_send_json_error(array('message' => __('Invalid product.', 'rs-cart-drawer-for-woocommerce')));
            return;
        }

        $added = WC()->cart->add_to_cart($product_id, 1);
        if ($added) {
            WC()->cart->calculate_totals();
            $product = wc_get_product($product_id);
            BoostCart_Stats::track('upsell_added', $product ? floatval($product->get_price()) : 0.0);
            $touches = BoostCart_Stats::get_touches();
            $upsells = isset($touches['upsells']) && is_array($touches['upsells']) ? $touches['upsells'] : array();
            $upsells[] = $product_id;
            BoostCart_Stats::record_touch('upsells', array_unique($upsells));
            wp_send_json_success(array_merge(
                array('message' => __('Item added to cart!', 'rs-cart-drawer-for-woocommerce')),
                self::get_cart_payload()
            ));
        } else {
            $errors = wc_get_notices('error');
            wc_clear_notices();
            $msg = !empty($errors) ? wp_strip_all_tags($errors[0]['notice']) : __('Could not add product to cart.', 'rs-cart-drawer-for-woocommerce');
            wp_send_json_error(array('message' => $msg));
        }
    }

    public static function handle_save_notes() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $notes = isset($_POST['notes']) ? sanitize_textarea_field(wp_unslash($_POST['notes'])) : '';
        if (WC()->session) {
            WC()->session->set('boostcart_order_notes', $notes);
        }
        wp_send_json_success(array('message' => __('Notes saved.', 'rs-cart-drawer-for-woocommerce')));
    }

    public static function handle_toggle_addon() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $addon_id = isset($_POST['addon_id']) ? sanitize_key($_POST['addon_id']) : '';
        $is_active = isset($_POST['is_active']) && $_POST['is_active'] === 'true';

        if (!$addon_id) {
            wp_send_json_error(array('message' => __('Invalid add-on.', 'rs-cart-drawer-for-woocommerce')));
        }

        BoostCart_Addons::set_addon_state($addon_id, $is_active);
        WC()->cart->calculate_totals();

        if ($is_active) {
            $available = BoostCart_Addons::get_available_addons();
            $price     = isset($available[$addon_id]['price']) ? floatval($available[$addon_id]['price']) : 0.0;
            BoostCart_Stats::track('addon_attached', $price);

            $touches = BoostCart_Stats::get_touches();
            $addons  = isset($touches['addons']) && is_array($touches['addons']) ? $touches['addons'] : array();
            if (!in_array($addon_id, $addons, true)) {
                $addons[] = $addon_id;
            }
            BoostCart_Stats::record_touch('addons', $addons);
        }

        wp_send_json_success(array_merge(
            array('message' => __('Add-on updated.', 'rs-cart-drawer-for-woocommerce')),
            self::get_cart_payload()
        ));
    }

    public static function get_cart_payload() {
        $cart = WC()->cart;
        $count = $cart ? $cart->get_cart_contents_count() : 0;
        $subtotal = $cart ? $cart->get_cart_subtotal() : wc_price(0);
        $total = $cart ? $cart->get_total() : wc_price(0);
        $is_empty = !$cart || $cart->is_empty();

        // Render HTML content of items list
        ob_start();
        boostcart_get_template('cart-drawer.php');
        $drawer_html = ob_get_clean();

        return array(
            'count'       => $count,
            'subtotal'    => $subtotal,
            'total'       => $total,
            'is_empty'    => $is_empty,
            'drawer_html' => $drawer_html,
            'rewards'     => BoostCart_Rewards::get_reward_status(),
            'timer'       => BoostCart_Timer::get_timer_config(),
            'upsells'     => BoostCart_Upsells::get_in_cart_upsells(),
            'addons'      => BoostCart_Addons::get_addons_payload(),
            'abandonment' => BoostCart_Abandonment::get_config()
        );
    }
}
