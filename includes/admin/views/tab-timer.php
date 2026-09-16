<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="boostcart-card">
    <h3><?php esc_html_e('Cart Reservation Urgency FOMO Timer', 'rs-cart-drawer-for-woocommerce'); ?></h3>
    <table class="form-table">
        <tr>
            <th scope="row"><?php esc_html_e('Enable Urgency Countdown Timer', 'rs-cart-drawer-for-woocommerce'); ?></th>
            <td>
                <label class="boostcart-switch">
                    <input type="checkbox" name="enable_timer" value="1" <?php checked($opts['enable_timer'], 'yes'); ?>>
                    <span class="boostcart-slider"></span>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="timer_duration"><?php esc_html_e('Timer Duration (Minutes)', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="number" name="timer_duration" id="timer_duration" value="<?php echo esc_attr($opts['timer_duration']); ?>" min="1" max="60" /> <?php esc_html_e('minutes', 'rs-cart-drawer-for-woocommerce'); ?>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="timer_message"><?php esc_html_e('Urgency Banner Message', 'rs-cart-drawer-for-woocommerce'); ?></label></th>
            <td>
                <input type="text" name="timer_message" id="timer_message" value="<?php echo esc_attr($opts['timer_message']); ?>" class="regular-text" />
                <p class="description"><?php esc_html_e('Use {timer} tag where the countdown clock should appear.', 'rs-cart-drawer-for-woocommerce'); ?></p>
            </td>
        </tr>
    </table>
</div>
