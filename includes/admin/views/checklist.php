<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_is_dismissed = get_user_meta(get_current_user_id(), 'boostcart_checklist_dismissed', true);
if ($boostcart_is_dismissed === 'yes') {
    return;
}

$boostcart_step1_done = ($opts['enable_drawer'] ?? 'yes') === 'yes';
$boostcart_step2_done = ($opts['enable_rewards_bar'] ?? 'yes') === 'yes' && floatval($opts['reward_tier1_goal'] ?? 0) > 0;
$boostcart_step3_done = ($opts['enable_upsells'] ?? 'yes') === 'yes' || ($opts['enable_shipping_protection'] ?? 'yes') === 'yes';

$boostcart_total_steps    = 3;
$boostcart_completed_count = ($boostcart_step1_done ? 1 : 0) + ($boostcart_step2_done ? 1 : 0) + ($boostcart_step3_done ? 1 : 0);
$boostcart_progress_pct   = intval(($boostcart_completed_count / $boostcart_total_steps) * 100);
?>
<div class="boostcart-checklist-card" id="boostcart-checklist-box">
    <div class="boostcart-checklist-header">
        <div>
            <h3>🚀 <?php esc_html_e('Quick-Start Conversion Setup', 'rs-cart-drawer-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Complete these 3 essential steps to optimize your store for maximum Average Order Value (AOV).', 'rs-cart-drawer-for-woocommerce'); ?></p>
        </div>
        <div class="boostcart-checklist-actions">
            <div class="boostcart-progress-pill">
                <span><?php echo esc_html($boostcart_completed_count); ?> / <?php echo esc_html($boostcart_total_steps); ?> <?php esc_html_e('Completed', 'rs-cart-drawer-for-woocommerce'); ?> (<?php echo esc_html($boostcart_progress_pct); ?>%)</span>
                <div class="boostcart-progress-mini-bar">
                    <div class="boostcart-progress-mini-fill" style="width: <?php echo esc_attr($boostcart_progress_pct); ?>%;"></div>
                </div>
            </div>
            <button type="button" class="button button-link boostcart-checklist-dismiss-btn" id="boostcart-dismiss-checklist" title="<?php esc_attr_e('Dismiss Checklist', 'rs-cart-drawer-for-woocommerce'); ?>">&times;</button>
        </div>
    </div>

    <div class="boostcart-checklist-steps">
        <div class="boostcart-step-item <?php echo $boostcart_step1_done ? 'is-completed' : ''; ?>">
            <div class="boostcart-step-checkbox"><?php echo $boostcart_step1_done ? '✓' : '1'; ?></div>
            <div class="boostcart-step-info">
                <strong><?php esc_html_e('1. Slide Cart Activated', 'rs-cart-drawer-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('High-speed slide drawer is active and replacing standard cart redirects.', 'rs-cart-drawer-for-woocommerce'); ?></span>
            </div>
            <a href="?page=boostcart-settings&tab=general" class="button button-small"><?php echo $boostcart_step1_done ? esc_html__('Configured ✓', 'rs-cart-drawer-for-woocommerce') : esc_html__('Configure', 'rs-cart-drawer-for-woocommerce'); ?></a>
        </div>

        <div class="boostcart-step-item <?php echo $boostcart_step2_done ? 'is-completed' : ''; ?>">
            <div class="boostcart-step-checkbox"><?php echo $boostcart_step2_done ? '✓' : '2'; ?></div>
            <div class="boostcart-step-info">
                <strong><?php esc_html_e('2. Free Shipping Spend Goal Set', 'rs-cart-drawer-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('Encourages shoppers to add more items to reach threshold (e.g. $50).', 'rs-cart-drawer-for-woocommerce'); ?></span>
            </div>
            <a href="?page=boostcart-settings&tab=rewards" class="button button-small">
                <?php
                /* translators: %s: tier 1 goal amount */
                echo $boostcart_step2_done ? sprintf(esc_html__('Goal: $%s', 'rs-cart-drawer-for-woocommerce'), esc_html($opts['reward_tier1_goal'])) : esc_html__('Set Goal', 'rs-cart-drawer-for-woocommerce');
                ?>
            </a>
        </div>

        <div class="boostcart-step-item <?php echo $boostcart_step3_done ? 'is-completed' : ''; ?>">
            <div class="boostcart-step-checkbox"><?php echo $boostcart_step3_done ? '✓' : '3'; ?></div>
            <div class="boostcart-step-info">
                <strong><?php esc_html_e('3. Cross-Sells & Micro Add-Ons Active', 'rs-cart-drawer-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('Recommend relevant items and shipping protection right inside the customer cart.', 'rs-cart-drawer-for-woocommerce'); ?></span>
            </div>
            <a href="?page=boostcart-settings&tab=upsells" class="button button-small"><?php echo $boostcart_step3_done ? esc_html__('Active ✓', 'rs-cart-drawer-for-woocommerce') : esc_html__('Configure', 'rs-cart-drawer-for-woocommerce'); ?></a>
        </div>
    </div>
</div>
