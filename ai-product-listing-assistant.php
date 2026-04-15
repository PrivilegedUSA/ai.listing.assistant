<?php
/**
 * Plugin Name: A.I. Listing Assistant for WooCommerce
 * Description: Generate WooCommerce product listing drafts from product images and notes using AI.
 * Version: 0.1.14
 * Author: Privileged Designs
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: ai-listing-assistant
 * Domain Path: /languages
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'APLA_VERSION' ) ) {
    define( 'APLA_VERSION', '0.1.14' );
}

if ( ! defined( 'APLA_FILE' ) ) {
    define( 'APLA_FILE', __FILE__ );
}

if ( ! defined( 'APLA_PATH' ) ) {
    define( 'APLA_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'APLA_URL' ) ) {
    define( 'APLA_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'APLA_IS_PRO' ) ) {
    define( 'APLA_IS_PRO', false );
}

require_once APLA_PATH . 'includes/class-plugin.php';

function apla_boot_plugin() {
    $plugin = new APLA_Plugin();
    $plugin->run();
}

apla_boot_plugin();
