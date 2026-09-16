<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Blocks {

    public static function init() {
        // Save special order notes to order during classic & block checkout creation
        add_action('woocommerce_checkout_create_order', array(__CLASS__, 'attach_cart_order_notes'), 10, 2);
        add_action('woocommerce_store_api_checkout_update_order_from_request', array(__CLASS__, 'attach_store_api_order_notes'), 10, 2);
    }

    public static function attach_cart_order_notes($order, $data) {
        if (WC()->session) {
            $notes = WC()->session->get('boostcart_order_notes');
            if (!empty($notes) && empty($order->get_customer_note())) {
                $order->set_customer_note(sanitize_textarea_field($notes));
                WC()->session->__unset('boostcart_order_notes');
            }
        }
    }

    public static function attach_store_api_order_notes($order, $request) {
        if (WC()->session) {
            $notes = WC()->session->get('boostcart_order_notes');
            if (!empty($notes) && empty($order->get_customer_note())) {
                $order->set_customer_note(sanitize_textarea_field($notes));
                WC()->session->__unset('boostcart_order_notes');
            }
        }
    }
}
