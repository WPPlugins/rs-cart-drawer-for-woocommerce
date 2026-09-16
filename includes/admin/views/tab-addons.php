<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3>🛡️ <?php esc_html_e('1-Click Micro Add-Ons ("The Pure Profit Trio")', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <p class="description"><?php esc_html_e('Micro add-on upsells carry up to 100% gross profit margins with 40-60% opt-in rates. Highly lucrative revenue stream for store owners.', 'rs-cart-drawer-for-woocommerce'); ?></p>

    <div class="boostcart-rewards-tier-grid">
        <!-- Addon 1: Shipping Protection (Free) -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>🛡️ <?php esc_html_e('Shipping Protection & Insurance', 'rs-cart-drawer-for-woocommerce'); ?> <span class="boostcart-pill-free">FREE</span></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_shipping_protection" value="1" <?php checked($opts['enable_shipping_protection'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Add-On Fee ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="0.01" min="0.50" name="addon_shipping_protection_price" value="<?php echo esc_attr($opts['addon_shipping_protection_price']); ?>"></label></p>
            <p><label><?php esc_html_e('Display Title', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_shipping_protection_title" value="<?php echo esc_attr($opts['addon_shipping_protection_title']); ?>" class="regular-text"></label></p>
            <p><label><?php esc_html_e('Short Description', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_shipping_protection_desc" value="<?php echo esc_attr($opts['addon_shipping_protection_desc']); ?>" class="regular-text"></label></p>
        </div>

        <!-- Addon 2: Premium Gift Wrapping -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>🎁 <?php esc_html_e('Premium Gift Wrapping', 'rs-cart-drawer-for-woocommerce'); ?></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_gift_wrap" value="1" <?php checked($opts['enable_gift_wrap'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Add-On Fee ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="0.01" min="0.50" name="addon_gift_wrap_price" value="<?php echo esc_attr($opts['addon_gift_wrap_price']); ?>"></label></p>
            <p><label><?php esc_html_e('Display Title', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_gift_wrap_title" value="<?php echo esc_attr($opts['addon_gift_wrap_title']); ?>" class="regular-text"></label></p>
            <p><label><?php esc_html_e('Short Description', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_gift_wrap_desc" value="<?php echo esc_attr($opts['addon_gift_wrap_desc']); ?>" class="regular-text"></label></p>
        </div>

        <!-- Addon 3: VIP Priority Dispatch -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>⚡ <?php esc_html_e('VIP Priority Dispatch', 'rs-cart-drawer-for-woocommerce'); ?></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_priority_dispatch" value="1" <?php checked($opts['enable_priority_dispatch'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Add-On Fee ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="0.01" min="0.50" name="addon_priority_dispatch_price" value="<?php echo esc_attr($opts['addon_priority_dispatch_price']); ?>"></label></p>
            <p><label><?php esc_html_e('Display Title', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_priority_dispatch_title" value="<?php echo esc_attr($opts['addon_priority_dispatch_title']); ?>" class="regular-text"></label></p>
            <p><label><?php esc_html_e('Short Description', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="addon_priority_dispatch_desc" value="<?php echo esc_attr($opts['addon_priority_dispatch_desc']); ?>" class="regular-text"></label></p>
        </div>
    </div>
</div>
