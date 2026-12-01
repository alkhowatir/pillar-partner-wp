<?php
/**
 * Elementor Free Addon Loader.
 *
 * Enforces compatibility gates, registers widget categories, registers per-widget assets,
 * and wires custom widgets via the modern elementor/widgets/register hook.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core;

use Elementor\Elements_Manager;
use Elementor\Widgets_Manager;

defined( 'ABSPATH' ) || exit;

final class Elementor_Loader {

	private const MIN_ELEMENTOR_VERSION = '3.20.0';

	public static function init(): void {
		if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, self::MIN_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ self::class, 'render_version_notice' ] );
			return;
		}

		add_action( 'elementor/elements/categories_registered', [ self::class, 'register_category' ] );
		add_action( 'elementor/frontend/after_register_scripts', [ self::class, 'register_scripts' ] );
		add_action( 'elementor/widgets/register', [ self::class, 'register_widgets' ] );
	}

	public static function render_version_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Pillar Partners Core custom widgets require Elementor 3.20.0 or higher.', 'pillar-partners-core' )
		);
	}

	public static function register_category( Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			'pillar-partners',
			[
				'title' => esc_html__( 'Pillar Partners', 'pillar-partners-core' ),
				'icon'  => 'eicon-plug',
			]
		);
	}

	public static function register_scripts(): void {
		wp_register_script(
			'pp-assessment',
			PILLAR_PARTNERS_CORE_URL . 'assets/js/pp-assessment.js',
			[ 'elementor-frontend' ],
			PILLAR_PARTNERS_CORE_VERSION,
			true
		);

		wp_register_script(
			'pp-careers-preview',
			PILLAR_PARTNERS_CORE_URL . 'assets/js/pp-careers-preview.js',
			[ 'elementor-frontend' ],
			PILLAR_PARTNERS_CORE_VERSION,
			true
		);
	}

	public static function register_widgets( Widgets_Manager $widgets_manager ): void {
		$widgets = [
			'widgets/class-pp-service-accordion-widget.php' => \PillarPartners\Core\Widgets\PP_Service_Accordion_Widget::class,
			'widgets/class-pp-assessment-widget.php'        => \PillarPartners\Core\Widgets\PP_Assessment_Widget::class,
			'widgets/class-pp-careers-preview-widget.php'   => \PillarPartners\Core\Widgets\PP_Careers_Preview_Widget::class,
		];

		foreach ( $widgets as $relative_path => $class_name ) {
			$widget_file = PILLAR_PARTNERS_CORE_DIR . $relative_path;
			if ( file_exists( $widget_file ) ) {
				require_once $widget_file;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
