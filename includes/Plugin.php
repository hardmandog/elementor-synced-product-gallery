<?php

namespace ESPG;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Plugin {
    private const MINIMUM_ELEMENTOR_VERSION = '3.20.0';
    private const MINIMUM_PHP_VERSION       = '8.0';

    public static function init(): void {
        add_action( 'plugins_loaded', [ __CLASS__, 'on_plugins_loaded' ] );
    }

    public static function on_plugins_loaded(): void {
        if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
            add_action( 'admin_notices', [ __CLASS__, 'notice_minimum_php_version' ] );
            return;
        }

        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ __CLASS__, 'notice_missing_elementor' ] );
            return;
        }

        if ( defined( 'ELEMENTOR_VERSION' ) && version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
            add_action( 'admin_notices', [ __CLASS__, 'notice_minimum_elementor_version' ] );
            return;
        }

        require_once ESPG_PATH . 'includes/Assets.php';
        require_once ESPG_PATH . 'includes/Widgets/Synced_Product_Gallery.php';

        Assets::init();

        add_action( 'elementor/widgets/register', [ __CLASS__, 'register_widgets' ] );
    }

    public static function register_widgets( $widgets_manager ): void {
        $widgets_manager->register( new Widgets\Synced_Product_Gallery() );
    }

    public static function notice_missing_elementor(): void {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }

        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            esc_html__( 'Elementor Synced Product Gallery requiere que Elementor esté activo.', 'espg' )
        );
    }

    public static function notice_minimum_php_version(): void {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }

        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            esc_html(
                sprintf(
                    /* translators: %s: minimum PHP version. */
                    __( 'Elementor Synced Product Gallery requiere PHP %s o superior.', 'espg' ),
                    self::MINIMUM_PHP_VERSION
                )
            )
        );
    }

    public static function notice_minimum_elementor_version(): void {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }

        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            esc_html(
                sprintf(
                    /* translators: %s: minimum Elementor version. */
                    __( 'Elementor Synced Product Gallery requiere Elementor %s o superior.', 'espg' ),
                    self::MINIMUM_ELEMENTOR_VERSION
                )
            )
        );
    }
}
