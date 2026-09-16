<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Addons {

    public static function init() {
        // Calculate fees dynamically in cart
        add_action('woocommerce_cart_calculate_fees', array(__CLASS__, 'calculate_addon_fees'));

        // Attach addon details to order line items/notes on checkout
        add_action('woocommerce_checkout_create_order', array(__CLASS__, 'attach_addons_to_order'), 10, 2);
    }

    public static function is_addon_entitled($addon_id) {
        return true;
    }

    public static function get_available_addons() {
        $options = BoostCart_Settings::get_options();

        $addons = array(
            'shipping_protection' => array(
                'id'          => 'shipping_protection',
                'title'       => !empty($options['addon_shipping_protection_title']) ? $options['addon_shipping_protection_title'] : __('Shipping Protection', 'rs-cart-drawer-for-woocommerce'),
                'desc'        => !empty($options['addon_shipping_protection_desc']) ? $options['addon_shipping_protection_desc'] : __('Protects against transit loss, damage, or theft.', 'rs-cart-drawer-for-woocommerce'),
                'price'       => floatval($options['addon_shipping_protection_price'] ?? 1.99),
                'icon'        => '🛡️',
                'enabled'     => ($options['enable_shipping_protection'] ?? 'yes') === 'yes',
                'is_pro'      => false,
                'taxable'     => false
            ),
            'gift_wrap' => array(
                'id'          => 'gift_wrap',
                'title'       => !empty($options['addon_gift_wrap_title']) ? $options['addon_gift_wrap_title'] : __('Premium Gift Wrap', 'rs-cart-drawer-for-woocommerce'),
                'desc'        => !empty($options['addon_gift_wrap_desc']) ? $options['addon_gift_wrap_desc'] : __('Includes gift box, ribbon, and card.', 'rs-cart-drawer-for-woocommerce'),
                'price'       => floatval($options['addon_gift_wrap_price'] ?? 4.99),
                'icon'        => '🎁',
                'enabled'     => ($options['enable_gift_wrap'] ?? 'no') === 'yes',
                'is_pro'      => false,
                'taxable'     => true
            ),
            'priority_dispatch' => array(
                'id'          => 'priority_dispatch',
                'title'       => !empty($options['addon_priority_dispatch_title']) ? $options['addon_priority_dispatch_title'] : __('VIP Priority Dispatch', 'rs-cart-drawer-for-woocommerce'),
                'desc'        => !empty($options['addon_priority_dispatch_desc']) ? $options['addon_priority_dispatch_desc'] : __('Jumps your order to the front of the packing queue.', 'rs-cart-drawer-for-woocommerce'),
                'price'       => floatval($options['addon_priority_dispatch_price'] ?? 2.99),
                'icon'        => '⚡',
                'enabled'     => ($options['enable_priority_dispatch'] ?? 'no') === 'yes',
                'is_pro'      => false,
                'taxable'     => false
            )
        );

        return apply_filters('boostcart_available_addons', $addons);
    }

    public static function get_active_addons() {
        if (!WC()->session) {
            return array();
        }
        return WC()->session->get('boostcart_active_addons', array());
    }

    public static function set_addon_state($addon_id, $is_active) {
        if (!WC()->session) {
            return false;
        }

        if ($is_active && !self::is_addon_entitled($addon_id)) {
            return false;
        }

        $active = self::get_active_addons();
        if ($is_active) {
            if (!in_array($addon_id, $active, true)) {
                $active[] = sanitize_key($addon_id);
            }
        } else {
            $active = array_values(array_diff($active, array(sanitize_key($addon_id))));
        }

        WC()->session->set('boostcart_active_addons', $active);
        return $active;
    }

    public static function calculate_addon_fees($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }

        if ($cart->is_empty()) {
            return;
        }

        $available = self::get_available_addons();
        $active = self::get_active_addons();

        foreach ($active as $addon_id) {
            if (isset($available[$addon_id]) && $available[$addon_id]['enabled'] && self::is_addon_entitled($addon_id)) {
                $item = $available[$addon_id];
                $price = floatval($item['price']);
                if ($price > 0) {
                    $cart->add_fee(
                        $item['icon'] . ' ' . $item['title'],
                        $price,
                        $item['taxable'],
                        'standard'
                    );
                }
            }
        }
    }

    public static function attach_addons_to_order($order, $data) {
        $active = self::get_active_addons();
        if (!empty($active)) {
            $available = self::get_available_addons();
            $applied_names = array();

            foreach ($active as $addon_id) {
                if (isset($available[$addon_id]) && self::is_addon_entitled($addon_id)) {
                    $applied_names[] = $available[$addon_id]['title'];
                }
            }

            if (!empty($applied_names)) {
                $order->update_meta_data('_boostcart_addons', implode(', ', $applied_names));
                // Clear session after checkout
                if (WC()->session) {
                    WC()->session->__unset('boostcart_active_addons');
                }
            }
        }
    }

    public static function get_addons_payload() {
        $available = self::get_available_addons();
        $active = self::get_active_addons();
        $list = array();

        foreach ($available as $key => $addon) {
            if ($addon['enabled']) {
                $list[] = array(
                    'id'          => $addon['id'],
                    'title'       => $addon['title'],
                    'desc'        => $addon['desc'],
                    'price'       => $addon['price'],
                    'price_html'  => wc_price($addon['price']),
                    'icon'        => $addon['icon'],
                    'is_active'   => in_array($addon['id'], $active, true)
                );
            }
        }

        return $list;
    }
}
