<?php
if (!defined('ABSPATH')) {
    exit;
}

class BoostCart_Template_Loader {

    public static function locate_template($template_name) {
        $template_name = ltrim($template_name, '/');
        if (substr($template_name, -4) !== '.php') {
            $template_name .= '.php';
        }

        // 1. Look in child theme: yourtheme/boostcart/$template_name
        $child_theme_path = get_stylesheet_directory() . '/boostcart/' . $template_name;
        if (file_exists($child_theme_path)) {
            return apply_filters('boostcart_locate_template', $child_theme_path, $template_name);
        }

        // 2. Look in parent theme: yourtheme/boostcart/$template_name
        $parent_theme_path = get_template_directory() . '/boostcart/' . $template_name;
        if (file_exists($parent_theme_path)) {
            return apply_filters('boostcart_locate_template', $parent_theme_path, $template_name);
        }

        // 3. Fallback to plugin default template
        $plugin_path = BOOSTCART_PATH . 'templates/' . $template_name;
        if (file_exists($plugin_path)) {
            return apply_filters('boostcart_locate_template', $plugin_path, $template_name);
        }

        return false;
    }

    public static function get_template($template_name, $args = array()) {
        $located = self::locate_template($template_name);

        if (!$located) {
            return;
        }

        if (!empty($args) && is_array($args)) {
            extract($args); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract
        }

        do_action('boostcart_before_template_part', $template_name, $located, $args);

        include $located;

        do_action('boostcart_after_template_part', $template_name, $located, $args);
    }
}

/**
 * Global helper function to load BoostCart templates with theme override support
 */
if (!function_exists('boostcart_get_template')) {
    function boostcart_get_template($template_name, $args = array()) {
        BoostCart_Template_Loader::get_template($template_name, $args);
    }
}
