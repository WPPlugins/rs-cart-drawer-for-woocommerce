<?php
if (!defined('ABSPATH')) {
    exit;
}

$boostcart_timer_config = BoostCart_Timer::get_timer_config();
if (!$boostcart_timer_config || empty($boostcart_timer_config['enabled'])) {
    return;
}

$boostcart_total_seconds = $boostcart_timer_config['total_seconds'];
$boostcart_expires_at    = $boostcart_timer_config['expires_at'];
$boostcart_server_now    = $boostcart_timer_config['server_now'];
$boostcart_template      = $boostcart_timer_config['text_template'];
$boostcart_display_text  = str_replace('{timer}', '<span class="boostcart-timer-clock" data-expires="' . esc_attr($boostcart_expires_at) . '" data-server-now="' . esc_attr($boostcart_server_now) . '">--:--</span>', esc_html($boostcart_template));
?>
<div class="boostcart-timer-banner" id="boostcart-timer-banner" data-total-seconds="<?php echo esc_attr($boostcart_total_seconds); ?>" style="background-color:<?php echo esc_attr($boostcart_timer_config['bg_color']); ?>; color:<?php echo esc_attr($boostcart_timer_config['text_color']); ?>;">
    <span class="boostcart-timer-icon">⏳</span>
    <span class="boostcart-timer-text"><?php echo wp_kses_post($boostcart_display_text); ?></span>
</div>
