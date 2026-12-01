<?php
/**
 * Plugin Name:       Pillar Partners Core
 * Plugin URI:        https://pillarpartners.sa/
 * Description:       Site functionality plugin providing reusable Elementor Free template shortcodes and custom Elementor Free widgets for Pillar Partners.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            Pillar Partners
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pillar-partners-core
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'PILLAR_PARTNERS_CORE_VERSION', '1.0.0' );
define( 'PILLAR_PARTNERS_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PILLAR_PARTNERS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once PILLAR_PARTNERS_CORE_DIR . 'includes/class-elementor-loader.php';
require_once PILLAR_PARTNERS_CORE_DIR . 'includes/class-fluentform-locale-fix.php';
require_once PILLAR_PARTNERS_CORE_DIR . 'includes/class-rankmath-redirect-query-fix.php';

// Initialize AJAX locale routing before Polylang::init() (plugins_loaded:1).
\PillarPartners\Core\FluentForm_Locale_Fix::init();
\PillarPartners\Core\RankMath_Redirect_Query_Fix::init();

/**
 * Activation lifecycle: enforce minimum PHP version and flush rewrite rules.
 */
register_activation_hook( __FILE__, static function (): void {
	if ( version_compare( PHP_VERSION, '8.2', '<' ) ) {
		deactivate_plugins( plugin_basename( __FILE__ ) );
		wp_die( esc_html__( 'Pillar Partners Core requires PHP 8.2 or higher.', 'pillar-partners-core' ) );
	}
	flush_rewrite_rules();
} );

/**
 * Deactivation lifecycle: flush rewrite rules without deleting user data.
 */
register_deactivation_hook( __FILE__, static function (): void {
	flush_rewrite_rules();
} );

/**
 * Boot Elementor Free integration once all plugins are loaded.
 */
add_action( 'plugins_loaded', static function (): void {
	if ( did_action( 'elementor/loaded' ) ) {
		\PillarPartners\Core\Elementor_Loader::init();
	}
} );

/**
 * Reusable saved Elementor Free template shortcode: [el_template id="123"]
 */
add_action( 'init', static function (): void {
	add_shortcode( 'el_template', static function ( array|string $atts ): string {
		$atts = shortcode_atts( [ 'id' => 0 ], (array) $atts, 'el_template' );
		$id   = absint( $atts['id'] );

		if ( ! $id || ! did_action( 'elementor/loaded' ) ) {
			return '';
		}

		return \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $id, true );
	} );
} );

/**
 * Security hardening: restrict REST user enumeration for unauthenticated requests.
 */
add_filter( 'rest_endpoints', static function ( array $endpoints ): array {
	if ( ! is_user_logged_in() && ! current_user_can( 'list_users' ) ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

/**
 * Security hardening: enforce Fluent Forms CSRF nonce verification on submissions.
 */
add_filter( 'fluentform/nonce_verify', '__return_true' );

/**
 * Security hardening: enforce rel="noopener noreferrer" on all target="_blank" links.
 */
add_filter( 'wp_targeted_link_rel', static fn (): string => 'noopener noreferrer' );
