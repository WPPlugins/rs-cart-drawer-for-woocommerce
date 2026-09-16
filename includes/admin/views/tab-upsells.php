<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3><?php esc_html_e('In-Cart Cross-Sells & Upsells', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable In-Cart Upsells', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_upsells" value="1" <?php checked($opts['enable_upsells'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="upsell_title"><?php esc_html_e('Upsell Widget Title', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="upsell_title" id="upsell_title" value="<?php echo esc_attr($opts['upsell_title']); ?>" class="regular-text" />
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="upsell_source"><?php esc_html_e('Upsell Product Source', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <select name="upsell_source" id="upsell_source">
                    <option value="bestsellers" <?php selected($opts['upsell_source'], 'bestsellers'); ?>><?php esc_html_e('Store Bestsellers', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="categories" <?php selected($opts['upsell_source'], 'categories'); ?>><?php esc_html_e('Smart Matching Category Cross-Sells', 'rs-cart-drawer-for-woocommerce'); ?></option>
                    <option value="custom" <?php selected($opts['upsell_source'], 'custom'); ?>><?php esc_html_e('Hand-Picked Specific Product IDs', 'rs-cart-drawer-for-woocommerce'); ?></option>
                </select>
                <p class="description"><?php esc_html_e('Choose how relevant cross-sells are populated inside the customer slide drawer.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="custom_upsell_product_ids"><?php esc_html_e('Custom Upsell Product IDs', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <?php
                $boostcart_custom_pids = !empty($opts['custom_upsell_product_ids']) ? (is_array($opts['custom_upsell_product_ids']) ? implode(', ', $opts['custom_upsell_product_ids']) : $opts['custom_upsell_product_ids']) : '';
                ?>
                <input type="text" name="custom_upsell_product_ids" id="custom_upsell_product_ids" value="<?php echo esc_attr($boostcart_custom_pids); ?>" placeholder="e.g. 102, 105, 114" class="regular-text" />
                <p class="description"><?php esc_html_e('Comma-separated list of product IDs to recommend when source is set to Hand-Picked.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="max_upsells"><?php esc_html_e('Maximum Upsells Displayed', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="max_upsells" id="max_upsells" value="<?php echo esc_attr($opts['max_upsells'] ?? 4); ?>" min="1" max="10" />
                <p class="description"><?php esc_html_e('Number of recommended items displayed inside the drawer carousel slider (1 to 10).', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Exclusive In-Cart Discount', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_upsell_discount" value="1" <?php checked($opts['enable_upsell_discount'] ?? 'no', 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
                <p class="description"><?php esc_html_e('Offer an exclusive discount when items are added directly from the drawer.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="upsell_discount_percent"><?php esc_html_e('Upsell Discount Percentage (%)', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="upsell_discount_percent" id="upsell_discount_percent" value="<?php echo esc_attr($opts['upsell_discount_percent'] ?? 10); ?>" min="1" max="90" /> %
            </td>
        </tr>
    </table>
</div>
