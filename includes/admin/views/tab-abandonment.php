<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3>🚀 <?php esc_html_e('Exit-Intent Cart Abandonment Saver & Express Checkout', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Exit-Intent Saver', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_exit_intent" value="1" <?php checked($opts['enable_exit_intent'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Detects cursor movement towards closing the browser or mobile inactivity, popping the cart with a flash discount.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="exit_intent_heading"><?php esc_html_e('Banner Heading', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="exit_intent_heading" id="exit_intent_heading" value="<?php echo esc_attr($opts['exit_intent_heading'] ?? 'Wait! Don\'t leave your items behind ⏳'); ?>" class="regular-text" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="exit_intent_message"><?php esc_html_e('Banner Body Message', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <textarea name="exit_intent_message" id="exit_intent_message" rows="3" class="large-text"><?php echo esc_textarea($opts['exit_intent_message'] ?? 'Complete your order now and save an extra 5% off! Code: {coupon}'); ?></textarea>
                <p class="description"><?php esc_html_e('Use {coupon} placeholder to insert the coupon code automatically.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="exit_intent_coupon"><?php esc_html_e('Promo Coupon Code', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="exit_intent_coupon" id="exit_intent_coupon" value="<?php echo esc_attr($opts['exit_intent_coupon'] ?? 'FAST5'); ?>" class="regular-text" />
                <p class="description"><?php esc_html_e('Coupon code to offer customers who are about to leave without checking out.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Auto-Apply Promo Coupon', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="exit_intent_auto_apply" value="1" <?php checked($opts['exit_intent_auto_apply'] ?? 'yes', 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Instantly apply the discount code to the cart session when exit intent triggers.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="exit_intent_idle_seconds"><?php esc_html_e('Mobile Idle Inactivity Delay (Seconds)', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="exit_intent_idle_seconds" id="exit_intent_idle_seconds" value="<?php echo esc_attr($opts['exit_intent_idle_seconds'] ?? 45); ?>" min="5" max="180" /> <?php esc_html_e('seconds', 'rs-cart-drawer-for-woocommerce'); ?>
                <p class="description"><?php esc_html_e('On touch devices, trigger exit recovery after this many seconds of inactivity with items in cart.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Express Checkout Buttons in Drawer', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_express_checkout" value="1" <?php checked($opts['enable_express_checkout'] ?? 'yes', 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Display 1-click Apple Pay, Google Pay, and Stripe Express buttons inside the drawer footer.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>

<div class="boostcart-card boostcart-pro-spotlight-card" style="margin-top:20px;">
    <div class="boostcart-spotlight-icon" style="font-size:36px; margin-bottom:12px;">📧</div>
    <h3 style="margin-top:0;"><?php esc_html_e('Automated Email Cart Recovery (Available in Pro)', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <p class="description" style="font-size:14px; line-height:1.6; max-width:650px;">
        <?php esc_html_e('Capture shoppers\' emails automatically before they leave your store, dispatch customized cart recovery emails with exclusive discount codes, and sync leads to your marketing platforms with BoostCart Pro.', 'rs-cart-drawer-for-woocommerce'); ?>
    </p>

    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin:20px 0; max-width:650px;">
        <h4 style="margin:0 0 10px 0; color:#0f172a;"><?php esc_html_e('Recovery Capabilities:', 'rs-cart-drawer-for-woocommerce'); ?></h4>
        <ul style="margin:0; padding-left:20px; line-height:1.8; color:#475569;">
            <li>✓ <?php esc_html_e('Custom exit-intent modal heading, copy, and discount coupon incentives', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <?php esc_html_e('Automated recovery email dispatch with 1-click cart restore links', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <?php esc_html_e('Direct integration with Klaviyo, Mailchimp, and CRM webhooks', 'rs-cart-drawer-for-woocommerce'); ?></li>
        </ul>
    </div>

    <a href="<?php echo esc_url($upgrade_url); ?>" target="_blank" class="button button-primary button-hero">
        ⭐ <?php esc_html_e('Learn More About Abandonment Recovery in Pro &rarr;', 'rs-cart-drawer-for-woocommerce'); ?>
    </a>
</div>
