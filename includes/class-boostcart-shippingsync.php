<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Free-shipping tier synced with real WooCommerce shipping zones/methods (Pro).
 *
 * Instead of a manual goal number, the merchant can let Tier 1 read its
 * threshold from the actual "Free shipping" method configured in shipping
 * zones, so the progress bar always matches what checkout will really charge.
 */
class BoostCart_ShippingSync {

    const TRANSIENT_KEY = 'boostcart_free_shipping_threshold';

    public static function init() {
        // Clear transient cache when shipping zones or methods change
        add_action('woocommerce_shipping_zone_method_added', array(__CLASS__, 'clear_cache'));
        add_action('woocommerce_shipping_zone_method_status_toggled', array(__CLASS__, 'clear_cache'));
        add_action('woocommerce_shipping_zone_method_deleted', array(__CLASS__, 'clear_cache'));
        add_action('woocommerce_update_options_shipping', array(__CLASS__, 'clear_cache'));
    }

    public static function clear_cache() {
        delete_transient(self::TRANSIENT_KEY);
    }

    /**
     * Returns the free-shipping min amount from shipping zones, or 0 if none.
     */
    public static function get_free_shipping_threshold() {
        $cached = get_transient(self::TRANSIENT_KEY);
        if (false !== $cached) {
            return floatval($cached);
        }

        if (!class_exists('WC_Shipping_Zones') || !function_exists('wc_get_shipping_zone')) {
            return 0.0;
        }

        $thresholds = array();

        // Scan every zone's Free Shipping instances.
        $zones = WC_Shipping_Zones::get_zones();
        foreach ($zones as $zone) {
            foreach ($zone['shipping_methods'] as $method) {
                if ('free_shipping' !== ($method['id'] ?? '')) {
                    continue;
                }
                // requires = 'min_amount' | 'coupon' | 'both' | '' (always free)
                $requires   = isset($method['settings']['requires']) ? $method['settings']['requires'] : '';
                $min_amount = isset($method['settings']['min_amount']) ? floatval($method['settings']['min_amount']) : 0.0;

                if ('' === $requires || 'coupon' === $requires) {
                    $thresholds[] = 0.0;
                } elseif ('min_amount' === $requires || 'both' === $requires || 'either' === $requires) {
                    $thresholds[] = $min_amount;
                }
            }
        }

        // Also check the "Locations not covered by your zones" zone (zone 0).
        $default_zone = new WC_Shipping_Zone(0);
        foreach ($default_zone->get_shipping_methods() as $method) {
            if ('free_shipping' !== $method->id) {
                continue;
            }
            $requires   = $method->get_option('requires', '');
            $min_amount = floatval($method->get_option('min_amount', 0));
            if ('' === $requires || 'coupon' === $requires) {
                $thresholds[] = 0.0;
            } else {
                $thresholds[] = $min_amount;
            }
        }

        $result = 0.0;
        if (!empty($thresholds)) {
            // Friendliest threshold wins (lowest bar the shopper must clear).
            $result = floatval(min($thresholds));
        }

        set_transient(self::TRANSIENT_KEY, $result, 12 * HOUR_IN_SECONDS);
        return $result;
    }

    /**
     * Resolves the effective Tier-1 goal: synced value if Pro + sync enabled,
     * otherwise the manual setting.
     */
    public static function resolve_tier1_goal() {
        $options = BoostCart_Settings::get_options();

        if (($options['shipping_sync_enabled'] ?? 'no') === 'yes') {
            $synced = self::get_free_shipping_threshold();
            if ($synced > 0) {
                return $synced;
            }
        }

        return max(0, floatval($options['reward_tier1_goal']));
    }
}
