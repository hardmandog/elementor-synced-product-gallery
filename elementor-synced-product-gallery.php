<?php
/**
 * Plugin Name: Elementor Synced Product Gallery
 * Plugin URI:  https://example.com/
 * Description: Widget nativo de Elementor para mostrar una galería tipo producto sin WooCommerce, con imagen principal sincronizada, miniaturas, swipe, lightbox opcional y enfoque en rendimiento.
 * Version:     1.0.0
 * Author:      OpenAI
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: espg
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'ESPG_VERSION' ) ) {
    define( 'ESPG_VERSION', '1.0.0' );
}

if ( ! defined( 'ESPG_FILE' ) ) {
    define( 'ESPG_FILE', __FILE__ );
}

if ( ! defined( 'ESPG_PATH' ) ) {
    define( 'ESPG_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'ESPG_URL' ) ) {
    define( 'ESPG_URL', plugin_dir_url( __FILE__ ) );
}

require_once ESPG_PATH . 'includes/Plugin.php';

\ESPG\Plugin::init();

// ─── Auto-updater desde GitHub ──────────────────────────────────────────────
require_once __DIR__ . '/class-github-updater.php';
new GitHub_Updater( __FILE__, 'hardmandog', 'elementor-synced-product-gallery' );
