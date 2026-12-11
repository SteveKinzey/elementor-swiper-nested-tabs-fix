<?php
/**
 * Plugin Name: Elementor Slider & Swiper Fix
 * Plugin URI:  https://github.com/SteveKinzey/elementor-swiper-nested-tabs-fix
 * Description: Adds Previous and Next controls to Elementor article sliders and repairs drag on supported Nested Tabs carousels.
 * Version:     1.1.0
 * Author:      Steve Kinzey / SK America
 * Author URI:  https://sk-america.com
 * License:     MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: elementor-swiper-nested-tabs-fix
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Elementor tested up to: 4.3.4
 * Elementor Pro tested up to: 4.3.2
 */

namespace ElementorSwiperNestedTabsFix;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	const VERSION = '1.1.0';

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
	}

	public function enqueue() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		$assets = plugin_dir_url( __FILE__ ) . 'assets/';
		wp_enqueue_style( 'sk-article-slider', $assets . 'css/article-slider.css', array(), self::VERSION );
		wp_enqueue_script( 'sk-article-slider', $assets . 'js/article-slider.js', array(), self::VERSION, true );
		wp_localize_script(
			'sk-article-slider',
			'skArticleSliderLabels',
			array(
				'group'    => __( 'Browse related articles', 'elementor-swiper-nested-tabs-fix' ),
				'previous' => __( 'Previous', 'elementor-swiper-nested-tabs-fix' ),
				'next'     => __( 'Next', 'elementor-swiper-nested-tabs-fix' ),
			)
		);

		wp_enqueue_script(
			'elementor-swiper-nested-tabs-fix',
			plugin_dir_url( __FILE__ ) . 'assets/js/fix.js',
			array( 'jquery', 'elementor-frontend' ),
			self::VERSION,
			true
		);
	}

	public function elementor_missing_notice() {
		if ( did_action( 'elementor/loaded' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
			esc_html__( 'Elementor Slider & Swiper Fix:', 'elementor-swiper-nested-tabs-fix' ),
			esc_html__( 'Elementor is not active, so this plugin is doing nothing.', 'elementor-swiper-nested-tabs-fix' )
		);
	}
}

Plugin::instance();
