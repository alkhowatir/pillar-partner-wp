<?php
/**
 * Site footer template for Hello Elementor Child (Pillar Partners).
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lang         = pp_get_lang();
$ui           = pp_ui_strings( $lang );
$switch       = pp_get_lang_switch_data();
$theme_uri    = get_stylesheet_directory_uri();
$home_url     = pp_get_page_url( 'home' );
$services_url = pp_get_page_url( 'services' );
$sectors_url  = pp_get_page_url( 'sectors' );

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
	if ( ! function_exists( 'hello_elementor_display_header_footer' ) || hello_elementor_display_header_footer() ) :
		?>
		<footer class="site-footer">
			<div class="container">
				<div class="footer-top">
					<a href="<?php echo esc_url( $home_url ); ?>" class="brand brand-footer" aria-label="<?php echo esc_attr( $ui['home_aria'] ); ?>" dir="ltr">
						<img src="<?php echo esc_url( $theme_uri . '/assets/images/brand-mark-white.png' ); ?>" width="36" height="48" alt="">
						<span>PILLAR<br>PARTNERS</span>
					</a>
				</div>

				<div class="footer-links">
					<nav aria-label="<?php echo esc_attr( $ui['footer_services'] ); ?>">
						<h3><a href="<?php echo esc_url( $services_url ); ?>"><?php echo esc_html( $ui['footer_services'] ); ?></a></h3>
						<?php
						wp_nav_menu(
							[
								'theme_location' => 'footer_services',
								'container'      => false,
								'menu_class'     => 'pp-footer-menu',
								'fallback_cb'    => 'pp_render_footer_services_fallback',
								'depth'          => 1,
							]
						);
						?>
					</nav>

					<nav aria-label="<?php echo esc_attr( $ui['footer_sectors'] ); ?>">
						<h3><a href="<?php echo esc_url( $sectors_url ); ?>"><?php echo esc_html( $ui['footer_sectors'] ); ?></a></h3>
						<?php
						wp_nav_menu(
							[
								'theme_location' => 'footer_sectors',
								'container'      => false,
								'menu_class'     => 'pp-footer-menu',
								'fallback_cb'    => 'pp_render_footer_sectors_fallback',
								'depth'          => 1,
							]
						);
						?>
					</nav>

					<nav aria-label="<?php echo esc_attr( $ui['footer_company'] ); ?>">
						<h3><?php echo esc_html( $ui['footer_company'] ); ?></h3>
						<?php
						wp_nav_menu(
							[
								'theme_location' => 'footer_company',
								'container'      => false,
								'menu_class'     => 'pp-footer-menu',
								'fallback_cb'    => 'pp_render_footer_company_fallback',
								'depth'          => 1,
							]
						);
						?>
					</nav>
				</div>

				<div class="footer-bottom">
					<div class="footer-legal">
						<small class="footer-copyright">&copy; <span id="copyright-year">2026</span> <?php echo esc_html( $ui['rights'] ); ?></small>
						<p class="site-credit"><?php echo esc_html( $ui['design_credit'] ); ?> <a href="https://Alkhowatir.store" lang="en" dir="ltr">Al Khowatir Al jazeera for Digital Services</a></p>
					</div>

					<div class="footer-bottom-actions">
						<div class="footer-contact-links" aria-label="<?php echo esc_attr( $ui['contact_channels'] ); ?>">
							<a class="footer-contact-link" href="tel:+966552896133" title="+966 55 289 6133"><?php echo pp_icon( 'phone' ); ?><span><bdi dir="ltr">+966 55 289 6133</bdi></span></a>
							<a class="footer-contact-link" href="https://wa.me/966552896133" target="_blank" rel="noopener noreferrer" title="+966 55 289 6133"><?php echo pp_icon( 'whatsapp' ); ?><span><?php echo esc_html( $ui['contact_whatsapp'] ); ?></span></a>
							<a class="footer-contact-link" href="https://www.linkedin.com/company/pillarpartners-sa/" target="_blank" rel="noopener noreferrer" title="LinkedIn"><?php echo pp_icon( 'linkedin' ); ?><span><?php echo esc_html( $ui['contact_linkedin'] ); ?></span></a>
							<a class="footer-contact-link" href="mailto:info@pillarpartners.sa" title="info@pillarpartners.sa"><?php echo pp_icon( 'email' ); ?><span><bdi>info@pillarpartners.sa</bdi></span></a>
						</div>
						<a class="language-switch" href="<?php echo esc_url( $switch['url'] ); ?>" lang="<?php echo esc_attr( $switch['lang'] ); ?>" hreflang="<?php echo esc_attr( $switch['hreflang'] ); ?>" aria-label="<?php echo esc_attr( $switch['aria_label'] ); ?>"><?php echo esc_html( $switch['label'] ); ?></a>
					</div>
				</div>
			</div>
		</footer>

		<a class="back-top" href="#top" aria-label="<?php echo esc_attr( $ui['back_to_top'] ); ?>" title="<?php echo esc_attr( $ui['back_to_top'] ); ?>"><?php echo pp_icon( 'arrow-up' ); ?></a>
		<?php
	endif;
endif;

wp_footer();
?>
</body>
</html>
