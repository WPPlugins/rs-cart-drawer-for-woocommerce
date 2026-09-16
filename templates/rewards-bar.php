<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_reward_data = BoostCart_Rewards::get_reward_status();
if (!$boostcart_reward_data || empty($boostcart_reward_data['tiers'])) {
    return;
}

$boostcart_percent = $boostcart_reward_data['progress_percent'];
$boostcart_message = $boostcart_reward_data['message'];
$boostcart_tiers   = $boostcart_reward_data['tiers'];
?>
<div class="boostcart-rewards-container" id="boostcart-rewards-container">
    <div class="boostcart-rewards-message" id="boostcart-rewards-msg">
        <?php echo wp_kses_post($boostcart_message); ?>
    </div>

    <div class="boostcart-progress-track">
        <div class="boostcart-progress-fill" style="width: <?php echo esc_attr($boostcart_percent); ?>%;"></div>

        <div class="boostcart-reward-milestones">
            <?php
            $boostcart_max_goal = $boostcart_reward_data['max_goal'];
            foreach ($boostcart_tiers as $boostcart_tier):
                $boostcart_pos   = $boostcart_max_goal > 0 ? ($boostcart_tier['goal'] / $boostcart_max_goal) * 100 : 100;
                $boostcart_unlocked = $boostcart_tier['unlocked'];
                $boostcart_class = $boostcart_unlocked ? 'is-unlocked' : 'is-locked';
            ?>
                <div class="boostcart-milestone <?php echo esc_attr($boostcart_class); ?>" style="left: <?php echo esc_attr($boostcart_pos); ?>%;" title="<?php echo esc_attr($boostcart_tier['title'] . ' (' . wp_strip_all_tags(wc_price($boostcart_tier['goal'])) . ')'); ?>">
                    <span class="boostcart-milestone-icon"><?php echo esc_html($boostcart_tier['icon']); ?></span>
                    <span class="boostcart-milestone-dot"></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
