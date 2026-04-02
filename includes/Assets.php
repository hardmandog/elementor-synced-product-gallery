<?php

namespace ESPG;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Assets {
    public static function init(): void {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'register' ] );
        add_action( 'elementor/editor/before_enqueue_scripts', [ __CLASS__, 'register' ] );
    }

    public static function register(): void {
        wp_register_style(
            'espg-widget',
            ESPG_URL . 'assets/css/widget-synced-product-gallery.css',
            [],
            ESPG_VERSION
        );

        wp_register_script(
            'espg-widget',
            ESPG_URL . 'assets/js/widget-synced-product-gallery.js',
            [ 'elementor-frontend' ],
            ESPG_VERSION,
            true
        );
    }
}
