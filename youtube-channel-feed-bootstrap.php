<?php
/*
Plugin Name: YouTube Channel Feed Bootstrap
Description: Display YouTube channel videos using Bootstrap with admin options.
Version: 1.1
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

define('YTCFB_VERSION', '1.1');
define('YTCFB_PATH', plugin_dir_path(__FILE__));
define('YTCFB_URL', plugin_dir_url(__FILE__));

include_once YTCFB_PATH . 'includes/settings-page.php';
include_once YTCFB_PATH . 'includes/display-feed.php';

add_action('wp_enqueue_scripts', 'ytcfb_enqueue_scripts');
function ytcfb_enqueue_scripts()
{
    // Only load on frontend pages, not admin or login
    if (!is_admin() && !in_array($GLOBALS['pagenow'], ['wp-login.php'])) {
        wp_enqueue_style('ytcfb-styles', YTCFB_URL . 'assets/css/style.css', [], YTCFB_VERSION);
        wp_enqueue_script('ytcfb-scripts', YTCFB_URL . 'assets/js/scripts.js', ['javascript'], YTCFB_VERSION, true);
    }

    wp_localize_script('ytcfb-load-more', 'ytcfb_ajax', ['ajax_url' => admin_url('admin-ajax.php')]);
}
