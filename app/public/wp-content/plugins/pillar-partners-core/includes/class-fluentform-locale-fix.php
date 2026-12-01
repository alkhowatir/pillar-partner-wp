<?php
/**
 * Ensure Fluent Forms AJAX submissions resolve the form's Polylang language & WordPress locale
 * so English Form #4 returns English validation/CSRF/tamper messages and Arabic Form #3 returns Arabic.
 *
 * @package PillarPartnersCore
 */

declare(strict_types=1);

namespace PillarPartners\Core;

defined( 'ABSPATH' ) || exit;

final class FluentForm_Locale_Fix {

	/** @var array{slug: string, locale: string}|null */
	private static ?array $target = null;

	public static function init(): void {
		if ( ! function_exists( 'wp_doing_ajax' ) || ! wp_doing_ajax() ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Locale routing runs before Fluent Forms verifies nonce.
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( (string) $_REQUEST['action'] ) ) : '';
		if ( 'fluentform_submit' !== $action ) {
			return;
		}

		self::$target = self::resolve_target_locale();
		if ( null === self::$target ) {
			return;
		}

		add_filter( 'pll_preferred_language', [ self::class, 'filter_preferred_language' ], 999 );
		add_filter( 'pre_determine_locale', [ self::class, 'filter_determine_locale' ], 999 );
	}

	public static function filter_preferred_language( mixed $slug ): mixed {
		return null !== self::$target ? self::$target['slug'] : $slug;
	}

	public static function filter_determine_locale( ?string $locale ): ?string {
		return null !== self::$target ? self::$target['locale'] : $locale;
	}

	/**
	 * @return array{slug: string, locale: string}|null
	 */
	private static function resolve_target_locale(): ?array {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Inspecting form_id to load matching language for error responses.
		$form_id = isset( $_REQUEST['form_id'] ) ? absint( wp_unslash( $_REQUEST['form_id'] ) ) : 0;

		if ( 4 === $form_id ) {
			return [ 'slug' => 'en', 'locale' => 'en_US' ];
		}
		if ( 3 === $form_id ) {
			return [ 'slug' => 'ar', 'locale' => 'ar' ];
		}

		// Fallback for any additional forms using serialized referer path.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw_data = isset( $_POST['data'] ) && is_string( $_POST['data'] ) ? wp_unslash( $_POST['data'] ) : '';
		if ( '' !== $raw_data ) {
			$parsed = [];
			parse_str( $raw_data, $parsed );
			$referer = isset( $parsed['_wp_http_referer'] ) && is_string( $parsed['_wp_http_referer'] ) ? $parsed['_wp_http_referer'] : '';
			if ( 1 === preg_match( '#^/en(?:/|$)#', $referer ) ) {
				return [ 'slug' => 'en', 'locale' => 'en_US' ];
			}
		}

		return null;
	}
}
