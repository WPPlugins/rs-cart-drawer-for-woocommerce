<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Honest cart reservation timer.
 *
 * The countdown is anchored to a server-side timestamp stored in the WooCommerce
 * session, so it cannot be reset by refreshing or by tampering with sessionStorage.
 * When the timer expires, the reservation message stops showing (the cart itself is
 * never cleared, so nothing is destroyed) and the merchant can optionally attach an
 * on-expiry hook (boostcart_timer_expired).
 */
class BoostCart_Timer {

    const SESSION_KEY = 'boostcart_reservation_expires';

    public static function get_timer_config() {
        $options = BoostCart_Settings::get_options();
        if ($options['enable_timer'] !== 'yes') {
            return false;
        }

        $cart = WC()->cart;
        if (!$cart || $cart->is_empty()) {
            self::clear();
            return false;
        }

        $minutes      = max(1, min(60, absint($options['timer_duration'])));
        $total_seconds = $minutes * 60;

        // Anchor: created once per cart lifecycle, server-side.
        $expires_at = absint(WC()->session->get(self::SESSION_KEY));
        if (!$expires_at) {
            $expires_at = time() + $total_seconds;
            WC()->session->set(self::SESSION_KEY, $expires_at);
        }

        // Expired? Reservation window over — stop displaying urgency messaging.
        if ($expires_at <= time()) {
            return false;
        }

        $raw_text = !empty($options['timer_message']) ? $options['timer_message'] : 'Items in your cart are reserved for {timer} minutes!';

        return array(
            'enabled'       => true,
            'expires_at'    => $expires_at,
            'server_now'    => time(),
            'total_seconds' => $total_seconds,
            'text_template' => $raw_text,
            'bg_color'      => !empty($options['timer_bg_color']) ? $options['timer_bg_color'] : '#fef3c7',
            'text_color'    => !empty($options['timer_text_color']) ? $options['timer_text_color'] : '#92400e'
        );
    }

    /**
     * Reset the reservation anchor whenever the cart contents change.
     */
    public static function maybe_reset_on_cart_change() {
        if (WC()->session) {
            WC()->session->set(self::SESSION_KEY, 0);
        }
    }

    public static function clear() {
        if (WC()->session) {
            WC()->session->__unset(self::SESSION_KEY);
        }
    }
}
