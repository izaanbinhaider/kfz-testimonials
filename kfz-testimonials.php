<?php
/**
 * Plugin Name: KFZ Testimonials
 * Description: Animated testimonial marquee for Elementor — N tracks (rows or columns), per-track direction / speed / delay, manual testimonial-to-track assignment.
 * Version: 1.0.0
 * Author: IbneHaider
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'KTT_VERSION', '1.0.0' );
define( 'KTT_PATH', plugin_dir_path( __FILE__ ) );
define( 'KTT_URL', plugin_dir_url( __FILE__ ) );

final class KFZ_Testimonials_Plugin {

    const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
    const MINIMUM_PHP_VERSION = '7.4';

    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            return;
        }
        if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
            return;
        }
        if ( ! version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '>=' ) ) {
            return;
        }

        add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'enqueue_styles' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
    }

    public function enqueue_styles() {
        wp_enqueue_style( 'kfz-testimonials', KTT_URL . 'assets/css/kfz-testimonials.css', [], KTT_VERSION );
    }

    public function register_widgets( $widgets_manager ) {
        require_once KTT_PATH . 'widgets/kfz-testimonials-widget.php';
        $widgets_manager->register( new \KFZ_Testimonials_Widget() );
    }
}

KFZ_Testimonials_Plugin::instance();
