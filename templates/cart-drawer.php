<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_opts  = BoostCart_Settings::get_options();
$boostcart_cart  = WC()->cart;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ($boostcart_cart && $boostcart_cart->is_empty() && isset($_GET['open_cart'])) {
    $boostcart_all_p = wc_get_products(array('limit' => 1));
    if (!empty($boostcart_all_p)) {
        $boostcart_cart->add_to_cart($boostcart_all_p[0]->get_id(), 1);
    }
}
$boostcart_is_empty     = !$boostcart_cart || $boostcart_cart->is_empty();
$boostcart_count        = $boostcart_cart ? $boostcart_cart->get_cart_contents_count() : 0;
$boostcart_abandonment  = BoostCart_Abandonment::get_config();

do_action('boostcart_before_cart_drawer');
?>
    <div id="boostcart-live-region" class="screen-reader-text" aria-live="polite" aria-atomic="true"></div>

    <!-- Header -->
    <div class="boostcart-drawer-header">
        <div class="boostcart-header-title-wrap">
            <h3 class="boostcart-drawer-title" id="boostcart-drawer-heading">
                🛒 <?php echo esc_html($boostcart_opts['drawer_heading']); ?>
                <span class="boostcart-header-count" id="boostcart-header-count">(<?php echo esc_html($boostcart_count); ?>)</span>
            </h3>
        </div>
        <button type="button" class="boostcart-close-btn" id="boostcart-close-btn" aria-label="<?php esc_attr_e('Close cart drawer', 'rs-cart-drawer-for-woocommerce'); ?>">&times;</button>
    </div>

    <!-- Free Shipping / Rewards Progress Bar -->
    <?php if ($boostcart_opts['enable_rewards_bar'] === 'yes'): ?>
        <div class="boostcart-rewards-bar-wrap" id="boostcart-rewards-wrap">
            <?php BoostCart_Rewards::render_bar(); ?>
        </div>
    <?php endif; ?>

    <!-- Body -->
    <div class="boostcart-drawer-body">
        <?php if ($boostcart_is_empty): ?>
            <!-- Empty State -->
            <div class="boostcart-empty-state">
                <div class="boostcart-empty-icon">🛍️</div>
                <h4 class="boostcart-empty-title"><?php echo esc_html($boostcart_opts['empty_cart_text']); ?></h4>
                <p class="boostcart-empty-sub"><?php esc_html_e('Looks like you haven\'t added anything to your cart yet.', 'rs-cart-drawer-for-woocommerce'); ?></p>
                <?php if ($boostcart_opts['show_continue_shopping'] === 'yes'): ?>
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="button boostcart-shop-btn">
                        <?php echo esc_html($boostcart_opts['continue_shopping_label']); ?> &rarr;
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Urgency Countdown Timer (if enabled) -->
            <?php if (($boostcart_opts['enable_countdown_timer'] ?? 'no') === 'yes'): ?>
                <?php BoostCart_Urgency::render_timer(); ?>
            <?php endif; ?>

            <!-- Item List -->
            <div class="boostcart-items-list" id="boostcart-items-list">
                <?php
                // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
                foreach ($boostcart_cart->get_cart() as $boostcart_item_key => $boostcart_item):
                    $boostcart_product   = apply_filters('woocommerce_cart_item_product', $boostcart_item['data'], $boostcart_item, $boostcart_item_key);
                    $boostcart_product_id = apply_filters('woocommerce_cart_item_product_id', $boostcart_item['product_id'], $boostcart_item, $boostcart_item_key);

                    if (!$boostcart_product || !$boostcart_product->exists() || $boostcart_item['quantity'] <= 0 || !apply_filters('woocommerce_cart_item_visible', true, $boostcart_item, $boostcart_item_key)) {
                        continue;
                    }

                    $boostcart_permalink = apply_filters('woocommerce_cart_item_permalink', $boostcart_product->is_visible() ? $boostcart_product->get_permalink($boostcart_item) : '', $boostcart_item, $boostcart_item_key);
                    $boostcart_thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $boostcart_product->get_image(), $boostcart_item, $boostcart_item_key);
                    $boostcart_name      = apply_filters('woocommerce_cart_item_name', $boostcart_product->get_name(), $boostcart_item, $boostcart_item_key);
                    $boostcart_price     = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($boostcart_product), $boostcart_item, $boostcart_item_key);
                    $boostcart_is_gift   = !empty($boostcart_item['boostcart_is_free_gift']);
                // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
                ?>
                    <div class="boostcart-item-row <?php echo $boostcart_is_gift ? 'is-free-gift-item' : ''; ?>" data-key="<?php echo esc_attr($boostcart_item_key); ?>">
                        <div class="boostcart-item-thumb">
                            <?php if ($boostcart_permalink): ?>
                                <a href="<?php echo esc_url($boostcart_permalink); ?>"><?php echo wp_kses_post($boostcart_thumbnail); ?></a>
                            <?php else: ?>
                                <?php echo wp_kses_post($boostcart_thumbnail); ?>
                            <?php endif; ?>
                        </div>

                        <div class="boostcart-item-details">
                            <h4 class="boostcart-item-title">
                                <?php if ($boostcart_permalink): ?>
                                    <a href="<?php echo esc_url($boostcart_permalink); ?>"><?php echo esc_html($boostcart_name); ?></a>
                                <?php else: ?>
                                    <?php echo esc_html($boostcart_name); ?>
                                <?php endif; ?>
                            </h4>

                            <?php if ($boostcart_is_gift): ?>
                                <span class="boostcart-free-gift-badge">🎁 <?php esc_html_e('FREE REWARD GIFT', 'rs-cart-drawer-for-woocommerce'); ?></span>
                            <?php endif; ?>

                            <?php echo wp_kses_post(wc_get_formatted_cart_item_data($boostcart_item)); ?>

                            <div class="boostcart-item-price-wrap">
                                <span class="boostcart-item-price"><?php echo wp_kses_post($boostcart_price); ?></span>
                            </div>

                            <div class="boostcart-item-actions">
                                <?php if (!$boostcart_is_gift && $boostcart_opts['enable_quantity_buttons'] === 'yes'):
                                    /* translators: %s: product title */
                                    $boostcart_dec_label = sprintf(__('Decrease quantity of %s', 'rs-cart-drawer-for-woocommerce'), $boostcart_name);
                                    /* translators: %s: product title */
                                    $boostcart_qty_label = sprintf(__('Quantity of %s', 'rs-cart-drawer-for-woocommerce'), $boostcart_name);
                                    /* translators: %s: product title */
                                    $boostcart_inc_label = sprintf(__('Increase quantity of %s', 'rs-cart-drawer-for-woocommerce'), $boostcart_name);
                                ?>
                                    <div class="boostcart-qty-stepper">
                                        <button type="button" class="boostcart-qty-btn boostcart-qty-minus" data-key="<?php echo esc_attr($boostcart_item_key); ?>" aria-label="<?php echo esc_attr($boostcart_dec_label); ?>">&minus;</button>
                                        <input type="number" class="boostcart-qty-input" value="<?php echo esc_attr($boostcart_item['quantity']); ?>" min="1" max="<?php echo esc_attr($boostcart_product->get_max_purchase_quantity()); ?>" data-key="<?php echo esc_attr($boostcart_item_key); ?>" aria-label="<?php echo esc_attr($boostcart_qty_label); ?>">
                                        <button type="button" class="boostcart-qty-btn boostcart-qty-plus" data-key="<?php echo esc_attr($boostcart_item_key); ?>" aria-label="<?php echo esc_attr($boostcart_inc_label); ?>">&plus;</button>
                                    </div>
                                <?php elseif ($boostcart_is_gift): ?>
                                    <span class="boostcart-qty-fixed">Qty: 1</span>
                                <?php endif; ?>

                                <?php if (!$boostcart_is_gift && $boostcart_opts['enable_item_remove'] === 'yes'):
                                    /* translators: %s: product title */
                                    $boostcart_rem_label = sprintf(__('Remove %s from cart', 'rs-cart-drawer-for-woocommerce'), $boostcart_name);
                                ?>
                                    <button type="button" class="boostcart-remove-item-btn" data-key="<?php echo esc_attr($boostcart_item_key); ?>" title="<?php esc_attr_e('Remove item', 'rs-cart-drawer-for-woocommerce'); ?>" aria-label="<?php echo esc_attr($boostcart_rem_label); ?>">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php do_action('boostcart_after_cart_item', $boostcart_item, $boostcart_item_key); ?>
                <?php endforeach; ?>
            </div>

            <!-- In-Cart Upsells Carousel -->
            <?php if ($boostcart_opts['enable_upsells'] === 'yes'): ?>
                <div class="boostcart-upsells-wrap" id="boostcart-upsells-wrap">
                    <?php BoostCart_Upsells::render_upsell_carousel(); ?>
                </div>
            <?php endif; ?>

            <!-- 1-Click Micro Add-Ons -->
            <?php if ($boostcart_opts['enable_addons'] === 'yes'): ?>
                <div class="boostcart-addons-wrap" id="boostcart-addons-wrap">
                    <?php BoostCart_Addons::render_addons(); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php if (!$boostcart_is_empty): ?>
        <div class="boostcart-drawer-footer">
            <!-- Coupon Code Field -->
            <?php if ($boostcart_opts['enable_coupon_box'] === 'yes'): ?>
                <div class="boostcart-coupon-wrap">
                    <div class="boostcart-coupon-input-group">
                        <input type="text" id="boostcart-coupon-code" class="boostcart-coupon-input" placeholder="<?php esc_attr_e('Coupon code', 'rs-cart-drawer-for-woocommerce'); ?>" aria-label="<?php esc_attr_e('Coupon code', 'rs-cart-drawer-for-woocommerce'); ?>" />
                        <button type="button" class="button boostcart-coupon-apply-btn" id="boostcart-coupon-btn"><?php esc_html_e('Apply', 'rs-cart-drawer-for-woocommerce'); ?></button>
                    </div>
                    <div class="boostcart-coupon-feedback" id="boostcart-coupon-feedback"></div>
                    <?php if ($boostcart_cart && !empty($boostcart_cart->get_applied_coupons())): ?>
                        <div class="boostcart-active-coupons">
                            <?php foreach ($boostcart_cart->get_applied_coupons() as $boostcart_coupon_code): ?>
                                <span class="boostcart-coupon-pill">
                                    🏷️ <?php echo esc_html($boostcart_coupon_code); ?>
                                    <button type="button" class="boostcart-remove-coupon-btn" data-code="<?php echo esc_attr($boostcart_coupon_code); ?>" aria-label="<?php esc_attr_e('Remove coupon', 'rs-cart-drawer-for-woocommerce'); ?>">&times;</button>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Additional Checkout Note -->
            <?php if ($boostcart_opts['enable_order_notes'] === 'yes'): ?>
                <div class="boostcart-note-wrap">
                    <button type="button" class="boostcart-toggle-note-btn" id="boostcart-toggle-note-btn">+ <?php esc_html_e('Add order note', 'rs-cart-drawer-for-woocommerce'); ?></button>
                    <textarea id="boostcart-order-note" class="boostcart-order-note" style="display:none;" placeholder="<?php esc_attr_e('Special instructions for your order...', 'rs-cart-drawer-for-woocommerce'); ?>" rows="2"></textarea>
                </div>
            <?php endif; ?>

            <?php do_action('boostcart_before_cart_totals'); ?>

            <div class="boostcart-totals-summary">
                <div class="boostcart-subtotal-row">
                    <span><?php esc_html_e('Subtotal', 'rs-cart-drawer-for-woocommerce'); ?></span>
                    <strong class="boostcart-subtotal-value" id="boostcart-subtotal-val"><?php echo wp_kses_post($boostcart_cart->get_cart_subtotal()); ?></strong>
                </div>
                <?php if ($boostcart_cart->get_discount_total() > 0): ?>
                    <div class="boostcart-discount-row">
                        <span><?php esc_html_e('Discounts', 'rs-cart-drawer-for-woocommerce'); ?></span>
                        <strong class="boostcart-discount-value">-<?php echo wp_kses_post(wc_price($boostcart_cart->get_discount_total())); ?></strong>
                    </div>
                <?php endif; ?>
                <div class="boostcart-total-row">
                    <span><?php esc_html_e('Estimated Total', 'rs-cart-drawer-for-woocommerce'); ?></span>
                    <strong class="boostcart-total-value" id="boostcart-total-val"><?php echo wp_kses_post($boostcart_cart->get_total()); ?></strong>
                </div>
                <p class="boostcart-taxes-note"><?php esc_html_e('Taxes & shipping calculated at checkout', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </div>

            <?php do_action('boostcart_after_cart_totals'); ?>

            <div class="boostcart-cta-buttons">
                <?php if ($boostcart_opts['show_checkout_btn'] === 'yes'): ?>
                    <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button boostcart-checkout-btn">
                        🔒 <?php esc_html_e('Proceed to Checkout', 'rs-cart-drawer-for-woocommerce'); ?> &rarr;
                    </a>
                <?php endif; ?>

                <?php if (($boostcart_opts['enable_express_checkout'] ?? 'yes') === 'yes'): ?>
                    <?php if (class_exists('WC_Gateway_Stripe') || class_exists('WC_Payment_Gateways')): ?>
                        <div class="boostcart-express-checkout-wrap">
                            <?php
                            // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
                            do_action('woocommerce_widget_shopping_cart_proceed_to_checkout');
                            ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Trust Badge Line -->
            <?php if ($boostcart_opts['show_trust_badges'] === 'yes'): ?>
                <div class="boostcart-trust-badges">
                    <span>🔒 <?php esc_html_e('256-Bit SSL Encrypted', 'rs-cart-drawer-for-woocommerce'); ?></span>
                    <span>⚡ <?php esc_html_e('Instant Checkout', 'rs-cart-drawer-for-woocommerce'); ?></span>
                    <span>🛡️ <?php esc_html_e('Money-Back Guarantee', 'rs-cart-drawer-for-woocommerce'); ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
