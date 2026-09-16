<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Exit-intent email capture & abandoned-cart leads.
 *
 * Stores captured leads locally in a CPT, optionally syncs them to Klaviyo or
 * Mailchimp, and records attribution so recovered orders can be measured.
 */
class BoostCart_Leads {

    const CPT = 'boostcart_lead';

    public static function init() {
        add_action('init', array(__CLASS__, 'register_cpt'));

        add_action('wp_ajax_boostcart_capture_lead', array(__CLASS__, 'handle_capture'));
        add_action('wp_ajax_nopriv_boostcart_capture_lead', array(__CLASS__, 'handle_capture'));

        // Recovered-order attribution.
        add_action('woocommerce_checkout_create_order', array(__CLASS__, 'mark_recovered_order'), 15, 2);

        // GDPR Privacy data export and erase hooks.
        add_filter('wp_privacy_personal_data_exporters', array(__CLASS__, 'register_privacy_exporter'));
        add_filter('wp_privacy_personal_data_erasers', array(__CLASS__, 'register_privacy_eraser'));
    }

    public static function register_cpt() {
        register_post_type(self::CPT, array(
            'labels' => array(
                'name'          => __('Cart Leads', 'rs-cart-drawer-for-woocommerce'),
                'singular_name' => __('Cart Lead', 'rs-cart-drawer-for-woocommerce'),
            ),
            'public'              => false,
            'exclude_from_search' => true,
            'show_ui'             => true,
            'show_in_menu'        => 'woocommerce',
            'show_in_rest'        => false,
            'capability_type'     => 'post',
            'capabilities'        => array('create_posts' => 'do_not_allow'),
            'map_meta_cap'        => true,
            'supports'            => array('title', 'custom-fields'),
        ));
    }

    public static function register_privacy_exporter($exporters) {
        $exporters['boostcart-leads'] = array(
            'exporter_friendly_name' => __('BoostCart Leads', 'rs-cart-drawer-for-woocommerce'),
            'callback'               => array(__CLASS__, 'export_privacy_data'),
        );
        return $exporters;
    }

    public static function export_privacy_data($email_address, $page = 1) {
        $number = 500;
        $page = (int) $page;

        // phpcs:disable WordPress.DB.SlowDBQuery
        $leads = get_posts(array(
            'post_type'      => self::CPT,
            'posts_per_page' => $number,
            'paged'          => $page,
            'meta_key'       => '_bc_email',
            'meta_value'     => $email_address,
            'post_status'    => 'any',
        ));
        // phpcs:enable WordPress.DB.SlowDBQuery

        $data_to_export = array();
        foreach ($leads as $lead) {
            $item_data = array(
                array(
                    'name'  => __('Lead Date', 'rs-cart-drawer-for-woocommerce'),
                    'value' => $lead->post_date,
                ),
                array(
                    'name'  => __('Captured Email', 'rs-cart-drawer-for-woocommerce'),
                    'value' => get_post_meta($lead->ID, '_bc_email', true),
                ),
                array(
                    'name'  => __('Cart Recovery URL', 'rs-cart-drawer-for-woocommerce'),
                    'value' => get_post_meta($lead->ID, '_bc_cart_url', true),
                ),
                array(
                    'name'  => __('Cart Total at Capture', 'rs-cart-drawer-for-woocommerce'),
                    'value' => get_post_meta($lead->ID, '_bc_cart_total', true),
                ),
                array(
                    'name'  => __('Coupon Offered', 'rs-cart-drawer-for-woocommerce'),
                    'value' => get_post_meta($lead->ID, '_bc_coupon', true),
                ),
            );

            $data_to_export[] = array(
                'group_id'    => 'boostcart_leads',
                'group_label' => __('BoostCart Cart Leads', 'rs-cart-drawer-for-woocommerce'),
                'item_id'     => 'lead-' . $lead->ID,
                'data'        => $item_data,
            );
        }

        $done = count($leads) < $number;
        return array(
            'data' => $data_to_export,
            'done' => $done,
        );
    }

    public static function register_privacy_eraser($erasers) {
        $erasers['boostcart-leads'] = array(
            'eraser_friendly_name' => __('BoostCart Leads', 'rs-cart-drawer-for-woocommerce'),
            'callback'             => array(__CLASS__, 'erase_privacy_data'),
        );
        return $erasers;
    }

