<?php
/**
 * Enqueue child theme stylesheets and deferred frontend JavaScript.
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function (): void {
	$theme_dir = get_stylesheet_directory();
	$theme_uri = get_stylesheet_directory_uri();

	// Child theme renders its own header.php / footer.php, so remove Hello Elementor's header-footer.css.
	wp_dequeue_style( 'hello-elementor-header-footer' );

	$fonts_path = $theme_dir . '/assets/css/fonts.css';
	if ( file_exists( $fonts_path ) ) {
		wp_enqueue_style(
			'pp-fonts',
			$theme_uri . '/assets/css/fonts.css',
			[],
			(string) filemtime( $fonts_path )
		);
	}

	$tokens_path = $theme_dir . '/assets/css/tokens.css';
	if ( file_exists( $tokens_path ) ) {
		wp_enqueue_style(
			'pp-tokens',
			$theme_uri . '/assets/css/tokens.css',
			wp_style_is( 'pp-fonts', 'enqueued' ) ? [ 'pp-fonts' ] : [],
			(string) filemtime( $tokens_path )
		);
	}

	$main_deps = [ 'hello-elementor', 'hello-elementor-theme-style' ];
	if ( wp_style_is( 'pp-tokens', 'enqueued' ) ) {
		$main_deps[] = 'pp-tokens';
	}
	if ( wp_style_is( 'elementor-frontend', 'registered' ) ) {
		$main_deps[] = 'elementor-frontend';
	}

	$main_path = $theme_dir . '/assets/css/main.css';
	if ( file_exists( $main_path ) ) {
		wp_enqueue_style(
			'pp-main',
			$theme_uri . '/assets/css/main.css',
			$main_deps,
			(string) filemtime( $main_path )
		);
	}

	$el_over_path = $theme_dir . '/assets/css/elementor-overrides.css';
	if ( file_exists( $el_over_path ) ) {
		wp_enqueue_style(
			'pp-elementor-overrides',
			$theme_uri . '/assets/css/elementor-overrides.css',
			wp_style_is( 'pp-main', 'enqueued' ) ? [ 'pp-main' ] : $main_deps,
			(string) filemtime( $el_over_path )
		);
	}

	$style_deps = wp_style_is( 'pp-elementor-overrides', 'enqueued' )
		? [ 'pp-elementor-overrides' ]
		: ( wp_style_is( 'pp-main', 'enqueued' ) ? [ 'pp-main' ] : $main_deps );
	$style_path = $theme_dir . '/style.css';
	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_uri(),
		$style_deps,
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : '1.0.0'
	);

	$app_js_path = $theme_dir . '/assets/js/app.js';
	if ( file_exists( $app_js_path ) ) {
		wp_enqueue_script(
			'pp-app',
			$theme_uri . '/assets/js/app.js',
			[],
			(string) filemtime( $app_js_path ),
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);
	}
}, 20 );
