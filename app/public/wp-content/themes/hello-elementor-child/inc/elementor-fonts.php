<?php
/**
 * Register Pillar Partners self-hosted typography inside Elementor Free.
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_filter( 'elementor/fonts/groups', static function ( array $groups ): array {
	$groups['pillar_partners'] = __( 'Pillar Partners Fonts', 'hello-elementor-child' );
	return $groups;
} );

add_filter( 'elementor/fonts/additional_fonts', static function ( array $fonts ): array {
	$fonts['Avenir Next']   = 'pillar_partners';
	$fonts['Avenir Arabic'] = 'pillar_partners';
	return $fonts;
} );
