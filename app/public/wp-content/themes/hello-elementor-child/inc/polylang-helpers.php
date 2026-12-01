<?php
/**
 * Polylang bilingual helpers, URL resolvers, UI strings, and menu fallbacks.
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

/**
 * Return active language slug ('ar' or 'en'), defaulting to 'ar'.
 */
function pp_get_lang(): string {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( is_string( $lang ) && '' !== $lang ) {
			return ( 0 === strpos( $lang, 'en' ) ) ? 'en' : 'ar';
		}
	}

	return 'ar';
}

/**
 * Return target language switcher attributes and URL via Polylang.
 *
 * @return array{url: string, lang: string, hreflang: string, label: string, aria_label: string}
 */
function pp_get_lang_switch_data(): array {
	$current = pp_get_lang();
	$target  = ( 'ar' === $current ) ? 'en' : 'ar';
	$url     = '';

	if ( function_exists( 'pll_the_languages' ) ) {
		$languages = pll_the_languages( [ 'raw' => 1 ] );
		if ( is_array( $languages ) ) {
			if ( isset( $languages[ $target ]['url'] ) && is_string( $languages[ $target ]['url'] ) ) {
				$url = $languages[ $target ]['url'];
			} else {
				foreach ( $languages as $slug => $data ) {
					if ( 0 === strpos( (string) $slug, $target ) && ! empty( $data['url'] ) ) {
						$url = (string) $data['url'];
						break;
					}
				}
			}
		}
	}

	if ( '' === $url ) {
		if ( function_exists( 'pll_home_url' ) ) {
			$url = (string) pll_home_url( $target );
		} else {
			$url = home_url( 'en' === $target ? '/en/' : '/' );
		}
	}

	return [
		'url'        => $url,
		'lang'       => $target,
		'hreflang'   => $target,
		'label'      => ( 'en' === $target ) ? 'English' : 'العربية',
		'aria_label' => ( 'en' === $target ) ? 'Switch to English' : 'التبديل إلى العربية',
	];
}

/**
 * Resolve the active language URL for a page slug or home section fragment.
 */
function pp_get_page_url( string $slug_base, string $fragment = '' ): string {
	$lang      = pp_get_lang();
	$slug_base = trim( $slug_base, '/' );
	$fragment  = ltrim( $fragment, '#' );

	if ( '' === $slug_base || 'home' === $slug_base ) {
		$home = function_exists( 'pll_home_url' )
			? (string) pll_home_url( $lang )
			: home_url( 'en' === $lang ? '/en/' : '/' );

		return '' !== $fragment ? trailingslashit( $home ) . '#' . $fragment : $home;
	}

	$candidates = [
		$slug_base,
		$slug_base . '-' . $lang,
		$slug_base . '-en',
		$slug_base . '-ar',
	];

	$page = null;
	foreach ( $candidates as $candidate ) {
		$found = get_page_by_path( $candidate );
		if ( $found instanceof WP_Post ) {
			$page = $found;
			break;
		}
	}

	if ( $page instanceof WP_Post ) {
		$target_id = $page->ID;
		if ( function_exists( 'pll_get_post' ) ) {
			$translated_id = pll_get_post( $page->ID, $lang );
			if ( is_int( $translated_id ) && $translated_id > 0 ) {
				$target_id = $translated_id;
			}
		}

		if ( 'publish' === get_post_status( $target_id ) ) {
			$permalink = (string) get_permalink( $target_id );
			return '' !== $fragment ? trailingslashit( $permalink ) . '#' . $fragment : $permalink;
		}
	}

	$home = pp_get_page_url( 'home' );
	$hash = '' !== $fragment ? $fragment : $slug_base;

	return trailingslashit( $home ) . '#' . $hash;
}

/**
 * Render a CSS-masked SVG icon span matching the static design system.
 */
function pp_icon( string $name ): string {
	return '<span class="icon icon-' . esc_attr( $name ) . '" aria-hidden="true"></span>';
}

/**
 * Return localized UI labels matching the source corporate site.
 *
 * @return array<string, string>
 */
