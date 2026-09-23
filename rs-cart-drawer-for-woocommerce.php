<?php
/**
 * Plugin Name: RS Cart Drawer for WooCommerce
 * Plugin URI:  https://wordpress.org/plugins/rs-cart-drawer-for-woocommerce/
 * Description: Interactive slide-in cart drawer for WooCommerce featuring a free shipping progress bar, multi-tier cart rewards, add-on perks, and in-cart product upsells.
 * Version:     1.0.1
 * Author:      The RS Software
 * Author URI:  https://therssoftware.com/
 * Text Domain: rs-cart-drawer-for-woocommerce
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 * WC tested up to: 9.3
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define Constants
define('BOOSTCART_VERSION', '1.0.1');
define('BOOSTCART_FILE', __FILE__);
define('BOOSTCART_PATH', plugin_dir_path(__FILE__));
define('BOOSTCART_URL', plugin_dir_url(__FILE__));

// Declare WooCommerce HPOS & Blocks Compatibility
add_action('before_woocommerce_init', function () {
    if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', BOOSTCART_FILE, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', BOOSTCART_FILE, true);
    }
});

// PSR-4 Style WordPress Class Autoloader
spl_autoload_register(function ($class) {
    if (strpos($class, 'BoostCart_') !== 0) {
        return;
    }

    $file = 'class-' . strtolower(str_replace('_', '-', $class)) . '.php';
    $path = BOOSTCART_PATH . 'includes/' . $file;

    if (file_exists($path)) {
        require_once $path;
    }
});

/**
 * Activation Hook
 */
register_activation_hook(__FILE__, function () {
    BoostCart_Settings::init_defaults();
});

/**
 * Deactivation Hook
 */
register_deactivation_hook(__FILE__, function () {
    delete_transient('boostcart_active_sessions');
    delete_transient('boostcart_free_shipping_threshold');
    wp_clear_scheduled_hook('boostcart_stats_prune');
});

/**
 * Initialize Plugin when WooCommerce is active
 */
add_action('plugins_loaded', function () {
    if (!class_exists('WooCommerce')) {
        if (is_admin()) {
            add_action('admin_notices', function () {
                if (current_user_can('activate_plugins')) {
                    echo '<div class="notice notice-error"><p>' . esc_html__('BoostCart requires WooCommerce to be active.', 'rs-cart-drawer-for-woocommerce') . '</p></div>';
                }
            });
        }
        return;
    }

    // Boot Core Instance
    BoostCart_Core::get_instance();
}, 20);
