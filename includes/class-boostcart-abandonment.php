<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Abandonment {

    public static function get_config() {
        $options = BoostCart_Settings::get_options();
        $enabled = ($options['enable_exit_intent'] ?? 'no') === 'yes';

        if (!$enabled) {
            return array('enabled' => false);
        }

        return array(
            'enabled'          => true,
            'coupon_code'      => sanitize_text_field($options['exit_intent_coupon'] ?? ''),
            'heading'          => !empty($options['exit_intent_heading']) ? $options['exit_intent_heading'] : __('Wait! Don\'t leave your items behind ⏳', 'rs-cart-drawer-for-woocommerce'),
            'message'          => !empty($options['exit_intent_message']) ? $options['exit_intent_message'] : __('Complete your order now and save an extra 5% off! Use code {coupon}', 'rs-cart-drawer-for-woocommerce'),
            'auto_apply'       => ($options['exit_intent_auto_apply'] ?? 'yes') === 'yes',
            'idle_seconds'     => max(10, min(300, absint($options['exit_intent_idle_seconds'] ?? 45)))
        );
    }
}