    public static function erase_privacy_data($email_address, $page = 1) {
        $number = 500;
        $page = (int) $page;

        // phpcs:disable WordPress.DB.SlowDBQuery
        $leads = get_posts(array(
            'post_type'      => self::CPT,
            'posts_per_page' => $number,
            'paged'          => $page,
            'meta_key'       => '_bc_email',
            'meta_value'     => $email_address,
            'post_status'    => 'any',
        ));
        // phpcs:enable WordPress.DB.SlowDBQuery

        $items_removed = 0;
        foreach ($leads as $lead) {
            wp_delete_post($lead->ID, true);
            $items_removed++;
        }

        $done = count($leads) < $number;
        return array(
            'items_removed'  => $items_removed,
            'items_retained' => false,
            'messages'       => array(),
            'done'           => $done,
        );
    }

    /**
     * AJAX: capture an email from the exit-intent modal.
     */
    public static function handle_capture() {
        check_ajax_referer('boostcart_frontend_nonce', 'nonce');

        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $cart_url = isset($_POST['cart_url']) ? esc_url_raw(wp_unslash($_POST['cart_url'])) : wc_get_cart_url();

        if (!$email || !is_email($email)) {
            wp_send_json_error(array('message' => __('Please enter a valid email address.', 'rs-cart-drawer-for-woocommerce')));
        }

        // Avoid duplicate leads within 7 days.
        // phpcs:disable WordPress.DB.SlowDBQuery
        $existing = get_posts(array(
            'post_type'      => self::CPT,
            'meta_key'       => '_bc_email',
            'meta_value'     => $email,
            'posts_per_page' => 1,
            'post_status'    => 'any',
            'date_query'     => array(array('after' => '-7 days')),
            'fields'         => 'ids',
        ));
        // phpcs:enable WordPress.DB.SlowDBQuery

        if (!empty($existing)) {
            wp_send_json_success(array(
                'message'   => __('Check your inbox! Your discount code is on its way.', 'rs-cart-drawer-for-woocommerce'),
                'duplicate' => true,
            ));
        }

        $lead_id = wp_insert_post(array(
            'post_type'   => self::CPT,
            'post_title'  => $email . ' — ' . gmdate('Y-m-d H:i'),
            'post_status' => 'publish',
        ));

        if (is_wp_error($lead_id) || !$lead_id) {
            wp_send_json_error(array('message' => __('Something went wrong. Please try again.', 'rs-cart-drawer-for-woocommerce')));
        }

        $options = BoostCart_Settings::get_options();
        $cart_items_summary = array();
        if (WC()->cart) {
            foreach (WC()->cart->get_cart() as $k => $item) {
                $cart_items_summary[] = array(
                    'product_id'   => $item['product_id'],
                    'variation_id' => $item['variation_id'] ?? 0,
                    'quantity'     => $item['quantity'],
                    'line_total'   => $item['line_total'] ?? 0
                );
            }
        }
        update_post_meta($lead_id, '_bc_email', $email);
        update_post_meta($lead_id, '_bc_cart_url', esc_url_raw($cart_url));
        update_post_meta($lead_id, '_bc_cart_contents', wp_json_encode($cart_items_summary));
        update_post_meta($lead_id, '_bc_cart_total', WC()->cart ? floatval(WC()->cart->get_cart_contents_total()) : 0.0);
        update_post_meta($lead_id, '_bc_coupon', sanitize_text_field($options['exit_intent_coupon'] ?? ''));

        BoostCart_Stats::track('lead_captured');
        BoostCart_Stats::record_touch('email', $email);

        wp_mail(
            $email,
            /* translators: %s: site name */
            sprintf(__('Your %s discount code inside', 'rs-cart-drawer-for-woocommerce'), get_bloginfo('name')),
            sprintf(
                /* translators: 1: store name, 2: coupon code, 3: cart URL */
                __('Hi there!

Thanks for visiting %1$s. As promised, here is your discount code:

**%2$s**

Your saved cart is waiting for you:
%3$s

Happy shopping!', 'rs-cart-drawer-for-woocommerce'),
                get_bloginfo('name'),
                strtoupper(sanitize_text_field($options['exit_intent_coupon'])),
                esc_url($cart_url)
            )
        );

        wp_send_json_success(array('message' => __('Check your inbox! Your discount code is on its way.', 'rs-cart-drawer-for-woocommerce')));
    }

    /**
     * Mark orders whose shopper submitted a lead as "recovered" for stats.
     */
    public static function mark_recovered_order($order, $data = array()) {
        if (!WC()->session) {
            return;
        }
        $touches = BoostCart_Stats::get_touches();
        if (!empty($touches['exit_coupon'])) {
            BoostCart_Stats::track('recovered_order', floatval($order->get_total()));
            $order->update_meta_data('_boostcart_recovered', 'exit_intent:' . $touches['exit_coupon']);
        }
    }
}
