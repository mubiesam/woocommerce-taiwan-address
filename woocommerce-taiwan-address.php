<?php
/*
Plugin Name: WooCommerce Taiwan Address
Description: Taiwan 368 districts with postcode for WooCommerce
Version: 3.0
Author: Open Source
*/

if (!defined('ABSPATH'))
    exit;

define('WTA_PATH', plugin_dir_path(__FILE__));
define('WTA_URL', plugin_dir_url(__FILE__));

require_once WTA_PATH . 'includes/class-loader.php';

WTA_Loader::init();

/* 載入 JS + CSS */
add_action('wp_enqueue_scripts', function () {

    if (is_checkout() || is_account_page()) {

        wp_enqueue_script(
            'wta-checkout',
            WTA_URL . 'assets/js/checkout.js',
            ['jquery'],
            '3.0',
            true
        );

        wp_enqueue_style(
            'wta-style',
            WTA_URL . 'assets/css/address.css',
            [],
            '3.0'
        );

    }

});