function pp_ui_strings( ?string $lang = null ): array {
	$lang = $lang ?? pp_get_lang();

	$strings = [
		'ar' => [
			'skip'             => 'انتقل إلى المحتوى',
			'home_aria'        => 'بيلار بارتنرز — الرئيسية',
			'home_label'       => 'الرئيسية',
			'navigation'       => 'التنقل الرئيسي',
			'mobile_nav'       => 'قائمة التنقل',
			'open_nav'         => 'فتح قائمة التنقل',
			'header_cta'       => 'احجز استشارة',
			'assessment'       => 'تقييم الدخول إلى السوق',
			'contact'          => 'تواصل معنا',
			'contact_link'     => 'تواصل مع خبرائنا',
			'contact_channels' => 'معلومات التواصل',
			'contact_whatsapp' => 'الواتساب',
			'contact_linkedin' => 'لينكدان',
			'footer_services'  => 'خدماتنا',
			'footer_sectors'   => 'القطاعات',
			'footer_company'   => 'عن الشركة',
			'rights'           => 'بيلار بارتنرز. جميع الحقوق محفوظة.',
			'design_credit'    => 'صُمّم هذا الموقع بواسطة',
			'back_to_top'      => 'العودة إلى الأعلى',
			'404_eyebrow'      => 'خطأ 404',
			'404_title'        => 'لم يتم العثور على الصفحة المطلوبة',
			'404_desc'         => 'قد يكون الرابط قد تغيّر أو أن الصفحة غير متوفرة حالياً. يمكنكم العودة إلى الصفحة الرئيسية أو حجز استشارة مع فريقنا في الرياض.',
			'404_home'         => 'العودة إلى الرئيسية',
			'404_cta'          => 'احجز استشارة',
		],
		'en' => [
			'skip'             => 'Skip to content',
			'home_aria'        => 'Pillar Partners home',
			'home_label'       => 'Home',
			'navigation'       => 'Main navigation',
			'mobile_nav'       => 'Mobile navigation',
			'open_nav'         => 'Open navigation',
			'header_cta'       => 'Book Consultation',
			'assessment'       => 'Market entry assessment',
			'contact'          => 'Contact us',
			'contact_link'     => 'Get in Touch',
			'contact_channels' => 'Contact Information',
			'contact_whatsapp' => 'WhatsApp',
			'contact_linkedin' => 'LinkedIn',
			'footer_services'  => 'Services',
			'footer_sectors'   => 'Sectors',
			'footer_company'   => 'Company',
			'rights'           => 'Pillar Partners. All rights reserved.',
			'design_credit'    => 'This website is designed by',
			'back_to_top'      => 'Back to top',
			'404_eyebrow'      => 'Error 404',
			'404_title'        => 'The page could not be found',
			'404_desc'         => 'The link may have changed or the page is no longer available. Return to the home page or book a consultation with our Riyadh advisory team.',
			'404_home'         => 'Back to Home',
			'404_cta'          => 'Book Consultation',
		],
	];

	return $strings[ $lang ] ?? $strings['ar'];
}

/**
 * Fallback menu for primary desktop/mobile navigation when no WP menu is assigned.
 */
