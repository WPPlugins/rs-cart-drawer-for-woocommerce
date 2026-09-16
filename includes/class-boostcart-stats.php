<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Lightweight attribution & ROI engine.
 *
 * Tracks the events BoostCart influences (upsell adds, add-on attach rates,
 * reward unlocks, exit-intent saves) as daily aggregates in a single option,
 * and attributes completed orders back to their BoostCart touchpoints so the
 * admin dashboard can show real money numbers instead of marketing claims.
 */
class BoostCart_Stats {

    const OPTION_KEY = 'boostcart_stats';

    public static function init() {
        // Frontend touchpoint events (AJAX handlers call these directly).

        // Order attribution at checkout.
        add_action('woocommerce_checkout_create_order', array(__CLASS__, 'attribute_order'), 20, 2);
        add_action('woocommerce_store_api_checkout_order_processed', array(__CLASS__, 'attribute_blocks_order'), 20, 2);

        // Monthly rollup pruning.
        if (!wp_next_scheduled('boostcart_stats_prune')) {
            wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'boostcart_stats_prune');
        }
        add_action('boostcart_stats_prune', array(__CLASS__, 'prune'));
        register_deactivation_hook(BOOSTCART_FILE, array(__CLASS__, 'clear_schedule'));
    }

    public static function clear_schedule() {
        wp_clear_scheduled_hook('boostcart_stats_prune');
    }

    /**
     * Record an event into today's aggregate.
     *
     * @param string $event    Event key: upsell_added | upsell_revenue | addon_attached | addon_revenue |
     *                         reward_unlocked | exit_intent_shown | exit_intent_captured | lead_captured |
     *                         order_bump_added | order_bump_revenue | drawer_opened.
     * @param float  $amount   Monetary value attributed to the event (optional).
     */
    public static function track($event, $amount = 0.0) {
        $stats   = get_option(self::OPTION_KEY, array());
        $today   = gmdate('Y-m-d');

        if (!isset($stats[$today])) {
            $stats[$today] = array();
        }
        if (!isset($stats[$today][$event])) {
            $stats[$today][$event] = array('count' => 0, 'amount' => 0.0);
        }

        $stats[$today][$event]['count']++;
        $stats[$today][$event]['amount'] += floatval($amount);

        update_option(self::OPTION_KEY, $stats, false);
    }

    /**
     * Aggregated totals over the last N days.
     */
    public static function get_summary($days = 30) {
        $stats = get_option(self::OPTION_KEY, array());
        $cutoff = gmdate('Y-m-d', strtotime('-' . absint($days) . ' days'));

        $summary = array(
            'upsell_count' => 0, 'upsell_revenue' => 0.0,
            'addon_count' => 0, 'addon_revenue' => 0.0,
            'bump_count' => 0, 'bump_revenue' => 0.0,
            'reward_unlocks' => 0,
            'exit_shown' => 0, 'exit_captured' => 0,
            'leads' => 0,
            'attributed_orders' => 0, 'attributed_revenue' => 0.0,
        );

        foreach ($stats as $day => $events) {
            if ($day < $cutoff) {
                continue;
            }
            foreach ($events as $event => $data) {
                switch ($event) {
                    case 'upsell_added':
                        $summary['upsell_count'] += $data['count'];
                        $summary['upsell_revenue'] += $data['amount'];
                        break;
                    case 'addon_attached':
                        $summary['addon_count'] += $data['count'];
                        $summary['addon_revenue'] += $data['amount'];
                        break;
                    case 'order_bump_added':
                        $summary['bump_count'] += $data['count'];
                        $summary['bump_revenue'] += $data['amount'];
                        break;
                    case 'reward_unlocked':
                        $summary['reward_unlocks'] += $data['count'];
                        break;
                    case 'exit_intent_shown':
                        $summary['exit_shown'] += $data['count'];
                        break;
                    case 'lead_captured':
                        $summary['leads'] += $data['count'];
                        break;
                    case 'attributed_order':
                        $summary['attributed_orders'] += $data['count'];
                        $summary['attributed_revenue'] += $data['amount'];
                        break;
                }
            }
        }

        return $summary;
    }

    /**
     * Session-scoped touchpoints for the current shopper's cart.
     */
    public static function record_touch($touch, $value = null) {
        if (!WC()->session) {
            return;
        }
        $touches = WC()->session->get('boostcart_touches', array());
        if (null === $value) {
            if (!in_array($touch, $touches, true)) {
                $touches[] = $touch;
            }
        } else {
            $touches[$touch] = $value;
        }
        WC()->session->set('boostcart_touches', $touches);
    }

    public static function get_touches() {
        return WC()->session ? WC()->session->get('boostcart_touches', array()) : array();
    }

    /**
     * Attribute a completed order to its BoostCart touchpoints.
     */
    public static function attribute_order($order, $data = array()) {
        $touches = self::get_touches();
        if (empty($touches)) {
            return;
        }

        $total      = floatval($order->get_total());
        $has_coupon = !empty($touches['exit_coupon']);
        $flags      = array();

        $has_boost = !empty($touches['upsells']) || !empty($touches['addons']);
        if ($has_boost) {
            self::track('attributed_order', $total);
        }
        if (!empty($touches['upsells'])) {
            $flags[] = 'upsells';
        }
        if (!empty($touches['addons'])) {
            $flags[] = 'addons';
        }
        if ($has_coupon) {
            self::track('recovered_order', $total);
            $flags[] = 'recovery:' . $touches['exit_coupon'];
        }
        if (!empty($touches['email'])) {
            self::track('captured_lead_order', $total);
            $flags[] = 'lead';
        }

        $order->update_meta_data('_boostcart_attribution', implode('|', $flags));
    }

    /**
     * Blocks-based checkout (WooCommerce Cart/Checkout Blocks) support.
     */
    public static function attribute_blocks_order($order, $request = array()) {
        self::attribute_order($order, $request);
    }

    /**
     * Keep 90 days of aggregates.
     */
    public static function prune() {
        $stats  = get_option(self::OPTION_KEY, array());
        $cutoff = gmdate('Y-m-d', strtotime('-90 days'));
        $pruned = array_filter($stats, function($day) use ($cutoff) {
            return $day >= $cutoff;
        }, ARRAY_FILTER_USE_KEY);
        if (count($pruned) !== count($stats)) {
            update_option(self::OPTION_KEY, $pruned, false);
        }
    }
}
