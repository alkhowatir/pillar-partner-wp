<?php
/**
 * Hello Elementor Child Theme bootstrap.
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$pp_includes = [
	'/inc/polylang-helpers.php',
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/elementor-fonts.php',
];

foreach ( $pp_includes as $pp_file ) {
	$pp_path = get_stylesheet_directory() . $pp_file;
	if ( file_exists( $pp_path ) ) {
		require_once $pp_path;
	}
}
