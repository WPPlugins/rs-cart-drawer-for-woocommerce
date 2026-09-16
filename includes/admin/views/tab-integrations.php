<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card boostcart-pro-spotlight-card">
    <div class="boostcart-spotlight-icon" style="font-size:36px; margin-bottom:12px;">🔌</div>
    <h3 style="margin-top:0;"><?php esc_html_e('Email Marketing & ESP Sync (Available in Pro)', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <p class="description" style="font-size:14px; line-height:1.6; max-width:650px;">
        <?php esc_html_e('Automatically sync leads captured from exit-intent modals directly into your Klaviyo or Mailchimp audience lists. Trigger high-converting abandoned cart email automation sequences instantly.', 'rs-cart-drawer-for-woocommerce'); ?>
    </p>

    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin:20px 0; max-width:650px;">
        <h4 style="margin:0 0 10px 0; color:#0f172a;"><?php esc_html_e('Supported Marketing Integrations:', 'rs-cart-drawer-for-woocommerce'); ?></h4>
        <ul style="margin:0; padding-left:20px; line-height:1.8; color:#475569;">
            <li>✓ <strong>Klaviyo:</strong> <?php esc_html_e('Real-time server-side subscriber push to designated Klaviyo List ID', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <strong>Mailchimp:</strong> <?php esc_html_e('Instant audience sync with double opt-in tag support', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <strong>Secure Storage:</strong> <?php esc_html_e('Encrypted server-side API keys with zero public frontend exposure', 'rs-cart-drawer-for-woocommerce'); ?></li>
        </ul>
    </div>

    <a href="<?php echo esc_url($upgrade_url); ?>" target="_blank" class="button button-primary button-hero">
        ⭐ <?php esc_html_e('Learn More About ESP Sync in Pro &rarr;', 'rs-cart-drawer-for-woocommerce'); ?>
    </a>
</div>

<div class="boostcart-card boostcart-pro-spotlight-card" style="margin-top:20px;">
    <div class="boostcart-spotlight-icon" style="font-size:36px; margin-bottom:12px;">📊</div>
    <h3 style="margin-top:0;"><?php esc_html_e('Conversion Tracking Pixels & Consent Mode (Available in Pro)', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <p class="description" style="font-size:14px; line-height:1.6; max-width:650px;">
        <?php esc_html_e('Dispatch server-aligned cart events (`upsell_added`, `addon_toggled`, `lead_captured`, `purchase`) to Google Analytics 4 and Meta (Facebook) Pixel to optimize your ad spend ROAS.', 'rs-cart-drawer-for-woocommerce'); ?>
    </p>

    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin:20px 0; max-width:650px;">
        <h4 style="margin:0 0 10px 0; color:#0f172a;"><?php esc_html_e('Pixel Tracking Capabilities:', 'rs-cart-drawer-for-woocommerce'); ?></h4>
        <ul style="margin:0; padding-left:20px; line-height:1.8; color:#475569;">
            <li>✓ <strong>GA4 E-Commerce:</strong> <?php esc_html_e('Custom event streams for in-drawer add-ons and milestone rewards', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <strong>Meta Pixel:</strong> <?php esc_html_e('Accurate Conversion API and browser events with deduplication', 'rs-cart-drawer-for-woocommerce'); ?></li>
            <li>✓ <strong>Privacy Compliant:</strong> <?php esc_html_e('Supports WP Consent API and European GDPR cookie banner compliance', 'rs-cart-drawer-for-woocommerce'); ?></li>
        </ul>
    </div>

    <a href="<?php echo esc_url($upgrade_url); ?>" target="_blank" class="button button-primary button-hero">
        ⭐ <?php esc_html_e('Learn More About Pixel Tracking in Pro &rarr;', 'rs-cart-drawer-for-woocommerce'); ?>
    </a>
</div>
