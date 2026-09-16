<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Rewards {

    private static $applied_gift_key = 'boostcart_free_gift_item';
    private static $is_syncing_gift = false;

    public static function init() {
        // Apply rewards discount fee if unlocked
        add_action('woocommerce_cart_calculate_fees', array(__CLASS__, 'apply_reward_discounts'));
        
        // Auto handle free gift addition/removal
        add_action('woocommerce_before_calculate_totals', array(__CLASS__, 'handle_free_gift_sync'));
    }

    public static function render_bar() {
        boostcart_get_template('rewards-bar.php');
    }

    private static function is_tier_entitled($tier_id) {
        $options = BoostCart_Settings::get_options();
        if ($tier_id === 'tier1') {
            return ($options['reward_tier1_enabled'] ?? 'yes') === 'yes';
        }
        if ($tier_id === 'tier2') {
            return ($options['reward_tier2_enabled'] ?? 'no') === 'yes';
        }
        if ($tier_id === 'tier3') {
            return ($options['reward_tier3_enabled'] ?? 'no') === 'yes';
        }
        return false;
    }

    public static function get_reward_status() {
        $options = BoostCart_Settings::get_options();
        if ($options['enable_rewards_bar'] !== 'yes') {
            return false;
        }

        $cart = WC()->cart;
        if (!$cart) {
            return false;
        }

        // Calculate eligible subtotal (excluding tax & coupons)
        $subtotal = floatval($cart->get_displayed_subtotal());
        
        $tiers = array();

        // Tier 1: Free Shipping
        if ($options['reward_tier1_enabled'] === 'yes') {
            $goal1 = BoostCart_ShippingSync::resolve_tier1_goal();
            $tiers[] = array(
                'id'             => 'tier1',
                'type'           => 'free_shipping',
                'goal'           => $goal1,
                'title'          => !empty($options['reward_tier1_title']) ? $options['reward_tier1_title'] : __('Free Shipping', 'rs-cart-drawer-for-woocommerce'),
                'icon'           => '🚚',
                'unlocked'       => ($subtotal >= $goal1 && $goal1 > 0),
                'locked_preview' => false,
            );
        }

        // Tier 2: Cart Discount
        if ($options['reward_tier2_enabled'] === 'yes') {
            $goal2           = floatval($options['reward_tier2_goal']);
            $discount_pct    = floatval(!empty($options['reward_tier2_discount']) ? $options['reward_tier2_discount'] : 10.00);
            $tier2_entitled  = self::is_tier_entitled('tier2');
            $tiers[] = array(
                'id'             => 'tier2',
                'type'           => 'discount_percent',
                'amount'         => $discount_pct,
                'goal'           => $goal2,
                'title'          => !empty($options['reward_tier2_title']) ? $options['reward_tier2_title'] : __('Discount', 'rs-cart-drawer-for-woocommerce'),
                'icon'           => '🏷️',
                'unlocked'       => ($subtotal >= $goal2 && $goal2 > 0 && $tier2_entitled),
                'locked_preview' => !$tier2_entitled,
            );
        }

        // Tier 3: Free Gift
        if ($options['reward_tier3_enabled'] === 'yes' && !empty($options['reward_tier3_gift_product_id'])) {
            $goal3           = floatval($options['reward_tier3_goal']);
            $tier3_entitled  = self::is_tier_entitled('tier3');
            $tiers[] = array(
                'id'             => 'tier3',
                'type'           => 'free_gift',
                'product_id'     => absint($options['reward_tier3_gift_product_id']),
                'goal'           => $goal3,
                'title'          => !empty($options['reward_tier3_title']) ? $options['reward_tier3_title'] : __('Free Gift', 'rs-cart-drawer-for-woocommerce'),
                'icon'           => '🎁',
                'unlocked'       => ($subtotal >= $goal3 && $goal3 > 0 && $tier3_entitled),
                'locked_preview' => !$tier3_entitled,
            );
        }

        if (empty($tiers)) {
            return false;
        }

        // Sort tiers by goal ascending
        usort($tiers, function($a, $b) {
            return $a['goal'] <=> $b['goal'];
        });

        $max_goal = end($tiers)['goal'];
        $progress_percent = $max_goal > 0 ? min(100, max(0, ($subtotal / $max_goal) * 100)) : 0;

        // Determine next target tier message
        $next_tier = null;
        foreach ($tiers as $tier) {
            if (!$tier['unlocked']) {
                $next_tier = $tier;
                break;
            }
        }

        if ($next_tier) {
            $diff = $next_tier['goal'] - $subtotal;
            $diff_formatted = wc_price($diff);

            if ($diff > 0) {
                $message = sprintf(
                    /* translators: 1: Amount difference, 2: Reward title */
                    __('Add %1$s more to unlock %2$s!', 'rs-cart-drawer-for-woocommerce'),
                    '<strong>' . $diff_formatted . '</strong>',
                    '<strong>' . esc_html($next_tier['title']) . '</strong>'
                );
            } else {
                /* translators: %s: Reward tier title */
                $message = sprintf(__('🎉 You have reached the goal for %s!', 'rs-cart-drawer-for-woocommerce'), esc_html($next_tier['title']));
            }
        } else {
            $message = __('🎉 Congratulations! You have unlocked all rewards!', 'rs-cart-drawer-for-woocommerce');
        }

        // Track reward unlock events (once per session per tier).
        foreach ($tiers as $tier) {
            if (!empty($tier['unlocked']) && empty($tier['locked_preview'])) {
                $seen = WC()->session ? WC()->session->get('boostcart_unlocked_tiers', array()) : array();
                if (!in_array($tier['id'], $seen, true)) {
                    BoostCart_Stats::track('reward_unlocked');
                    if (WC()->session) {
                        $seen[] = $tier['id'];
                        WC()->session->set('boostcart_unlocked_tiers', $seen);
                    }
                }
            }
        }

        return array(
            'subtotal'         => $subtotal,
            'max_goal'         => $max_goal,
            'progress_percent' => round($progress_percent, 1),
            'tiers'            => $tiers,
            'message'          => $message,
            'color'            => !empty($options['progress_bar_color']) ? $options['progress_bar_color'] : '#10b981'
        );
    }

    public static function apply_reward_discounts($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }

        $options = BoostCart_Settings::get_options();
        if ($options['enable_rewards_bar'] !== 'yes' || $options['reward_tier2_enabled'] !== 'yes' || !self::is_tier_entitled('tier2')) {
            return;
        }

        $goal2   = floatval($options['reward_tier2_goal']);
        $percent = floatval(!empty($options['reward_tier2_discount']) ? $options['reward_tier2_discount'] : 10.00);
        if ($goal2 <= 0 || $percent <= 0) {
            return;
        }

        $subtotal = floatval($cart->get_displayed_subtotal());
        if ($subtotal >= $goal2) {
            $discount_amount = ($subtotal * ($percent / 100));
            if ($discount_amount > 0) {
                /* translators: %d: Percentage discount */
                $label = sprintf(__('Reward: %d%% Cart Discount', 'rs-cart-drawer-for-woocommerce'), $percent);
                $cart->add_fee($label, -$discount_amount, true, 'standard');
            }
        }
    }

    public static function handle_free_gift_sync($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }

        if (self::$is_syncing_gift) {
            return;
        }

        $options = BoostCart_Settings::get_options();
        if ($options['enable_rewards_bar'] !== 'yes' || $options['reward_tier3_enabled'] !== 'yes' || !self::is_tier_entitled('tier3')) {
            return;
        }

        $gift_product_id = absint($options['reward_tier3_gift_product_id']);
        $goal3 = floatval($options['reward_tier3_goal']);
        if (!$gift_product_id || $goal3 <= 0) {
            return;
        }

        self::$is_syncing_gift = true;

        $subtotal = 0;
        $gift_cart_item_key = false;
        $tax_included = function_exists('wc_prices_include_tax') ? wc_prices_include_tax() : false;

        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            if (!empty($cart_item['boostcart_is_free_gift'])) {
                $gift_cart_item_key = $cart_item_key;
                // Set price of gift to 0
                $cart_item['data']->set_price(0);
            } else {
                $line_total = floatval($cart_item['line_subtotal']);
                if ($tax_included && isset($cart_item['line_subtotal_tax'])) {
                    $line_total += floatval($cart_item['line_subtotal_tax']);
                }
                $subtotal += $line_total;
            }
        }

        // Unlocked state
        if ($subtotal >= $goal3) {
            if (!$gift_cart_item_key) {
                // Add free gift
                $cart->add_to_cart($gift_product_id, 1, 0, array(), array('boostcart_is_free_gift' => true));
            }
        } else {
            // Below threshold: remove free gift
            if ($gift_cart_item_key) {
                $cart->remove_cart_item($gift_cart_item_key);
            }
        }

        self::$is_syncing_gift = false;
    }
}
