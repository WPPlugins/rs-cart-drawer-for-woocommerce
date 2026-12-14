<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Pro {

    public static function is_pro_active() {
        return (bool) apply_filters('boostcart_is_pro_active', false);
    }

    public static function has_feature($feature_name) {
        if (self::is_pro_active()) {
            return true;
        }
        return (bool) apply_filters('boostcart_feature_enabled_' . sanitize_key($feature_name), false);
    }

    public static function get_upgrade_url($campaign = 'admin_tab') {
        $base = apply_filters('boostcart_upgrade_url', 'https://wp.therssoftware.com/plugins/boostcart/');
        return add_query_arg(array(
            'utm_source'   => 'plugin',
            'utm_medium'   => 'wp_admin',
            'utm_campaign' => sanitize_key($campaign)
        ), $base);
    }
}
