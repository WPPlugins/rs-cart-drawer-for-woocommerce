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
            return array();
        }
        return map_deep($input, 'sanitize_text_field');
    }

    public static function render_settings_page() {
        if (isset($_POST['boostcart_save_settings']) && check_admin_referer('boostcart_save_options_nonce')) {
            $new_options = array();

            // General tab
            $new_options['enable_drawer']            = isset($_POST['enable_drawer']) ? 'yes' : 'no';
            $new_options['auto_open_on_add']         = isset($_POST['auto_open_on_add']) ? 'yes' : 'no';
            $new_options['suppress_theme_cart']      = isset($_POST['suppress_theme_cart']) ? 'yes' : 'no';
            $raw_drawer_pos = isset($_POST['drawer_position']) ? sanitize_key(wp_unslash($_POST['drawer_position'])) : 'right';
            $new_options['drawer_position']          = in_array($raw_drawer_pos, array('right', 'left'), true) ? $raw_drawer_pos : 'right';
            $new_options['enable_floating_button']   = isset($_POST['enable_floating_button']) ? 'yes' : 'no';
            $raw_btn_pos = isset($_POST['floating_button_position']) ? sanitize_key(wp_unslash($_POST['floating_button_position'])) : 'bottom-right';
            $new_options['floating_button_position'] = in_array($raw_btn_pos, array('bottom-right', 'bottom-left', 'middle-right', 'middle-left'), true) ? $raw_btn_pos : 'bottom-right';
            $raw_pages = isset($_POST['show_cart_on_pages']) ? sanitize_key(wp_unslash($_POST['show_cart_on_pages'])) : 'all';
            $new_options['show_cart_on_pages']       = in_array($raw_pages, array('all', 'shop_only', 'exclude_cart_checkout'), true) ? $raw_pages : 'all';
            $new_options['show_item_sku']            = isset($_POST['show_item_sku']) ? 'yes' : 'no';
            $new_options['show_item_total']          = isset($_POST['show_item_total']) ? 'yes' : 'no';
            $new_options['enable_quantity_buttons']  = isset($_POST['enable_quantity_buttons']) ? 'yes' : 'no';
            $new_options['enable_item_remove']       = isset($_POST['enable_item_remove']) ? 'yes' : 'no';
            $new_options['enable_coupon_form']       = isset($_POST['enable_coupon_form']) ? 'yes' : 'no';
            $new_options['enable_order_notes']       = isset($_POST['enable_order_notes']) ? 'yes' : 'no';
            $new_options['show_view_cart_btn']       = isset($_POST['show_view_cart_btn']) ? 'yes' : 'no';
            $new_options['show_checkout_btn']        = isset($_POST['show_checkout_btn']) ? 'yes' : 'no';
            $new_options['empty_cart_button_text']   = isset($_POST['empty_cart_button_text']) ? sanitize_text_field(wp_unslash($_POST['empty_cart_button_text'])) : 'Start Shopping';
            $new_options['empty_cart_button_url']    = isset($_POST['empty_cart_button_url']) ? esc_url_raw(wp_unslash($_POST['empty_cart_button_url'])) : '';

            // Design
            if (isset($_POST['primary_color'])) {
                $new_options['primary_color']        = sanitize_hex_color(wp_unslash($_POST['primary_color'])) ?: '#2563eb';
                $new_options['accent_color']         = $new_options['primary_color'];
            }
            if (isset($_POST['checkout_btn_bg'])) {
                $new_options['checkout_btn_bg']      = sanitize_hex_color(wp_unslash($_POST['checkout_btn_bg'])) ?: '#2563eb';
            }
            if (isset($_POST['checkout_btn_text'])) {
                $new_options['checkout_btn_text']    = sanitize_hex_color(wp_unslash($_POST['checkout_btn_text'])) ?: '#ffffff';
            }
            if (isset($_POST['view_cart_button_bg'])) {
                $new_options['view_cart_button_bg']  = sanitize_hex_color(wp_unslash($_POST['view_cart_button_bg'])) ?: '#f1f5f9';
            }
            if (isset($_POST['view_cart_button_text'])) {
                $new_options['view_cart_button_text']= sanitize_hex_color(wp_unslash($_POST['view_cart_button_text'])) ?: '#0f172a';
            }
            if (isset($_POST['progress_bar_color'])) {
                $new_options['progress_bar_color']   = sanitize_hex_color(wp_unslash($_POST['progress_bar_color'])) ?: '#10b981';
            }
            if (isset($_POST['drawer_width'])) {
                $new_options['drawer_width']         = max(300, min(600, intval($_POST['drawer_width'])));
            }
            if (isset($_POST['border_radius'])) {
                $new_options['border_radius']        = max(0, min(30, intval($_POST['border_radius'])));
            }

            // Rewards
            $new_options['enable_rewards_bar']       = isset($_POST['enable_rewards_bar']) ? 'yes' : 'no';
            $new_options['reward_tier1_enabled']     = isset($_POST['reward_tier1_enabled']) ? 'yes' : 'no';
            $new_options['reward_tier1_goal']        = isset($_POST['reward_tier1_goal']) ? max(0, floatval($_POST['reward_tier1_goal'])) : 50.00;
            $new_options['reward_tier1_title']       = isset($_POST['reward_tier1_title']) ? sanitize_text_field(wp_unslash($_POST['reward_tier1_title'])) : 'Free Shipping';
            $new_options['reward_tier2_enabled']     = isset($_POST['reward_tier2_enabled']) ? 'yes' : 'no';
            $new_options['reward_tier2_goal']        = isset($_POST['reward_tier2_goal']) ? max(0, floatval($_POST['reward_tier2_goal'])) : 80.00;
            $new_options['reward_tier2_discount']    = isset($_POST['reward_tier2_discount']) ? max(1, min(100, floatval($_POST['reward_tier2_discount']))) : 10.00;
            $new_options['reward_tier3_enabled']     = isset($_POST['reward_tier3_enabled']) ? 'yes' : 'no';
            $new_options['reward_tier3_goal']        = isset($_POST['reward_tier3_goal']) ? max(0, floatval($_POST['reward_tier3_goal'])) : 120.00;
            $new_options['reward_tier3_gift_product_id'] = isset($_POST['reward_tier3_gift_product_id']) ? absint($_POST['reward_tier3_gift_product_id']) : 0;
            $new_options['reward_tier3_title']       = isset($_POST['reward_tier3_title']) ? sanitize_text_field(wp_unslash($_POST['reward_tier3_title'])) : 'Free Gift';

            // Upsells
            $new_options['enable_upsells']           = isset($_POST['enable_upsells']) ? 'yes' : 'no';
            $new_options['upsell_title']             = isset($_POST['upsell_title']) ? sanitize_text_field(wp_unslash($_POST['upsell_title'])) : 'Frequently Bought Together';
            $raw_upsell_src = isset($_POST['upsell_source']) ? sanitize_key(wp_unslash($_POST['upsell_source'])) : 'bestsellers';
            $new_options['upsell_source']            = in_array($raw_upsell_src, array('bestsellers', 'categories', 'related', 'custom', 'frequently_bought_together'), true) ? $raw_upsell_src : 'bestsellers';
            if (isset($_POST['custom_upsell_product_ids'])) {
                $raw_custom = sanitize_text_field(wp_unslash($_POST['custom_upsell_product_ids']));
                $new_options['custom_upsell_product_ids'] = array_filter(array_map('absint', explode(',', $raw_custom)));
            }
            if (isset($_POST['max_upsells'])) {
                $new_options['max_upsells'] = max(1, min(10, absint($_POST['max_upsells'])));
            }
            $new_options['enable_upsell_discount']  = isset($_POST['enable_upsell_discount']) ? 'yes' : 'no';
            if (isset($_POST['upsell_discount_percent'])) {
                $new_options['upsell_discount_percent'] = max(1, min(90, absint($_POST['upsell_discount_percent'])));
            }

            // Order Bump (Pro)
            $new_options['enable_order_bump']           = isset($_POST['enable_order_bump']) ? 'yes' : 'no';
            $new_options['order_bump_product_id']       = isset($_POST['order_bump_product_id']) ? absint($_POST['order_bump_product_id']) : 0;
            $new_options['order_bump_title']            = isset($_POST['order_bump_title']) ? sanitize_text_field(wp_unslash($_POST['order_bump_title'])) : 'Add a special touch!';
            $new_options['order_bump_message']          = isset($_POST['order_bump_message']) ? sanitize_text_field(wp_unslash($_POST['order_bump_message'])) : 'Would you like to add {product} at a special price?';
            $new_options['order_bump_discount_percent'] = isset($_POST['order_bump_discount_percent']) ? max(0, min(90, floatval($_POST['order_bump_discount_percent']))) : 15;

            // Abandonment & Leads
            $new_options['enable_exit_intent']              = isset($_POST['enable_exit_intent']) ? 'yes' : 'no';
            $new_options['exit_intent_heading']             = isset($_POST['exit_intent_heading']) ? sanitize_text_field(wp_unslash($_POST['exit_intent_heading'])) : 'Wait! Don\'t leave your items behind ⏳';
            $new_options['exit_intent_message']             = isset($_POST['exit_intent_message']) ? sanitize_textarea_field(wp_unslash($_POST['exit_intent_message'])) : 'Complete your order now and save an extra 5% off! Code: FAST5';
            $new_options['exit_intent_coupon']              = isset($_POST['exit_intent_coupon']) ? sanitize_text_field(wp_unslash($_POST['exit_intent_coupon'])) : 'FAST5';
            $new_options['exit_intent_auto_apply']          = isset($_POST['exit_intent_auto_apply']) ? 'yes' : 'no';
            $new_options['exit_intent_idle_seconds']        = isset($_POST['exit_intent_idle_seconds']) ? max(5, min(180, absint($_POST['exit_intent_idle_seconds']))) : 45;
            $new_options['enable_express_checkout']         = isset($_POST['enable_express_checkout']) ? 'yes' : 'no';
            $new_options['enable_email_capture']            = isset($_POST['enable_email_capture']) ? 'yes' : 'no';
            $new_options['email_capture_heading']           = isset($_POST['email_capture_heading']) ? sanitize_text_field(wp_unslash($_POST['email_capture_heading'])) : '';
            $new_options['email_capture_message']           = isset($_POST['email_capture_message']) ? sanitize_textarea_field(wp_unslash($_POST['email_capture_message'])) : '';
            $new_options['email_capture_button_text']       = isset($_POST['email_capture_button_text']) ? sanitize_text_field(wp_unslash($_POST['email_capture_button_text'])) : '';

            // Integrations: ESP & Pixels
            $new_options['enable_esp_sync']           = isset($_POST['enable_esp_sync']) ? 'yes' : 'no';
            $raw_esp_provider = isset($_POST['esp_provider']) ? sanitize_key(wp_unslash($_POST['esp_provider'])) : '';
            $new_options['esp_provider']              = in_array($raw_esp_provider, array('', 'klaviyo', 'mailchimp'), true) ? $raw_esp_provider : '';
            $new_options['esp_api_key']               = isset($_POST['esp_api_key']) ? sanitize_text_field(wp_unslash($_POST['esp_api_key'])) : '';
            $new_options['esp_list_id']               = isset($_POST['esp_list_id']) ? sanitize_text_field(wp_unslash($_POST['esp_list_id'])) : '';
            $new_options['enable_pixel_events']       = isset($_POST['enable_pixel_events']) ? 'yes' : 'no';
            $new_options['ga4_measurement_id']        = isset($_POST['ga4_measurement_id']) ? sanitize_text_field(wp_unslash($_POST['ga4_measurement_id'])) : '';
            $new_options['meta_pixel_id']             = isset($_POST['meta_pixel_id']) ? sanitize_text_field(wp_unslash($_POST['meta_pixel_id'])) : '';

            // Micro Add-Ons
            $new_options['enable_shipping_protection']      = isset($_POST['enable_shipping_protection']) ? 'yes' : 'no';
            $new_options['addon_shipping_protection_title'] = isset($_POST['addon_shipping_protection_title']) ? sanitize_text_field(wp_unslash($_POST['addon_shipping_protection_title'])) : 'Shipping Protection';
            $new_options['addon_shipping_protection_desc']  = isset($_POST['addon_shipping_protection_desc']) ? sanitize_text_field(wp_unslash($_POST['addon_shipping_protection_desc'])) : 'Protects against transit loss, damage, or theft.';
            $new_options['addon_shipping_protection_price'] = isset($_POST['addon_shipping_protection_price']) ? max(0, floatval($_POST['addon_shipping_protection_price'])) : 1.99;

            $new_options['enable_gift_wrap']                = isset($_POST['enable_gift_wrap']) ? 'yes' : 'no';
            $new_options['addon_gift_wrap_title']           = isset($_POST['addon_gift_wrap_title']) ? sanitize_text_field(wp_unslash($_POST['addon_gift_wrap_title'])) : 'Premium Gift Wrap';
            $new_options['addon_gift_wrap_desc']            = isset($_POST['addon_gift_wrap_desc']) ? sanitize_text_field(wp_unslash($_POST['addon_gift_wrap_desc'])) : 'Includes gift box, ribbon, and greeting card.';
            $new_options['addon_gift_wrap_price']           = isset($_POST['addon_gift_wrap_price']) ? max(0, floatval($_POST['addon_gift_wrap_price'])) : 4.99;

            $new_options['enable_priority_dispatch']        = isset($_POST['enable_priority_dispatch']) ? 'yes' : 'no';
            $new_options['addon_priority_dispatch_title']   = isset($_POST['addon_priority_dispatch_title']) ? sanitize_text_field(wp_unslash($_POST['addon_priority_dispatch_title'])) : 'VIP Priority Dispatch';
            $new_options['addon_priority_dispatch_desc']    = isset($_POST['addon_priority_dispatch_desc']) ? sanitize_text_field(wp_unslash($_POST['addon_priority_dispatch_desc'])) : 'Jumps your order to the front of the queue.';
            $new_options['addon_priority_dispatch_price']   = isset($_POST['addon_priority_dispatch_price']) ? max(0, floatval($_POST['addon_priority_dispatch_price'])) : 2.99;

            // Timer
            $new_options['enable_timer']             = isset($_POST['enable_timer']) ? 'yes' : 'no';
            $new_options['timer_duration']           = isset($_POST['timer_duration']) ? max(1, min(60, intval($_POST['timer_duration']))) : 10;
            $new_options['timer_message']            = isset($_POST['timer_message']) ? sanitize_text_field(wp_unslash($_POST['timer_message'])) : 'Items in your cart are reserved for {timer} minutes!';

            // Merge and update
            $merged = wp_parse_args($new_options, get_option(self::$option_key, array()));
            update_option(self::$option_key, $merged);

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
