<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3><?php esc_html_e('Drawer Palette & Aesthetics', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><label for="primary_color"><?php esc_html_e('Primary Accent Color', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="primary_color" id="primary_color" value="<?php echo esc_attr($opts['primary_color']); ?>" />
                <p class="description"><?php esc_html_e('Used for progress bars, primary highlights, and floating launcher.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="progress_bar_color"><?php esc_html_e('Rewards Progress Fill Color', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="progress_bar_color" id="progress_bar_color" value="<?php echo esc_attr($opts['progress_bar_color'] ?? '#10b981'); ?>" />
                <p class="description"><?php esc_html_e('Color of the gamified Free Shipping & Rewards progress bar.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="checkout_btn_bg"><?php esc_html_e('Checkout Button Background', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="checkout_btn_bg" id="checkout_btn_bg" value="<?php echo esc_attr($opts['checkout_btn_bg']); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="checkout_btn_text"><?php esc_html_e('Checkout Button Text Color', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="checkout_btn_text" id="checkout_btn_text" value="<?php echo esc_attr($opts['checkout_btn_text']); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="view_cart_button_bg"><?php esc_html_e('View Cart Button Background', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="view_cart_button_bg" id="view_cart_button_bg" value="<?php echo esc_attr($opts['view_cart_button_bg'] ?? '#f1f5f9'); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="view_cart_button_text"><?php esc_html_e('View Cart Button Text Color', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="color" name="view_cart_button_text" id="view_cart_button_text" value="<?php echo esc_attr($opts['view_cart_button_text'] ?? '#0f172a'); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="drawer_width"><?php esc_html_e('Drawer Width (px)', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="drawer_width" id="drawer_width" value="<?php echo esc_attr($opts['drawer_width']); ?>" min="320" max="600" step="10" /> px
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="border_radius"><?php esc_html_e('Border Radius (px)', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="border_radius" id="border_radius" value="<?php echo esc_attr($opts['border_radius']); ?>" min="0" max="30" step="1" /> px
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Live Simulator', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <button type="button" class="button button-secondary" id="boostcart-trigger-preview">👁️ <?php esc_html_e('Open Live Drawer Simulator', 'rs-cart-drawer-for-woocommerce'); ?></button>
                <p class="description"><?php esc_html_e('Preview how your colors, rewards bar, and buttons will look to customers.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>

<!-- Admin Live Preview Modal -->
<div id="boostcart-preview-modal" class="boostcart-modal-backdrop" style="display:none;">
    <div class="boostcart-modal-dialog boostcart-preview-modal-dialog">
        <div class="boostcart-modal-header">
            <h3>🛍️ <?php esc_html_e('Live Slide Cart Simulator', 'rs-cart-drawer-for-woocommerce'); ?></h3>
            <button type="button" class="boostcart-modal-close" id="boostcart-preview-close">&times;</button>
        </div>
        <div class="boostcart-modal-body">
            <div class="boostcart-preview-mockup" id="boostcart-preview-box">
                <div style="font-size:13px;font-weight:700;color:#0f172a;" id="boostcart-preview-reward-text">
                    🎉 <?php esc_html_e('Add $15.00 more to unlock Free Shipping!', 'rs-cart-drawer-for-woocommerce'); ?>
                </div>
                <div class="boostcart-preview-rewards-bar">
                    <div class="boostcart-preview-rewards-fill" id="boostcart-preview-bar-fill"></div>
                </div>

                <div class="boostcart-preview-item">
                    <div class="boostcart-preview-thumb">📦</div>
                    <div style="flex:1;">
                        <strong style="font-size:13px;display:block;">Premium Cotton Tee</strong>
                        <span style="font-size:12px;color:#64748b;">Qty: 1 &times; $35.00</span>
                    </div>
                </div>

                <div style="margin-top:14px;padding-top:10px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;font-size:14px;font-weight:700;">
                    <span><?php esc_html_e('Subtotal:', 'rs-cart-drawer-for-woocommerce'); ?></span>
                    <span>$35.00</span>
                </div>

                <button type="button" class="boostcart-preview-btn" id="boostcart-preview-btn-checkout">
                    🔒 <?php esc_html_e('Proceed to Checkout &bull; $35.00', 'rs-cart-drawer-for-woocommerce'); ?>
                </button>
            </div>
        </div>
        <div class="boostcart-modal-footer">
            <span style="font-size:12px;color:#64748b;"><?php esc_html_e('Changes reflect in real-time as you pick colors.', 'rs-cart-drawer-for-woocommerce'); ?></span>
            <button type="button" class="button button-secondary" id="boostcart-preview-done"><?php esc_html_e('Close Preview', 'rs-cart-drawer-for-woocommerce'); ?></button>
        </div>
    </div>
</div>
