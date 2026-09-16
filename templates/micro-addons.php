<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_addons = BoostCart_Addons::get_addons_payload();
if (empty($boostcart_addons)) {
    return;
}
?>
<div class="boostcart-micro-addons-wrap">
    <h5 class="boostcart-micro-addons-title">✨ <?php esc_html_e('Add-On Perks & Protection', 'rs-cart-drawer-for-woocommerce'); ?></h5>
    <div class="boostcart-micro-addons-list">
        <?php foreach ($boostcart_addons as $boostcart_addon): ?>
            <label class="boostcart-addon-item <?php echo $boostcart_addon['is_active'] ? 'is-active' : ''; ?>" for="boostcart-addon-<?php echo esc_attr($boostcart_addon['id']); ?>">
                <div class="boostcart-addon-left">
                    <span class="boostcart-addon-icon"><?php echo esc_html($boostcart_addon['icon']); ?></span>
                    <div class="boostcart-addon-info">
                        <span class="boostcart-addon-name">
                            <?php echo esc_html($boostcart_addon['title']); ?>
                            <strong class="boostcart-addon-price">(+<?php echo wp_kses_post($boostcart_addon['price_html']); ?>)</strong>
                        </span>
                        <p class="boostcart-addon-desc"><?php echo esc_html($boostcart_addon['desc']); ?></p>
                    </div>
                </div>
                <div class="boostcart-addon-toggle">
                    <input type="checkbox" 
                           id="boostcart-addon-<?php echo esc_attr($boostcart_addon['id']); ?>" 
                           class="boostcart-addon-checkbox" 
                           data-addon-id="<?php echo esc_attr($boostcart_addon['id']); ?>" 
                           <?php checked($boostcart_addon['is_active'], true); ?>>
                    <span class="boostcart-addon-switch"></span>
                </div>
            </label>
        <?php endforeach; ?>
    </div>
</div>
