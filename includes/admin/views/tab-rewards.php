<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3><?php esc_html_e('Multi-Tier Gamified Progress Bar', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <p class="description"><?php esc_html_e('Incentivize shoppers to add more items to their cart to unlock tiered rewards, driving immediate AOV expansion.', 'rs-cart-drawer-for-woocommerce'); ?></p>
    
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Rewards Bar', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_rewards_bar" value="1" <?php checked($opts['enable_rewards_bar'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </td>
        </tr>
    </table>

    <div class="boostcart-rewards-tier-grid">
        <!-- Tier 1: Free Shipping (Free) -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>🎯 <?php esc_html_e('Tier 1: Free Shipping', 'rs-cart-drawer-for-woocommerce'); ?> <span class="boostcart-pill-free">FREE</span></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="reward_tier1_enabled" value="1" <?php checked($opts['reward_tier1_enabled'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Spend Goal Amount ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="1" min="1" name="reward_tier1_goal" value="<?php echo esc_attr($opts['reward_tier1_goal']); ?>"></label></p>
            <p><label><?php esc_html_e('Reward Title', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="text" name="reward_tier1_title" value="<?php echo esc_attr($opts['reward_tier1_title']); ?>" class="regular-text"></label></p>
        </div>

        <!-- Tier 2: Cart Discount % -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>🎁 <?php esc_html_e('Tier 2: Cart Discount %', 'rs-cart-drawer-for-woocommerce'); ?></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="reward_tier2_enabled" value="1" <?php checked($opts['reward_tier2_enabled'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Spend Goal Amount ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="1" min="1" name="reward_tier2_goal" value="<?php echo esc_attr($opts['reward_tier2_goal']); ?>"></label></p>
            <p><label><?php esc_html_e('Discount Percentage (%)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="1" min="1" max="100" name="reward_tier2_discount" value="<?php echo esc_attr($opts['reward_tier2_discount']); ?>"></label></p>
        </div>

        <!-- Tier 3: Auto-Add Free Gift -->
        <div class="boostcart-tier-box">
            <div class="boostcart-tier-header">
                <h4>🎉 <?php esc_html_e('Tier 3: Free Mystery Gift', 'rs-cart-drawer-for-woocommerce'); ?></h4>
                <label class="boostcart-switch">
                    <input type="checkbox" name="reward_tier3_enabled" value="1" <?php checked($opts['reward_tier3_enabled'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </div>
            <p><label><?php esc_html_e('Spend Goal Amount ($)', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" step="1" min="1" name="reward_tier3_goal" value="<?php echo esc_attr($opts['reward_tier3_goal']); ?>"></label></p>
            <p><label><?php esc_html_e('Free Gift Product ID', 'rs-cart-drawer-for-woocommerce'); ?>: <input type="number" name="reward_tier3_gift_product_id" value="<?php echo esc_attr($opts['reward_tier3_gift_product_id']); ?>"></label></p>
        </div>
    </div>
</div>
