<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Core {

    private static $instance = null;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        require_once BOOSTCART_PATH . 'includes/class-boostcart-template-loader.php';

        // Init modules
        BoostCart_Ajax::init();
        BoostCart_Rewards::init();
        BoostCart_Addons::init();
        BoostCart_Blocks::init();
        BoostCart_Feedback::init();
        BoostCart_Stats::init();
        BoostCart_Leads::init();
        BoostCart_OrderBump::init();
        BoostCart_ShippingSync::init();

        // Admin hooks
        if (is_admin()) {
            add_action('admin_menu', array('BoostCart_Settings', 'register_menu'));
            add_action('admin_init', array('BoostCart_Settings', 'init_settings'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
            add_filter('plugin_action_links_' . plugin_basename(BOOSTCART_FILE), array($this, 'add_plugin_action_links'));
        }

        // Frontend assets & footer drawer markup
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('wp_footer', array($this, 'render_drawer_container'));

        // Body class for theme conflict suppressor
        add_filter('body_class', function($classes) {
            $options = BoostCart_Settings::get_options();
            if (($options['suppress_theme_cart'] ?? 'yes') === 'yes') {
                $classes[] = 'boostcart-suppress-theme-cart';
            }
            return $classes;
        });
    }

    public function add_plugin_action_links($links) {
        $custom_links = array(
            '<a href="' . esc_url(admin_url('admin.php?page=boostcart-settings')) . '">' . esc_html__('Settings', 'rs-cart-drawer-for-woocommerce') . '</a>',
        );
        if (!BoostCart_Pro::is_pro_active()) {
            $custom_links[] = '<a href="' . esc_url(BoostCart_Pro::get_upgrade_url('plugin_row')) . '" target="_blank" style="color:#2563eb;font-weight:600;">⭐ ' . esc_html__('Upgrade to Pro', 'rs-cart-drawer-for-woocommerce') . '</a>';
        }
        return array_merge($custom_links, $links);
    }

    public function enqueue_frontend_assets() {
        $options = BoostCart_Settings::get_options();
        if (($options['enable_drawer'] ?? 'yes') !== 'yes') {
            return;
        }

        if (is_admin() || is_attachment() || is_feed()) {
            return;
        }

        // Page restrictions check
        $page_rule = $options['show_cart_on_pages'] ?? 'all';
        if ($page_rule === 'exclude_cart_checkout' && (is_cart() || is_checkout())) {
            return;
        }
        if ($page_rule === 'shop_only' && !(is_shop() || is_product_taxonomy() || is_product())) {
            return;
        }

        // Enqueue styles
        wp_enqueue_style('boostcart-frontend-style', BOOSTCART_URL . 'assets/css/boostcart-frontend.css', array(), BOOSTCART_VERSION);

        // Inject Dynamic CSS Variables
        $accent_color    = !empty($options['accent_color']) ? esc_attr($options['accent_color']) : '#2563eb';
        $checkout_bg     = !empty($options['checkout_btn_bg']) ? esc_attr($options['checkout_btn_bg']) : $accent_color;
        $checkout_text   = !empty($options['checkout_btn_text']) ? esc_attr($options['checkout_btn_text']) : '#ffffff';
        $view_cart_bg    = !empty($options['view_cart_button_bg']) ? esc_attr($options['view_cart_button_bg']) : '#f1f5f9';
        $view_cart_text  = !empty($options['view_cart_button_text']) ? esc_attr($options['view_cart_button_text']) : '#0f172a';
        $drawer_width    = !empty($options['drawer_width']) ? intval($options['drawer_width']) . 'px' : '420px';
        $border_radius   = !empty($options['border_radius']) ? intval($options['border_radius']) . 'px' : '12px';

        $custom_css = "
            :root {
                --bc-accent: {$accent_color};
                --bc-width: {$drawer_width};
                --bc-checkout-bg: {$checkout_bg};
                --bc-checkout-text: {$checkout_text};
                --bc-cart-bg: {$view_cart_bg};
                --bc-cart-text: {$view_cart_text};
                --bc-radius: {$border_radius};
            }
        ";
        wp_add_inline_style('boostcart-frontend-style', $custom_css);

        // Enqueue JS
        wp_enqueue_script('boostcart-frontend-js', BOOSTCART_URL . 'assets/js/boostcart-frontend.js', array(), BOOSTCART_VERSION, array('strategy' => 'defer', 'in_footer' => true));

        // Safe Public Frontend Options Allowlist (Never leak ESP API keys or admin settings)
        $public_options = array(
            'enable_drawer'            => $options['enable_drawer'] ?? 'yes',
            'auto_open_on_add'         => $options['auto_open_on_add'] ?? 'yes',
            'suppress_theme_cart'      => $options['suppress_theme_cart'] ?? 'yes',
            'drawer_position'          => $options['drawer_position'] ?? 'right',
            'enable_floating_button'   => $options['enable_floating_button'] ?? 'yes',
            'floating_button_position' => $options['floating_button_position'] ?? 'bottom-right',
            'show_item_sku'            => $options['show_item_sku'] ?? 'no',
            'show_item_total'          => $options['show_item_total'] ?? 'yes',
            'enable_quantity_buttons'  => $options['enable_quantity_buttons'] ?? 'yes',
            'enable_item_remove'       => $options['enable_item_remove'] ?? 'yes',
            'enable_coupon_form'       => $options['enable_coupon_form'] ?? 'yes',
            'enable_order_notes'       => $options['enable_order_notes'] ?? 'no',
            'show_view_cart_btn'       => $options['show_view_cart_btn'] ?? 'yes',
            'show_checkout_btn'        => $options['show_checkout_btn'] ?? 'yes',
            'empty_cart_button_text'   => $options['empty_cart_button_text'] ?? 'Start Shopping',
            'empty_cart_button_url'    => $options['empty_cart_button_url'] ?? '',
            'enable_exit_intent'       => $options['enable_exit_intent'] ?? 'yes',
            'enable_express_checkout'  => $options['enable_express_checkout'] ?? 'yes',
            'enable_timer'             => $options['enable_timer'] ?? 'yes',
        );

        wp_localize_script('boostcart-frontend-js', 'boostcart_params', array(
            'ajax_url'            => admin_url('admin-ajax.php'),
            'nonce'               => wp_create_nonce('boostcart_frontend_nonce'),
            'options'             => $public_options,
            'cart_url'            => wc_get_cart_url(),
            'checkout_url'        => wc_get_checkout_url(),
            'abandonment'         => BoostCart_Abandonment::get_config(),
            'i18n'                => array(
                'updating'        => __('Updating...', 'rs-cart-drawer-for-woocommerce'),
                'adding'          => __('Adding...', 'rs-cart-drawer-for-woocommerce'),
                'added'           => __('Added! ✓', 'rs-cart-drawer-for-woocommerce'),
                'apply_coupon'    => __('Apply', 'rs-cart-drawer-for-woocommerce'),
                'applying'        => __('Applying...', 'rs-cart-drawer-for-woocommerce'),
                'empty_cart'      => __('Your cart is empty', 'rs-cart-drawer-for-woocommerce'),
                'coupon_success'  => __('Coupon applied!', 'rs-cart-drawer-for-woocommerce'),
                'coupon_error'    => __('Could not apply coupon.', 'rs-cart-drawer-for-woocommerce'),
                'error_generic'   => __('An error occurred. Please try again.', 'rs-cart-drawer-for-woocommerce')
            )
        ));
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'boostcart-settings') !== false || $hook === 'plugins.php') {
            wp_enqueue_style('boostcart-admin-style', BOOSTCART_URL . 'assets/css/boostcart-admin.css', array(), BOOSTCART_VERSION);
            wp_enqueue_script('boostcart-admin-js', BOOSTCART_URL . 'assets/js/boostcart-admin.js', array('jquery'), BOOSTCART_VERSION, true);

            wp_localize_script('boostcart-admin-js', 'boostcart_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('boostcart_admin_nonce')
            ));
        }
    }

    public function render_drawer_container() {
        $options = BoostCart_Settings::get_options();
        if ($options['enable_drawer'] !== 'yes') {
            return;
        }

        $page_rule = $options['show_cart_on_pages'];
        if ($page_rule === 'exclude_cart_checkout' && (is_cart() || is_checkout())) {
            return;
        }
        if ($page_rule === 'shop_only' && !(is_shop() || is_product_taxonomy() || is_product())) {
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $is_open = isset($_GET['open_cart']);
        ?>
        <div id="boostcart-drawer-root" class="boostcart-root boostcart-position-<?php echo esc_attr($options['drawer_position']); ?><?php echo $is_open ? ' is-open' : ''; ?>" aria-hidden="<?php echo $is_open ? 'false' : 'true'; ?>">
            <div id="boostcart-overlay" class="boostcart-overlay" aria-hidden="true"></div>
            <aside id="boostcart-drawer" class="boostcart-drawer" role="dialog" aria-modal="true" aria-labelledby="boostcart-drawer-heading">
                <!-- Content injected via template loader with theme override support -->
                <?php boostcart_get_template('cart-drawer.php'); ?>
            </aside>
        </div>

        <?php if ($options['enable_floating_button'] === 'yes'): ?>
            <?php boostcart_get_template('floating-button.php'); ?>
        <?php endif; ?>
        <?php
    }
}
