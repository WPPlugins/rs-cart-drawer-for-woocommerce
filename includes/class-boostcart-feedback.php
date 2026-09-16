<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Feedback {

    public static function init() {
        if (!is_admin()) {
            return;
        }

        // Onboarding checklist dismiss AJAX
        add_action('wp_ajax_boostcart_dismiss_checklist', array(__CLASS__, 'handle_dismiss_checklist'));

        // Deactivation modal on plugins page
        add_action('current_screen', function($screen) {
            if ($screen && $screen->id === 'plugins') {
                add_action('admin_footer', array(__CLASS__, 'render_deactivation_modal'));
                add_action('wp_ajax_boostcart_deactivation_feedback', array(__CLASS__, 'handle_deactivation_feedback'));
            }
        });
    }

    public static function handle_dismiss_checklist() {
        check_ajax_referer('boostcart_admin_nonce', 'nonce');
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error();
        }

        update_user_meta(get_current_user_id(), 'boostcart_checklist_dismissed', 'yes');
        wp_send_json_success();
    }

    public static function handle_deactivation_feedback() {
        check_ajax_referer('boostcart_admin_nonce', 'nonce');
        if (!current_user_can('activate_plugins')) {
            wp_send_json_error();
        }

        $reason = isset($_POST['reason']) ? sanitize_text_field(wp_unslash($_POST['reason'])) : 'no_reason';
        $details = isset($_POST['details']) ? sanitize_textarea_field(wp_unslash($_POST['details'])) : '';

        // Store or process feedback locally
        $feedback_log = get_option('boostcart_deactivation_log', array());
        $feedback_log[] = array(
            'time'    => current_time('mysql'),
            'reason'  => $reason,
            'details' => $details,
            'version' => BOOSTCART_VERSION
        );
        update_option('boostcart_deactivation_log', array_slice($feedback_log, -50));

        wp_send_json_success();
    }

    public static function render_deactivation_modal() {
        ?>
        <div id="boostcart-deactivate-modal" class="boostcart-modal-backdrop" style="display:none;">
            <div class="boostcart-modal-dialog">
                <div class="boostcart-modal-header">
                    <h3>🚀 <?php esc_html_e('Quick Feedback: BoostCart for WooCommerce', 'rs-cart-drawer-for-woocommerce'); ?></h3>
                    <button type="button" class="boostcart-modal-close" id="boostcart-modal-close-btn">&times;</button>
                </div>
                <div class="boostcart-modal-body">
                    <p><strong><?php esc_html_e('May we ask why you are deactivating BoostCart?', 'rs-cart-drawer-for-woocommerce'); ?></strong></p>
                    <p class="description"><?php esc_html_e('Your feedback helps us continuously improve the plugin.', 'rs-cart-drawer-for-woocommerce'); ?></p>

                    <div class="boostcart-reasons-list">
                        <label class="boostcart-reason-item">
                            <input type="radio" name="boostcart_reason" value="theme_conflict" />
                            <span>🔧 <?php esc_html_e('I encountered a theme conflict or styling issue', 'rs-cart-drawer-for-woocommerce'); ?></span>
                        </label>
                        <div id="boostcart-support-box" class="boostcart-support-box" style="display:none;">
                            <p><?php esc_html_e('We would love to help fix this for you in minutes! Contact our support team directly:', 'rs-cart-drawer-for-woocommerce'); ?></p>
                            <a href="https://wordpress.org/support/plugin/rs-cart-drawer-for-woocommerce/" target="_blank" class="button button-secondary">💬 <?php esc_html_e('Get Free Quick Support', 'rs-cart-drawer-for-woocommerce'); ?></a>
                        </div>

                        <label class="boostcart-reason-item">
                            <input type="radio" name="boostcart_reason" value="missing_feature" />
                            <span>💡 <?php esc_html_e('I am missing a specific feature I need', 'rs-cart-drawer-for-woocommerce'); ?></span>
                        </label>
                        <div id="boostcart-feature-box" class="boostcart-support-box" style="display:none;">
                            <textarea id="boostcart-feature-text" placeholder="<?php esc_attr_e('What feature would you like to see added?', 'rs-cart-drawer-for-woocommerce'); ?>" rows="2" class="widefat"></textarea>
                        </div>

                        <label class="boostcart-reason-item">
                            <input type="radio" name="boostcart_reason" value="temporary_troubleshooting" />
                            <span>⏱️ <?php esc_html_e('Temporary troubleshooting / debugging other plugins', 'rs-cart-drawer-for-woocommerce'); ?></span>
                        </label>

                        <label class="boostcart-reason-item">
                            <input type="radio" name="boostcart_reason" value="other" />
                            <span>❓ <?php esc_html_e('Other reason', 'rs-cart-drawer-for-woocommerce'); ?></span>
                        </label>
                    </div>
                </div>
                <div class="boostcart-modal-footer">
                    <button type="button" class="button" id="boostcart-skip-deactivate"><?php esc_html_e('Skip & Deactivate', 'rs-cart-drawer-for-woocommerce'); ?></button>
                    <button type="button" class="button button-primary" id="boostcart-submit-deactivate"><?php esc_html_e('Submit & Deactivate', 'rs-cart-drawer-for-woocommerce'); ?></button>
                </div>
            </div>
        </div>
        <?php
    }
}
