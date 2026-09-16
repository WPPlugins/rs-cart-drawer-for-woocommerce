<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_upsells = BoostCart_Upsells::get_in_cart_upsells();
if (empty($boostcart_upsells)) {
    return;
}

$boostcart_upsell_opts = BoostCart_Settings::get_options();
$boostcart_heading     = !empty($boostcart_upsell_opts['upsell_title']) ? $boostcart_upsell_opts['upsell_title'] : __('Frequently Bought Together', 'rs-cart-drawer-for-woocommerce');
?>
<div class="boostcart-upsells-section">
    <div class="boostcart-upsells-header">
        <h4>🛍️ <?php echo esc_html($boostcart_heading); ?></h4>
    </div>
    <div class="boostcart-upsells-slider">
        <?php foreach ($boostcart_upsells as $boostcart_item): ?>
            <div class="boostcart-upsell-card" data-product-id="<?php echo esc_attr($boostcart_item['id']); ?>">
                <div class="boostcart-upsell-image-wrap">
                    <img src="<?php echo esc_url($boostcart_item['image_url']); ?>" alt="<?php echo esc_attr($boostcart_item['title']); ?>" loading="lazy">
                    <?php if (!empty($boostcart_item['discount_badge'])): ?>
                        <span class="boostcart-discount-pill"><?php echo esc_html($boostcart_item['discount_badge']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="boostcart-upsell-info">
                    <h5 class="boostcart-upsell-title">
                        <a href="<?php echo esc_url($boostcart_item['permalink']); ?>" target="_blank" rel="noopener">
                            <?php echo esc_html($boostcart_item['title']); ?>
                        </a>
                    </h5>
                    <div class="boostcart-upsell-price">
                        <?php echo wp_kses_post($boostcart_item['price_html']); ?>
                    </div>
                </div>
                <div class="boostcart-upsell-action">
                    <?php if ($boostcart_item['is_simple']): ?>
                        <button type="button" class="button boostcart-add-upsell-btn" data-product-id="<?php echo esc_attr($boostcart_item['id']); ?>">
                            + <?php esc_html_e('Add', 'rs-cart-drawer-for-woocommerce'); ?>
                        </button>
                    <?php else: ?>
                        <a href="<?php echo esc_url($boostcart_item['permalink']); ?>" class="button boostcart-add-upsell-btn">
                            <?php esc_html_e('Select', 'rs-cart-drawer-for-woocommerce'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
