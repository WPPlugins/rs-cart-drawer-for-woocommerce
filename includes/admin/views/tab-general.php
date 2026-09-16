<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3><?php esc_html_e('Slide Cart Engine & Behavior', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Slide Cart', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_drawer" value="1" <?php checked($opts['enable_drawer'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Enable the interactive slide-out drawer cart across your store.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Auto-Open on Add to Cart', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="auto_open_on_add" value="1" <?php checked($opts['auto_open_on_add'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Automatically slide open the drawer whenever a customer clicks "Add to cart".', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Suppress Theme Mini-Cart / Drawer', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="suppress_theme_cart" value="1" <?php checked($opts['suppress_theme_cart'] ?? 'yes', 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Prevents conflicting duplicate slide carts or popups from popular themes (Astra, Flatsome, OceanWP, Kadence, GeneratePress).', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="drawer_position"><?php esc_html_e('Drawer Position', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <select name="drawer_position" id="drawer_position">
                    <option value="right" <?php selected($opts['drawer_position'], 'right'); ?>><?php esc_html_e('Right Side (Standard)', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="left" <?php selected($opts['drawer_position'], 'left'); ?>><?php esc_html_e('Left Side', 'rs-cart-drawer-for-woocommerce'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Floating Cart Launcher', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_floating_button" value="1" <?php checked($opts['enable_floating_button'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Display a sleek floating cart bubble with live item counter on the screen.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="floating_button_position"><?php esc_html_e('Floating Button Position', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <select name="floating_button_position" id="floating_button_position">
                    <option value="bottom-right" <?php selected($opts['floating_button_position'], 'bottom-right'); ?>><?php esc_html_e('Bottom Right', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="bottom-left" <?php selected($opts['floating_button_position'], 'bottom-left'); ?>><?php esc_html_e('Bottom Left', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="middle-right" <?php selected($opts['floating_button_position'], 'middle-right'); ?>><?php esc_html_e('Middle Right', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="middle-left" <?php selected($opts['floating_button_position'], 'middle-left'); ?>><?php esc_html_e('Middle Left', 'rs-cart-drawer-for-woocommerce'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Coupon Drawer', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_coupon_form" value="1" <?php checked($opts['enable_coupon_form'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Allow customers to apply and remove discount codes directly inside the slide cart.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Order Notes / Special Instructions', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_order_notes" value="1" <?php checked($opts['enable_order_notes'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Let customers add special gift notes or delivery instructions inside the slide cart.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="show_cart_on_pages"><?php esc_html_e('Display Location Rule', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <select name="show_cart_on_pages" id="show_cart_on_pages">
                    <option value="all" <?php selected($opts['show_cart_on_pages'] ?? 'all', 'all'); ?>><?php esc_html_e('All Pages (Standard)', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="shop_only" <?php selected($opts['show_cart_on_pages'] ?? 'all', 'shop_only'); ?>><?php esc_html_e('Shop & Product Pages Only', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="exclude_cart_checkout" <?php selected($opts['show_cart_on_pages'] ?? 'all', 'exclude_cart_checkout'); ?>><?php esc_html_e('Hide on Cart & Checkout Pages', 'rs-cart-drawer-for-woocommerce'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Item Controls & Buttons', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label style="display:block;margin-bottom:8px;">
                    <input type="checkbox" name="enable_quantity_buttons" value="1" <?php checked($opts['enable_quantity_buttons'] ?? 'yes', 'yes'); ?>>
                    <?php esc_html_e('Show +/- quantity stepper buttons', 'rs-cart-drawer-for-woocommerce'); ?>
                </label>
                <label style="display:block;margin-bottom:8px;">
                    <input type="checkbox" name="enable_item_remove" value="1" <?php checked($opts['enable_item_remove'] ?? 'yes', 'yes'); ?>>
                    <?php esc_html_e('Show item remove / trash button', 'rs-cart-drawer-for-woocommerce'); ?>
                </label>
                <label style="display:block;margin-bottom:8px;">
                    <input type="checkbox" name="show_item_total" value="1" <?php checked($opts['show_item_total'] ?? 'yes', 'yes'); ?>>
                    <?php esc_html_e('Show line item subtotal', 'rs-cart-drawer-for-woocommerce'); ?>
                </label>
                <label style="display:block;margin-bottom:8px;">
                    <input type="checkbox" name="show_item_sku" value="1" <?php checked($opts['show_item_sku'] ?? 'no', 'yes'); ?>>
                    <?php esc_html_e('Show product SKU in drawer', 'rs-cart-drawer-for-woocommerce'); ?>
                </label>
                <label style="display:block;margin-bottom:8px;">
                    <input type="checkbox" name="show_view_cart_btn" value="1" <?php checked($opts['show_view_cart_btn'] ?? 'yes', 'yes'); ?>>
                    <?php esc_html_e('Show "View Cart" secondary button in drawer footer', 'rs-cart-drawer-for-woocommerce'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="empty_cart_button_text"><?php esc_html_e('Empty Cart Button Text', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="empty_cart_button_text" id="empty_cart_button_text" value="<?php echo esc_attr($opts['empty_cart_button_text'] ?? 'Start Shopping'); ?>" class="regular-text" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="empty_cart_button_url"><?php esc_html_e('Empty Cart Custom URL', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="url" name="empty_cart_button_url" id="empty_cart_button_url" value="<?php echo esc_attr($opts['empty_cart_button_url'] ?? ''); ?>" placeholder="https://yourstore.com/shop" class="regular-text" />
                <p class="description"><?php esc_html_e('Leave blank to use default WooCommerce Shop page URL.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>
