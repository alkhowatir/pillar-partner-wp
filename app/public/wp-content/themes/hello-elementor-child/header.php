<?php
/**
 * Site header template for Hello Elementor Child (Pillar Partners).
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lang             = pp_get_lang();
$ui               = pp_ui_strings( $lang );
$switch           = pp_get_lang_switch_data();
$theme_uri        = get_stylesheet_directory_uri();
$home_url         = pp_get_page_url( 'home' );
$consultation_url = pp_get_page_url( 'consultation' );
$assessment_url   = pp_get_page_url( 'home', 'assessment' );
$contact_url      = pp_get_page_url( 'contact' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php echo esc_html( $ui['skip'] ); ?></a>

<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	if ( ! function_exists( 'hello_elementor_display_header_footer' ) || hello_elementor_display_header_footer() ) :
		?>
		<header class="site-header">
			<div class="container header-inner">
				<a href="<?php echo esc_url( $home_url ); ?>" class="brand" aria-label="<?php echo esc_attr( $ui['home_aria'] ); ?>" dir="ltr">
					<img src="<?php echo esc_url( $theme_uri . '/assets/images/brand-mark.png' ); ?>" width="36" height="48" alt="">
					<span>PILLAR<br>PARTNERS</span>
				</a>

				<nav class="desktop-nav" aria-label="<?php echo esc_attr( $ui['navigation'] ); ?>">
					<?php
					wp_nav_menu(
						[
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'pp-nav-list',
							'fallback_cb'    => 'pp_render_primary_menu_fallback',
							'depth'          => 1,
						]
					);
					?>
				</nav>

				<div class="header-actions">
					<a class="language-switch" href="<?php echo esc_url( $switch['url'] ); ?>" lang="<?php echo esc_attr( $switch['lang'] ); ?>" hreflang="<?php echo esc_attr( $switch['hreflang'] ); ?>" aria-label="<?php echo esc_attr( $switch['aria_label'] ); ?>"><?php echo esc_html( $switch['label'] ); ?></a>
					<a class="button button-small header-contact" href="<?php echo esc_url( $consultation_url ); ?>"><?php echo esc_html( $ui['header_cta'] ); ?> <?php echo pp_icon( 'arrow-up-right' ); ?></a>
					<button class="icon-button menu-toggle" type="button" aria-label="<?php echo esc_attr( $ui['open_nav'] ); ?>" aria-expanded="false" aria-controls="mobile-navigation" hidden><?php echo pp_icon( 'menu' ); ?></button>
				</div>
			</div>

			<nav id="mobile-navigation" class="mobile-nav" aria-label="<?php echo esc_attr( $ui['mobile_nav'] ); ?>" hidden>
				<?php
				wp_nav_menu(
					[
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'pp-mobile-nav-list',
						'fallback_cb'    => 'pp_render_mobile_menu_fallback',
						'depth'          => 1,
					]
				);
				?>
				<a href="<?php echo esc_url( $assessment_url ); ?>"><?php echo esc_html( $ui['assessment'] ); ?></a>
				<a href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $ui['contact'] ); ?></a>
				<a class="mobile-nav-linkedin" href="https://www.linkedin.com/company/pillarpartners-sa/" target="_blank" rel="noopener noreferrer"><span><?php echo esc_html( $ui['contact_linkedin'] ); ?></span><?php echo pp_icon( 'linkedin' ); ?></a>
			</nav>

			<noscript>
				<nav class="fallback-nav" aria-label="<?php echo esc_attr( $ui['navigation'] ); ?>">
					<?php
					wp_nav_menu(
						[
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'pp-fallback-nav-list',
							'fallback_cb'    => 'pp_render_primary_menu_fallback',
							'depth'          => 1,
						]
					);
					?>
					<a href="<?php echo esc_url( $assessment_url ); ?>"><?php echo esc_html( $ui['assessment'] ); ?></a>
					<a href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $ui['contact'] ); ?></a>
					<a class="mobile-nav-linkedin" href="https://www.linkedin.com/company/pillarpartners-sa/" target="_blank" rel="noopener noreferrer"><span><?php echo esc_html( $ui['contact_linkedin'] ); ?></span><?php echo pp_icon( 'linkedin' ); ?></a>
				</nav>
			</noscript>
		</header>
		<?php
	endif;
endif;
