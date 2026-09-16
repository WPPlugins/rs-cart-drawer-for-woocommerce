<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Upsells {

    public static function get_in_cart_upsells() {
        $options = BoostCart_Settings::get_options();
        if ($options['enable_upsells'] !== 'yes') {
            return array();
        }

        $cart = WC()->cart;
        if (!$cart || $cart->is_empty()) {
            return array();
        }

        $cart_product_ids = array();
        $cart_category_ids = array();

        foreach ($cart->get_cart() as $item) {
            $product_id = $item['product_id'];
            $cart_product_ids[] = $product_id;
            
            $terms = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
            if (!is_wp_error($terms)) {
                $cart_category_ids = array_merge($cart_category_ids, $terms);
            }
        }

        $cart_product_ids = array_unique($cart_product_ids);
        $cart_category_ids = array_unique($cart_category_ids);
        $limit = max(1, min(10, absint($options['max_upsells'] ?? 4)));
        $upsell_source = $options['upsell_source'] ?? 'bestsellers';
        $recommended_ids = array();

        $custom_ids = array();
        if (!empty($options['custom_upsell_product_ids'])) {
            if (is_array($options['custom_upsell_product_ids'])) {
                $custom_ids = array_map('absint', $options['custom_upsell_product_ids']);
            } else {
                $custom_ids = array_filter(array_map('absint', explode(',', strval($options['custom_upsell_product_ids']))));
            }
        }

        if ($upsell_source === 'custom' && !empty($custom_ids)) {
            $recommended_ids = array_diff($custom_ids, $cart_product_ids);
        } elseif ($upsell_source === 'frequently_bought_together') {
            $recommended_ids = self::get_fbt_recommendations($cart_product_ids, $limit);
        } elseif (($upsell_source === 'related' || $upsell_source === 'categories') && !empty($cart_category_ids)) {
            $args = array(
                'status'    => 'publish',
                'limit'     => $limit,
                // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
                'exclude'   => $cart_product_ids,
                'category'  => $cart_category_ids,
                'orderby'   => 'popularity',
                'return'    => 'ids'
            );
            $recommended_ids = wc_get_products($args);
        }

        // Fallback to bestsellers if not enough products found
        if (count($recommended_ids) < $limit) {
            $fallback_args = array(
                'status'    => 'publish',
                'limit'     => $limit - count($recommended_ids),
                // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
                'exclude'   => array_merge($cart_product_ids, $recommended_ids),
                'orderby'   => 'total_sales',
                'order'     => 'DESC',
                'return'    => 'ids'
            );
            $fallback_ids = wc_get_products($fallback_args);
            $recommended_ids = array_merge($recommended_ids, $fallback_ids);
        }

        $upsell_items = array();
        $enable_discount = (($options['enable_upsell_discount'] ?? 'no') === 'yes');
        $discount_pct = max(1, min(90, absint($options['upsell_discount_percent'] ?? 10)));

        foreach (array_slice($recommended_ids, 0, $limit) as $prod_id) {
            $product = wc_get_product($prod_id);
            if (!$product || !$product->is_in_stock() || !$product->is_purchasable()) {
                continue;
            }

            // Skip variable products that require options selection on product page for basic 1-click
            $is_simple = $product->is_type('simple');
            $price_html = $product->get_price_html();
            $regular_price = floatval($product->get_price());

            if ($enable_discount && $regular_price > 0) {
                $discounted_price = $regular_price * (1 - ($discount_pct / 100));
                $price_display = '<del>' . wc_price($regular_price) . '</del> <ins>' . wc_price($discounted_price) . '</ins>';
            } else {
                $price_display = $price_html;
            }

            $image_id = $product->get_image_id();
            $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail') : wc_placeholder_img_src();

            $upsell_items[] = array(
                'id'            => $product->get_id(),
                'title'         => $product->get_name(),
                'price_html'    => $price_display,
                'image_url'     => $image_url,
                'permalink'     => $product->get_permalink(),
                'is_simple'     => $is_simple,
                'discount_badge'=> $enable_discount ? '-' . $discount_pct . '%' : ''
            );
        }

        return $upsell_items;
    }

    /**
     * "Frequently Bought Together" engine (Pro): mines completed orders that
     * contain a cart product and ranks companion products by co-purchase count.
     */
    public static function get_fbt_recommendations($cart_product_ids, $limit) {
        if (empty($cart_product_ids)) {
            return array();
        }

        // Cache co-purchase maps per cart product for an hour.
        $cache_key   = 'boostcart_fbt_' . md5(wp_json_encode($cart_product_ids));
        $cached      = get_transient($cache_key);
        if (false !== $cached && is_array($cached)) {
            return array_slice($cached, 0, $limit);
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'wc_order_product_lookup';
        $cart_ids   = array_map('absint', array_slice($cart_product_ids, 0, 20));
        $placeholders = implode(',', array_fill(0, count($cart_ids), '%d'));
        $recommended_ids = array();

        // Check if table exists. Caching is handled via transient.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name));
        if ($table_exists === $table_name && !empty($cart_ids)) {
            // phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $sql = "SELECT product_id, COUNT(DISTINCT order_id) as score
                    FROM {$table_name}
                    WHERE order_id IN (
                        SELECT DISTINCT order_id FROM {$table_name} WHERE product_id IN ({$placeholders})
                    )
                    AND product_id NOT IN ({$placeholders})
                    GROUP BY product_id
                    ORDER BY score DESC
                    LIMIT %d";

            $params = array_merge($cart_ids, $cart_ids, array(max(1, $limit)));
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            $raw_ids = $wpdb->get_col($wpdb->prepare($sql, $params));
            // phpcs:enable PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            if (!empty($raw_ids)) {
                $recommended_ids = array_map('absint', $raw_ids);
            }
        }

        set_transient($cache_key, $recommended_ids, HOUR_IN_SECONDS);
        return $recommended_ids;
    }
}
