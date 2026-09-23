<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Settings {

    private static $option_key = 'boostcart_options';

    public static function get_defaults() {
        return array(
            // General
            'enable_drawer'            => 'yes',
            'auto_open_on_add'         => 'yes',
            'suppress_theme_cart'      => 'yes',
            'drawer_position'          => 'right',
            'enable_floating_button'   => 'yes',
            'floating_button_position' => 'bottom-right',
            'show_cart_on_pages'       => 'all', // 'all', 'shop_only', 'exclude_cart_checkout'
            'show_item_sku'            => 'no',
            'show_item_total'          => 'yes',
            'enable_quantity_buttons'  => 'yes',
            'enable_item_remove'       => 'yes',
            'enable_coupon_form'       => 'yes',
            'enable_order_notes'       => 'no',
            'show_view_cart_btn'       => 'yes',
            'show_checkout_btn'        => 'yes',
            'empty_cart_button_text'   => 'Start Shopping',
            'empty_cart_button_url'    => '',

            // Design & Colors
            'accent_color'             => '#2563eb',
            'primary_color'            => '#2563eb',
            'drawer_bg_color'          => '#ffffff',
            'drawer_text_color'        => '#0f172a',
            'header_bg_color'          => '#ffffff',
            'header_text_color'        => '#0f172a',
            'checkout_btn_bg'          => '#2563eb',
            'checkout_btn_text'        => '#ffffff',
            'view_cart_button_bg'      => '#f1f5f9',
            'view_cart_button_text'    => '#0f172a',
            'drawer_width'             => 420,
            'border_radius'            => 12,

            // Multi-Tier Rewards Progress Bar
            'enable_rewards_bar'       => 'yes',
            'reward_tier1_enabled'     => 'yes',
            'reward_tier1_goal'        => 50.00,
            'reward_tier1_type'        => 'free_shipping',
            'reward_tier1_title'       => 'Free Shipping',
            'reward_tier2_enabled'     => 'yes',
            'reward_tier2_goal'        => 80.00,
            'reward_tier2_type'        => 'discount_percent',
            'reward_tier2_discount'    => 10.00,
            'reward_tier2_title'       => '10% Discount',
            'reward_tier3_enabled'     => 'no',
            'reward_tier3_goal'        => 120.00,
            'reward_tier3_type'        => 'free_gift',
            'reward_tier3_gift_product_id' => 0,
            'reward_tier3_title'       => 'Free Gift',
            'progress_bar_color'       => '#10b981',
            'progress_bar_bg'          => '#e2e8f0',

            // In-Cart Upsells / Cross-Sells
            'enable_upsells'           => 'yes',
            'upsell_title'             => 'Frequently Bought Together',
            'upsell_source'            => 'bestsellers',
            'custom_upsell_product_ids'=> array(),
            'max_upsells'              => 4,
            'enable_upsell_discount'   => 'no',
            'upsell_discount_percent'  => 10,

            // 1-Click Micro Add-Ons
            'enable_shipping_protection'       => 'yes',
            'addon_shipping_protection_title'  => 'Shipping Protection',
            'addon_shipping_protection_desc'   => 'Protects against transit loss, damage, or theft.',
            'addon_shipping_protection_price'  => 1.99,

            'enable_gift_wrap'                 => 'no',
            'addon_gift_wrap_title'            => 'Premium Gift Wrap',
            'addon_gift_wrap_desc'             => 'Includes gift box, ribbon, and card.',
            'addon_gift_wrap_price'            => 4.99,

            'enable_priority_dispatch'         => 'no',
            'addon_priority_dispatch_title'    => 'VIP Priority Dispatch',
            'addon_priority_dispatch_desc'     => 'Jumps your order to the front of the packing queue.',
            'addon_priority_dispatch_price'    => 2.99,

            // Abandonment Saver & Express Checkout
            'enable_exit_intent'               => 'yes',
            'exit_intent_heading'              => 'Wait! Don\'t leave your items behind ⏳',
            'exit_intent_message'              => 'Complete your order now and save an extra 5% off! Code: FAST5',
            'exit_intent_coupon'               => 'FAST5',
            'exit_intent_auto_apply'           => 'yes',
            'exit_intent_idle_seconds'         => 45,
            'enable_express_checkout'          => 'yes',

            // Urgency Timer
            'enable_timer'             => 'yes',
            'timer_duration'           => 10,
            'timer_message'            => 'Items in your cart are reserved for {timer} minutes!',
            'timer_text'               => 'Items in your cart are reserved for {timer} minutes!',
            'timer_bg_color'           => '#fef3c7',
            'timer_text_color'         => '#92400e',

            // Email Capture & Abandonment Leads
            'enable_email_capture'         => 'yes',
            'email_capture_heading'        => 'Wait! Save your cart & get 5% off',
            'email_capture_message'        => 'Enter your email and we will send you a code for 5% off, plus a link to your saved cart.',
            'email_capture_button_text'    => 'Send Me My Discount',
            'enable_esp_sync'              => 'no',
            'esp_provider'                 => '', // '' | klaviyo | mailchimp
            'esp_api_key'                  => '',
            'esp_list_id'                  => '',

            // Checkout Order Bump (Pro)
            'enable_order_bump'            => 'no',
            'order_bump_product_id'        => 0,
            'order_bump_title'             => 'Add a special touch!',
            'order_bump_message'           => 'Would you like to add {product} at a special price?',
            'order_bump_discount_percent'  => 15,

            // Conversion Tracking / Pixels
            'enable_pixel_events'          => 'no',
            'ga4_measurement_id'           => '',
            'meta_pixel_id'                => '',
        );
    }

    public static function init_defaults() {
        if (false === get_option(self::$option_key)) {
            update_option(self::$option_key, self::get_defaults());
        }
    }

    public static function get_options() {
        $defaults = self::get_defaults();
        $stored   = get_option(self::$option_key, array());

        // One-time migration of legacy duplicate keys.
        if (isset($stored['timer_minutes']) || isset($stored['upsells_heading']) || isset($stored['checkout_button_bg'])) {
            if (isset($stored['timer_minutes']) && !isset($stored['timer_duration'])) {
                $stored['timer_duration'] = $stored['timer_minutes'];
            }
            if (isset($stored['upsells_heading']) && !isset($stored['upsell_title'])) {
                $stored['upsell_title'] = $stored['upsells_heading'];
            }
            if (isset($stored['checkout_button_bg']) && !isset($stored['checkout_btn_bg'])) {
                $stored['checkout_btn_bg'] = $stored['checkout_button_bg'];
            }
            if (isset($stored['checkout_button_text']) && !isset($stored['checkout_btn_text'])) {
                $stored['checkout_btn_text'] = $stored['checkout_button_text'];
            }
            foreach (array('timer_minutes', 'upsells_heading', 'upsells_source', 'reward_tier2_amount', 'checkout_button_bg', 'checkout_button_text') as $legacy) {
                unset($stored[$legacy]);
            }
            update_option(self::$option_key, $stored);
        }

        $options = wp_parse_args($stored, $defaults);

        // Sanitize numbers and flags
        $options['drawer_width']  = max(300, min(600, absint($options['drawer_width'])));
        $options['border_radius'] = max(0, min(30, absint($options['border_radius'] ?? 12)));
        $options['reward_tier1_goal'] = max(0, floatval($options['reward_tier1_goal']));
        $options['reward_tier2_goal'] = max(0, floatval($options['reward_tier2_goal']));
        $options['reward_tier3_goal'] = max(0, floatval($options['reward_tier3_goal']));
        $options['max_upsells']   = max(1, min(10, absint($options['max_upsells'])));
        $options['timer_duration'] = max(1, min(60, absint($options['timer_duration'] ?? 10)));
        $options['addon_shipping_protection_price'] = max(0, floatval($options['addon_shipping_protection_price']));
        $options['addon_gift_wrap_price']           = max(0, floatval($options['addon_gift_wrap_price']));
        $options['addon_priority_dispatch_price']   = max(0, floatval($options['addon_priority_dispatch_price']));

        return apply_filters('boostcart_settings_options', $options);
    }

    public static function get_option($key, $default = '') {
        $options = self::get_options();
        return isset($options[$key]) ? $options[$key] : $default;
    }

    public static function register_menu() {
        add_submenu_page(
            'woocommerce',
            __('BoostCart Settings', 'rs-cart-drawer-for-woocommerce'),
            __('BoostCart', 'rs-cart-drawer-for-woocommerce'),
            'manage_woocommerce',
            'boostcart-settings',
            array(__CLASS__, 'render_settings_page')
        );
    }

    public static function init_settings() {
        register_setting('boostcart_settings_group', self::$option_key, array(
            'type'              => 'array',
            'sanitize_callback' => array(__CLASS__, 'sanitize_options'),
        ));
    }

    public static function sanitize_options($input) {
        if (!is_array($input)) {
            return self::get_options();
        }

        $defaults    = self::get_options();
        $stored      = get_option(self::$option_key, $defaults);
        $current     = is_array($stored) ? $stored : $defaults;
        $tab         = isset($input['boostcart_tab']) ? sanitize_key($input['boostcart_tab']) : '';
        $new_options = $current;

        // General tab
        if ($tab === 'general' || empty($tab)) {
            if ($tab === 'general' || isset($input['enable_drawer'])) {
                $new_options['enable_drawer']            = (!empty($input['enable_drawer']) && in_array($input['enable_drawer'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['auto_open_on_add'])) {
                $new_options['auto_open_on_add']         = (!empty($input['auto_open_on_add']) && in_array($input['auto_open_on_add'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['suppress_theme_cart'])) {
                $new_options['suppress_theme_cart']      = (!empty($input['suppress_theme_cart']) && in_array($input['suppress_theme_cart'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['drawer_position'])) {
                $raw_drawer_pos = sanitize_key($input['drawer_position']);
                $new_options['drawer_position']          = in_array($raw_drawer_pos, array('right', 'left'), true) ? $raw_drawer_pos : 'right';
            }
            if ($tab === 'general' || isset($input['enable_floating_button'])) {
                $new_options['enable_floating_button']   = (!empty($input['enable_floating_button']) && in_array($input['enable_floating_button'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['floating_button_position'])) {
                $raw_btn_pos = sanitize_key($input['floating_button_position']);
                $new_options['floating_button_position'] = in_array($raw_btn_pos, array('bottom-right', 'bottom-left', 'middle-right', 'middle-left'), true) ? $raw_btn_pos : 'bottom-right';
            }
            if (isset($input['show_cart_on_pages'])) {
                $raw_pages = sanitize_key($input['show_cart_on_pages']);
                $new_options['show_cart_on_pages']       = in_array($raw_pages, array('all', 'shop_only', 'exclude_cart_checkout'), true) ? $raw_pages : 'all';
            }
            if ($tab === 'general' || isset($input['show_item_sku'])) {
                $new_options['show_item_sku']            = (!empty($input['show_item_sku']) && in_array($input['show_item_sku'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['show_item_total'])) {
                $new_options['show_item_total']          = (!empty($input['show_item_total']) && in_array($input['show_item_total'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['enable_quantity_buttons'])) {
                $new_options['enable_quantity_buttons']  = (!empty($input['enable_quantity_buttons']) && in_array($input['enable_quantity_buttons'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['enable_item_remove'])) {
                $new_options['enable_item_remove']       = (!empty($input['enable_item_remove']) && in_array($input['enable_item_remove'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['enable_coupon_form'])) {
                $new_options['enable_coupon_form']       = (!empty($input['enable_coupon_form']) && in_array($input['enable_coupon_form'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['enable_order_notes'])) {
                $new_options['enable_order_notes']       = (!empty($input['enable_order_notes']) && in_array($input['enable_order_notes'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['show_view_cart_btn'])) {
                $new_options['show_view_cart_btn']       = (!empty($input['show_view_cart_btn']) && in_array($input['show_view_cart_btn'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'general' || isset($input['show_checkout_btn'])) {
                $new_options['show_checkout_btn']        = (!empty($input['show_checkout_btn']) && in_array($input['show_checkout_btn'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['empty_cart_button_text'])) {
                $new_options['empty_cart_button_text']   = sanitize_text_field($input['empty_cart_button_text']);
            }
            if (isset($input['empty_cart_button_url'])) {
                $new_options['empty_cart_button_url']    = esc_url_raw($input['empty_cart_button_url']);
            }
        }

        // Design tab
        if ($tab === 'design' || empty($tab)) {
            if (isset($input['primary_color'])) {
                $new_options['primary_color']        = sanitize_hex_color($input['primary_color']) ?: '#2563eb';
                $new_options['accent_color']         = $new_options['primary_color'];
            }
            if (isset($input['checkout_btn_bg'])) {
                $new_options['checkout_btn_bg']      = sanitize_hex_color($input['checkout_btn_bg']) ?: '#2563eb';
            }
            if (isset($input['checkout_btn_text'])) {
                $new_options['checkout_btn_text']    = sanitize_hex_color($input['checkout_btn_text']) ?: '#ffffff';
            }
            if (isset($input['view_cart_button_bg'])) {
                $new_options['view_cart_button_bg']  = sanitize_hex_color($input['view_cart_button_bg']) ?: '#f1f5f9';
            }
            if (isset($input['view_cart_button_text'])) {
                $new_options['view_cart_button_text']= sanitize_hex_color($input['view_cart_button_text']) ?: '#0f172a';
            }
            if (isset($input['progress_bar_color'])) {
                $new_options['progress_bar_color']   = sanitize_hex_color($input['progress_bar_color']) ?: '#10b981';
            }
            if (isset($input['drawer_width'])) {
                $new_options['drawer_width']         = max(300, min(600, absint($input['drawer_width'])));
            }
            if (isset($input['border_radius'])) {
                $new_options['border_radius']        = max(0, min(30, absint($input['border_radius'])));
            }
        }

        // Rewards tab
        if ($tab === 'rewards' || empty($tab)) {
            if ($tab === 'rewards' || isset($input['enable_rewards_bar'])) {
                $new_options['enable_rewards_bar']       = (!empty($input['enable_rewards_bar']) && in_array($input['enable_rewards_bar'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'rewards' || isset($input['reward_tier1_enabled'])) {
                $new_options['reward_tier1_enabled']     = (!empty($input['reward_tier1_enabled']) && in_array($input['reward_tier1_enabled'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['reward_tier1_goal'])) {
                $new_options['reward_tier1_goal']        = max(0, floatval($input['reward_tier1_goal']));
            }
            if (isset($input['reward_tier1_title'])) {
                $new_options['reward_tier1_title']       = sanitize_text_field($input['reward_tier1_title']);
            }
            if ($tab === 'rewards' || isset($input['reward_tier2_enabled'])) {
                $new_options['reward_tier2_enabled']     = (!empty($input['reward_tier2_enabled']) && in_array($input['reward_tier2_enabled'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['reward_tier2_goal'])) {
                $new_options['reward_tier2_goal']        = max(0, floatval($input['reward_tier2_goal']));
            }
            if (isset($input['reward_tier2_discount'])) {
                $new_options['reward_tier2_discount']    = max(1, min(100, floatval($input['reward_tier2_discount'])));
            }
            if ($tab === 'rewards' || isset($input['reward_tier3_enabled'])) {
                $new_options['reward_tier3_enabled']     = (!empty($input['reward_tier3_enabled']) && in_array($input['reward_tier3_enabled'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['reward_tier3_goal'])) {
                $new_options['reward_tier3_goal']        = max(0, floatval($input['reward_tier3_goal']));
            }
            if (isset($input['reward_tier3_gift_product_id'])) {
                $new_options['reward_tier3_gift_product_id'] = absint($input['reward_tier3_gift_product_id']);
            }
            if (isset($input['reward_tier3_title'])) {
                $new_options['reward_tier3_title']       = sanitize_text_field($input['reward_tier3_title']);
            }
        }

        // Upsells tab
        if ($tab === 'upsells' || empty($tab)) {
            if ($tab === 'upsells' || isset($input['enable_upsells'])) {
                $new_options['enable_upsells']           = (!empty($input['enable_upsells']) && in_array($input['enable_upsells'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['upsell_title'])) {
                $new_options['upsell_title']             = sanitize_text_field($input['upsell_title']);
            }
            if (isset($input['upsell_source'])) {
                $raw_upsell_src = sanitize_key($input['upsell_source']);
                $new_options['upsell_source']            = in_array($raw_upsell_src, array('bestsellers', 'categories', 'related', 'custom', 'frequently_bought_together'), true) ? $raw_upsell_src : 'bestsellers';
            }
            if (isset($input['custom_upsell_product_ids'])) {
                $raw_custom = is_array($input['custom_upsell_product_ids']) ? implode(',', $input['custom_upsell_product_ids']) : sanitize_text_field($input['custom_upsell_product_ids']);
                $new_options['custom_upsell_product_ids'] = array_filter(array_map('absint', explode(',', $raw_custom)));
            }
            if (isset($input['max_upsells'])) {
                $new_options['max_upsells'] = max(1, min(10, absint($input['max_upsells'])));
            }
            if ($tab === 'upsells' || isset($input['enable_upsell_discount'])) {
                $new_options['enable_upsell_discount']  = (!empty($input['enable_upsell_discount']) && in_array($input['enable_upsell_discount'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['upsell_discount_percent'])) {
                $new_options['upsell_discount_percent'] = max(1, min(90, absint($input['upsell_discount_percent'])));
            }
        }

        // Order Bump tab
        if ($tab === 'orderbump' || empty($tab)) {
            if ($tab === 'orderbump' || isset($input['enable_order_bump'])) {
                $new_options['enable_order_bump']           = (!empty($input['enable_order_bump']) && in_array($input['enable_order_bump'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['order_bump_product_id'])) {
                $new_options['order_bump_product_id']       = absint($input['order_bump_product_id']);
            }
            if (isset($input['order_bump_title'])) {
                $new_options['order_bump_title']            = sanitize_text_field($input['order_bump_title']);
            }
            if (isset($input['order_bump_message'])) {
                $new_options['order_bump_message']          = sanitize_text_field($input['order_bump_message']);
            }
            if (isset($input['order_bump_discount_percent'])) {
                $new_options['order_bump_discount_percent'] = max(0, min(90, floatval($input['order_bump_discount_percent'])));
            }
        }

        // Leads tab
        if ($tab === 'leads' || empty($tab)) {
            if ($tab === 'leads' || isset($input['enable_exit_intent'])) {
                $new_options['enable_exit_intent']              = (!empty($input['enable_exit_intent']) && in_array($input['enable_exit_intent'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['exit_intent_heading'])) {
                $new_options['exit_intent_heading']             = sanitize_text_field($input['exit_intent_heading']);
            }
            if (isset($input['exit_intent_message'])) {
                $new_options['exit_intent_message']             = sanitize_textarea_field($input['exit_intent_message']);
            }
            if (isset($input['exit_intent_coupon'])) {
                $new_options['exit_intent_coupon']              = sanitize_text_field($input['exit_intent_coupon']);
            }
            if ($tab === 'leads' || isset($input['exit_intent_auto_apply'])) {
                $new_options['exit_intent_auto_apply']          = (!empty($input['exit_intent_auto_apply']) && in_array($input['exit_intent_auto_apply'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['exit_intent_idle_seconds'])) {
                $new_options['exit_intent_idle_seconds']        = max(5, min(180, absint($input['exit_intent_idle_seconds'])));
            }
            if ($tab === 'leads' || isset($input['enable_express_checkout'])) {
                $new_options['enable_express_checkout']         = (!empty($input['enable_express_checkout']) && in_array($input['enable_express_checkout'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($tab === 'leads' || isset($input['enable_email_capture'])) {
                $new_options['enable_email_capture']            = (!empty($input['enable_email_capture']) && in_array($input['enable_email_capture'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['email_capture_heading'])) {
                $new_options['email_capture_heading']           = sanitize_text_field($input['email_capture_heading']);
            }
            if (isset($input['email_capture_message'])) {
                $new_options['email_capture_message']           = sanitize_textarea_field($input['email_capture_message']);
            }
            if (isset($input['email_capture_button_text'])) {
                $new_options['email_capture_button_text']       = sanitize_text_field($input['email_capture_button_text']);
            }
        }

        // Integrations tab
        if ($tab === 'integrations' || empty($tab)) {
            if ($tab === 'integrations' || isset($input['enable_esp_sync'])) {
                $new_options['enable_esp_sync']           = (!empty($input['enable_esp_sync']) && in_array($input['enable_esp_sync'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['esp_provider'])) {
                $raw_esp_provider = sanitize_key($input['esp_provider']);
                $new_options['esp_provider']              = in_array($raw_esp_provider, array('', 'klaviyo', 'mailchimp'), true) ? $raw_esp_provider : '';
            }
            if (isset($input['esp_api_key'])) {
                $new_options['esp_api_key']               = sanitize_text_field($input['esp_api_key']);
            }
            if (isset($input['esp_list_id'])) {
                $new_options['esp_list_id']               = sanitize_text_field($input['esp_list_id']);
            }
            if ($tab === 'integrations' || isset($input['enable_pixel_events'])) {
                $new_options['enable_pixel_events']       = (!empty($input['enable_pixel_events']) && in_array($input['enable_pixel_events'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['ga4_measurement_id'])) {
                $new_options['ga4_measurement_id']        = sanitize_text_field($input['ga4_measurement_id']);
            }
            if (isset($input['meta_pixel_id'])) {
                $new_options['meta_pixel_id']             = sanitize_text_field($input['meta_pixel_id']);
            }
        }

        // Add-ons tab
        if ($tab === 'addons' || empty($tab)) {
            if ($tab === 'addons' || isset($input['enable_shipping_protection'])) {
                $new_options['enable_shipping_protection']      = (!empty($input['enable_shipping_protection']) && in_array($input['enable_shipping_protection'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['addon_shipping_protection_title'])) {
                $new_options['addon_shipping_protection_title'] = sanitize_text_field($input['addon_shipping_protection_title']);
            }
            if (isset($input['addon_shipping_protection_desc'])) {
                $new_options['addon_shipping_protection_desc']  = sanitize_text_field($input['addon_shipping_protection_desc']);
            }
            if (isset($input['addon_shipping_protection_price'])) {
                $new_options['addon_shipping_protection_price'] = max(0, floatval($input['addon_shipping_protection_price']));
            }
            if ($tab === 'addons' || isset($input['enable_gift_wrap'])) {
                $new_options['enable_gift_wrap']                = (!empty($input['enable_gift_wrap']) && in_array($input['enable_gift_wrap'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['addon_gift_wrap_title'])) {
                $new_options['addon_gift_wrap_title']           = sanitize_text_field($input['addon_gift_wrap_title']);
            }
            if (isset($input['addon_gift_wrap_desc'])) {
                $new_options['addon_gift_wrap_desc']            = sanitize_text_field($input['addon_gift_wrap_desc']);
            }
            if (isset($input['addon_gift_wrap_price'])) {
                $new_options['addon_gift_wrap_price']           = max(0, floatval($input['addon_gift_wrap_price']));
            }
            if ($tab === 'addons' || isset($input['enable_priority_dispatch'])) {
                $new_options['enable_priority_dispatch']        = (!empty($input['enable_priority_dispatch']) && in_array($input['enable_priority_dispatch'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['addon_priority_dispatch_title'])) {
                $new_options['addon_priority_dispatch_title']   = sanitize_text_field($input['addon_priority_dispatch_title']);
            }
            if (isset($input['addon_priority_dispatch_desc'])) {
                $new_options['addon_priority_dispatch_desc']    = sanitize_text_field($input['addon_priority_dispatch_desc']);
            }
            if (isset($input['addon_priority_dispatch_price'])) {
                $new_options['addon_priority_dispatch_price']   = max(0, floatval($input['addon_priority_dispatch_price']));
            }
        }

        // Timer tab
        if ($tab === 'timer' || empty($tab)) {
            if ($tab === 'timer' || isset($input['enable_timer'])) {
                $new_options['enable_timer']             = (!empty($input['enable_timer']) && in_array($input['enable_timer'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['timer_duration'])) {
                $new_options['timer_duration']           = max(1, min(60, absint($input['timer_duration'])));
            }
            if (isset($input['timer_message'])) {
                $new_options['timer_message']            = sanitize_text_field($input['timer_message']);
            }
        }

        return $new_options;
    }

    public static function render_settings_page() {
        if (isset($_POST['boostcart_save_settings']) && check_admin_referer('boostcart_save_options_nonce')) {
            $sanitized = self::sanitize_options(wp_unslash($_POST));
            update_option(self::$option_key, $sanitized);

            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('BoostCart settings saved successfully!', 'rs-cart-drawer-for-woocommerce') . '</p></div>';
        }

        $opts = self::get_options();
        $active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'general';
        $is_pro = BoostCart_Pro::is_pro_active();
        $upgrade_url = BoostCart_Pro::get_upgrade_url('settings_' . $active_tab);
        ?>
        <div class="wrap boostcart-settings-wrap">
            <?php include BOOSTCART_PATH . 'includes/admin/views/header.php'; ?>

            <form method="post" action="">
                <?php wp_nonce_field('boostcart_save_options_nonce'); ?>
                <input type="hidden" name="boostcart_tab" value="<?php echo esc_attr($active_tab); ?>" />

                <?php
                $tab_file = BOOSTCART_PATH . 'includes/admin/views/tab-' . $active_tab . '.php';
                if (file_exists($tab_file)) {
                    include $tab_file;
                } else {
                    include BOOSTCART_PATH . 'includes/admin/views/tab-general.php';
                }
                ?>

                <?php if ($active_tab !== 'pro' && $active_tab !== 'analytics'): ?>
                    <p class="submit">
                        <button type="submit" name="boostcart_save_settings" class="button button-primary button-large">
                            💾 <?php esc_html_e('Save Changes', 'rs-cart-drawer-for-woocommerce'); ?>
                        </button>
                    </p>
                <?php endif; ?>
            </form>
        </div>
        <?php
    }
}
