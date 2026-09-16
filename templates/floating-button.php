<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_float_opts  = BoostCart_Settings::get_options();
$boostcart_float_cart  = WC()->cart;
$boostcart_float_count = $boostcart_float_cart ? $boostcart_float_cart->get_cart_contents_count() : 0;
$boostcart_float_pos   = !empty($boostcart_float_opts['floating_button_position']) ? $boostcart_float_opts['floating_button_position'] : 'bottom-right';
?>
<div id="boostcart-floating-launcher" class="boostcart-floating-btn boostcart-launcher-pos-<?php echo esc_attr($boostcart_float_pos); ?>" role="button" tabindex="0" aria-label="<?php esc_attr_e('Open Cart', 'rs-cart-drawer-for-woocommerce'); ?>">
    <div class="boostcart-launcher-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
    </div>
    <span class="boostcart-launcher-badge <?php echo $boostcart_float_count === 0 ? 'is-empty' : ''; ?>" id="boostcart-launcher-count">
        <?php echo esc_html($boostcart_float_count); ?>
    </span>
</div>