function pp_render_primary_menu_fallback(): void {
	$lang = pp_get_lang();
	$ui   = pp_ui_strings( $lang );

	$items = ( 'ar' === $lang )
		? [
			[ $ui['home_label'], pp_get_page_url( 'home' ), is_front_page() ],
			[ 'عن الركيزة', pp_get_page_url( 'about' ), false ],
			[ 'خدماتنا', pp_get_page_url( 'services' ), false ],
			[ 'القطاعات', pp_get_page_url( 'sectors' ), false ],
			[ 'منهجنا', pp_get_page_url( 'approach' ), false ],
			[ 'الاستشارات', pp_get_page_url( 'advisory' ), is_page( [ 'advisory', 'advisory-en' ] ) ],
			[ 'انضم إلينا', pp_get_page_url( 'careers' ), is_page( [ 'careers', 'careers-en' ] ) ],
		]
		: [
			[ $ui['home_label'], pp_get_page_url( 'home' ), is_front_page() ],
			[ 'About Us', pp_get_page_url( 'about' ), false ],
			[ 'Services', pp_get_page_url( 'services' ), false ],
			[ 'Sectors', pp_get_page_url( 'sectors' ), false ],
			[ 'Approach', pp_get_page_url( 'approach' ), false ],
			[ 'Advisory', pp_get_page_url( 'advisory' ), is_page( [ 'advisory', 'advisory-en' ] ) ],
			[ 'Join us', pp_get_page_url( 'careers' ), is_page( [ 'careers', 'careers-en' ] ) ],
		];

	echo '<ul class="pp-nav-list">';
	foreach ( $items as [ $label, $url, $current ] ) {
		$attr = $current ? ' aria-current="page"' : '';
		echo '<li><a href="' . esc_url( $url ) . '"' . $attr . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Fallback menu for mobile navigation (omits Home to match static site drawer).
 */
function pp_render_mobile_menu_fallback(): void {
	$lang = pp_get_lang();

	$items = ( 'ar' === $lang )
		? [
			[ 'عن الركيزة', pp_get_page_url( 'about' ), false ],
			[ 'خدماتنا', pp_get_page_url( 'services' ), false ],
			[ 'القطاعات', pp_get_page_url( 'sectors' ), false ],
			[ 'منهجنا', pp_get_page_url( 'approach' ), false ],
			[ 'الاستشارات', pp_get_page_url( 'advisory' ), is_page( [ 'advisory', 'advisory-en' ] ) ],
			[ 'انضم إلينا', pp_get_page_url( 'careers' ), is_page( [ 'careers', 'careers-en' ] ) ],
		]
		: [
			[ 'About Us', pp_get_page_url( 'about' ), false ],
			[ 'Services', pp_get_page_url( 'services' ), false ],
			[ 'Sectors', pp_get_page_url( 'sectors' ), false ],
			[ 'Approach', pp_get_page_url( 'approach' ), false ],
			[ 'Advisory', pp_get_page_url( 'advisory' ), is_page( [ 'advisory', 'advisory-en' ] ) ],
			[ 'Join us', pp_get_page_url( 'careers' ), is_page( [ 'careers', 'careers-en' ] ) ],
		];

	echo '<ul class="pp-mobile-nav-list">';
	foreach ( $items as [ $label, $url, $current ] ) {
		$attr = $current ? ' aria-current="page"' : '';
		echo '<li><a href="' . esc_url( $url ) . '"' . $attr . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Fallback menu for Footer Services column.
 */
function pp_render_footer_services_fallback(): void {
	$lang = pp_get_lang();

	$items = ( 'ar' === $lang )
		? [
			[ 'تأسيس الشركات', pp_get_page_url( 'home', 'company-formation' ) ],
			[ 'شؤون الموظفين', pp_get_page_url( 'home', 'employee-affairs' ) ],
			[ 'استقطاب الكفاءات', pp_get_page_url( 'home', 'recruitment' ) ],
			[ 'إدارة الرواتب', pp_get_page_url( 'home', 'payroll' ) ],
			[ 'المنصات الحكومية', pp_get_page_url( 'home', 'government-platforms' ) ],
			[ 'أنظمة الموارد البشرية', pp_get_page_url( 'home', 'hr-systems' ) ],
			[ 'الخدمات التسويقية', pp_get_page_url( 'home', 'marketing-services' ) ],
		]
		: [
			[ 'Company Formation', pp_get_page_url( 'home', 'company-formation' ) ],
			[ 'Employee Affairs', pp_get_page_url( 'home', 'employee-affairs' ) ],
			[ 'Talent Acquisition', pp_get_page_url( 'home', 'recruitment' ) ],
			[ 'Payroll & Benefits', pp_get_page_url( 'home', 'payroll' ) ],
			[ 'Government Platforms', pp_get_page_url( 'home', 'government-platforms' ) ],
			[ 'HR Systems & Analytics', pp_get_page_url( 'home', 'hr-systems' ) ],
			[ 'Marketing Services', pp_get_page_url( 'home', 'marketing-services' ) ],
		];

	echo '<ul class="pp-footer-menu">';
	foreach ( $items as [ $label, $url ] ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Fallback menu for Footer Sectors column.
 */
function pp_render_footer_sectors_fallback(): void {
	$lang = pp_get_lang();

	$items = ( 'ar' === $lang )
		? [
			[ 'الخدمات المالية والتأمين', pp_get_page_url( 'home', 'financial-services' ) ],
			[ 'التطوير العقاري والمقاولات', pp_get_page_url( 'home', 'real-estate' ) ],
			[ 'الرعاية الصحية والأدوية', pp_get_page_url( 'home', 'healthcare' ) ],
			[ 'الخدمات اللوجستية والنقل', pp_get_page_url( 'home', 'logistics' ) ],
			[ 'الصناعة والطاقة', pp_get_page_url( 'home', 'manufacturing' ) ],
			[ 'التقنية والاتصالات', pp_get_page_url( 'home', 'technology' ) ],
		]
		: [
			[ 'Financial Services & Insurance', pp_get_page_url( 'home', 'financial-services' ) ],
			[ 'Real Estate & Construction', pp_get_page_url( 'home', 'real-estate' ) ],
			[ 'Healthcare & Pharmaceuticals', pp_get_page_url( 'home', 'healthcare' ) ],
			[ 'Logistics & Supply Chain', pp_get_page_url( 'home', 'logistics' ) ],
			[ 'Manufacturing & Industrial', pp_get_page_url( 'home', 'manufacturing' ) ],
			[ 'Technology & Telecommunications', pp_get_page_url( 'home', 'technology' ) ],
		];

	echo '<ul class="pp-footer-menu">';
	foreach ( $items as [ $label, $url ] ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Fallback menu for Footer Company column.
 */
function pp_render_footer_company_fallback(): void {
	$lang = pp_get_lang();
	$ui   = pp_ui_strings( $lang );

	$items = ( 'ar' === $lang )
		? [
			[ 'عن الركيزة', pp_get_page_url( 'about' ) ],
			[ 'منهجنا', pp_get_page_url( 'approach' ) ],
			[ 'الأسئلة الشائعة', pp_get_page_url( 'home', 'faq' ) ],
			[ 'انضم إلينا', pp_get_page_url( 'careers' ) ],
			[ 'متجرنا', pp_get_page_url( 'store' ) ],
			[ $ui['contact_link'], pp_get_page_url( 'contact' ) ],
		]
		: [
			[ 'About Us', pp_get_page_url( 'about' ) ],
			[ 'Approach', pp_get_page_url( 'approach' ) ],
			[ 'FAQ', pp_get_page_url( 'home', 'faq' ) ],
			[ 'Join us', pp_get_page_url( 'careers' ) ],
			[ 'Our store', pp_get_page_url( 'store' ) ],
			[ $ui['contact_link'], pp_get_page_url( 'contact' ) ],
		];

	echo '<ul class="pp-footer-menu">';
	foreach ( $items as [ $label, $url ] ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
