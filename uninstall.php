<?php
/**
 * BoostCart for WooCommerce — Uninstall Handler
 *
 * Cleans up options, transients, custom post types, and scheduled crons
 * when the plugin is uninstalled/deleted via the WordPress admin.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// 1. Delete Options
delete_option('boostcart_options');
delete_option('boostcart_stats');
delete_option('boostcart_deactivation_log');

// 2. Delete Transients
delete_transient('boostcart_active_sessions');
delete_transient('boostcart_free_shipping_threshold');

// 3. Clear Scheduled Cron Hooks
wp_clear_scheduled_hook('boostcart_stats_prune');

// 4. Delete Leads Custom Post Types & Meta
$boostcart_leads = get_posts(array(
    'post_type'      => 'boostcart_lead',
    'posts_per_page' => -1,
    'post_status'    => 'any',
    'fields'         => 'ids',
));

if (!empty($boostcart_leads)) {
    foreach ($boostcart_leads as $boostcart_lead_id) {
        wp_delete_post($boostcart_lead_id, true);
    }
}
