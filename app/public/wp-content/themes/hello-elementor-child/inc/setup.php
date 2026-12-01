<?php
/**
 * Theme setup: textdomain, menus, supports, head hygiene, and <main> landmark wrapper.
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', static function (): void {
	load_child_theme_textdomain( 'hello-elementor-child', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		[ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ]
	);
	add_theme_support(
		'custom-logo',
		[
			'height'      => 96,
			'width'       => 72,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	register_nav_menus(
		[
			'primary'         => __( 'Primary Navigation', 'hello-elementor-child' ),
			'footer_services' => __( 'Footer Services', 'hello-elementor-child' ),
			'footer_sectors'  => __( 'Footer Sectors', 'hello-elementor-child' ),
			'footer_company'  => __( 'Footer Company', 'hello-elementor-child' ),
		]
	);
} );

/**
 * Clean unnecessary WordPress head clutter without interfering with Rank Math SEO or Elementor.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );

/**
 * Output theme-color meta tag and fallback favicon without colliding with Rank Math or WP Site Icon.
 */
add_action( 'wp_head', static function (): void {
	echo '<meta name="theme-color" content="#004041">' . "\n";

	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/brand-mark.png' ) . '">' . "\n";
	}

	$fonts_uri = get_stylesheet_directory_uri() . '/assets/fonts/';
	if ( 'ar' === pp_get_lang() ) {
		echo '<link rel="preload" as="font" href="' . esc_url( $fonts_uri . 'avenir-arabic-regular.otf' ) . '" type="font/otf" crossorigin>' . "\n";
		echo '<link rel="preload" as="font" href="' . esc_url( $fonts_uri . 'avenir-arabic-heavy.otf' ) . '" type="font/otf" crossorigin>' . "\n";
	} else {
		echo '<link rel="preload" as="font" href="' . esc_url( $fonts_uri . 'avenir-next-regular.ttf' ) . '" type="font/ttf" crossorigin>' . "\n";
	}
}, 2 );

/**
 * Ensure <html> always carries an explicit dir attribute (dir="ltr" on English pages).
 */
add_filter( 'language_attributes', static function ( string $output ): string {
	if ( false === stripos( $output, 'dir=' ) ) {
		$dir    = is_rtl() ? 'rtl' : 'ltr';
		$output = 'dir="' . $dir . '" ' . $output;
	}
	return $output;
} );

/**
 * Prevent anchor-only menu links (#about, #services, etc.) from inheriting active page underline.
 */
add_filter( 'nav_menu_css_class', static function ( array $classes, \WP_Post $item ): array {
	if ( isset( $item->url ) && false !== strpos( (string) $item->url, '#' ) ) {
		$classes = array_diff( $classes, [ 'current-menu-item', 'current_page_item', 'current-menu-ancestor' ] );
	}
	return $classes;
}, 10, 2 );

add_filter( 'nav_menu_link_attributes', static function ( array $atts, \WP_Post $item ): array {
	if ( isset( $item->url ) && false !== strpos( (string) $item->url, '#' ) ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}, 10, 2 );

/**
 * Add active language helper class on <body> cleanly.
 */
add_filter( 'body_class', static function ( array $classes ): array {
	$classes[] = 'pp-lang-' . pp_get_lang();
	return $classes;
} );

/**
 * Keep Hello Elementor's skip-link filter aligned to #main if invoked anywhere.
 */
add_filter( 'hello_elementor_skip_link_url', static function (): string {
	return '#main';
} );

/**
 * Wrap Elementor's header-footer page template output in a single <main id="main"> landmark.
 */
add_action( 'elementor/page_templates/header-footer/before_content', static function (): void {
	echo '<main id="main" class="site-main">';
} );

add_action( 'elementor/page_templates/header-footer/after_content', static function (): void {
	echo '</main>';
} );
