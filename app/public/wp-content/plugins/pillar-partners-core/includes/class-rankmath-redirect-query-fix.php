<?php
/**
 * Preserve #fragment order when Rank Math appends incoming query parameters (e.g. UTMs) to redirects.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core;

defined( 'ABSPATH' ) || exit;

final class RankMath_Redirect_Query_Fix {

	private static bool $pending_query_merge = false;

	public static function init(): void {
		add_filter( 'rank_math/redirection/add_query_string', [ self::class, 'intercept_query_append' ], 999, 1 );
		add_filter( 'wp_redirect', [ self::class, 'merge_query_before_fragment' ], 10, 2 );
	}

	public static function intercept_query_append( mixed $add ): bool {
		if ( true !== $add ) {
			return (bool) $add;
		}

		$raw_query = self::get_incoming_query_string();
		if ( '' === $raw_query ) {
			return true;
		}

		self::$pending_query_merge = true;

		// Prevent Rank Math from concatenating ?query onto the end of a #fragment URL.
		return false;
	}

	public static function merge_query_before_fragment( string $location, int $status ): string {
		if ( ! self::$pending_query_merge ) {
			return $location;
		}

		self::$pending_query_merge = false;

		if ( '' === $location || $status < 300 || $status >= 400 ) {
			return $location;
		}

		$raw_query = self::get_incoming_query_string();
		if ( '' === $raw_query ) {
			return $location;
		}

		$parts = wp_parse_url( $location );
		if ( ! is_array( $parts ) ) {
			return $location;
		}

		$existing_params = [];
		if ( isset( $parts['query'] ) && '' !== $parts['query'] ) {
			wp_parse_str( $parts['query'], $existing_params );
		}

		$incoming_params = [];
		wp_parse_str( $raw_query, $incoming_params );

		$merged = $existing_params + $incoming_params;
		if ( [] === $merged ) {
			return $location;
		}

		$rebuilt = '';
		if ( isset( $parts['scheme'] ) ) {
			$rebuilt .= $parts['scheme'] . '://';
		}
		if ( isset( $parts['user'] ) ) {
			$rebuilt .= $parts['user'];
			if ( isset( $parts['pass'] ) ) {
				$rebuilt .= ':' . $parts['pass'];
			}
			$rebuilt .= '@';
		}
		if ( isset( $parts['host'] ) ) {
			$rebuilt .= $parts['host'];
			if ( isset( $parts['port'] ) ) {
				$rebuilt .= ':' . $parts['port'];
			}
		}

		$rebuilt .= $parts['path'] ?? '';
		$rebuilt .= '?' . http_build_query( $merged, '', '&', PHP_QUERY_RFC3986 );

		if ( isset( $parts['fragment'] ) && '' !== $parts['fragment'] ) {
			$rebuilt .= '#' . $parts['fragment'];
		}

		return esc_url_raw( $rebuilt );
	}

	private static function get_incoming_query_string(): string {
		if ( isset( $_SERVER['QUERY_STRING'] ) && is_string( $_SERVER['QUERY_STRING'] ) && '' !== $_SERVER['QUERY_STRING'] ) {
			return ltrim( wp_unslash( $_SERVER['QUERY_STRING'] ), '?' );
		}

		if ( isset( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] ) ) {
			$parsed = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_QUERY );
			if ( is_string( $parsed ) && '' !== $parsed ) {
				return $parsed;
			}
		}

		return '';
	}
}
