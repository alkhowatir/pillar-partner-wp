<?php
/**
 * 404 Not Found template for Hello Elementor Child (Pillar Partners).
 *
 * @package HelloElementorChild
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lang             = pp_get_lang();
$ui               = pp_ui_strings( $lang );
$home_url         = pp_get_page_url( 'home' );
$consultation_url = pp_get_page_url( 'consultation' );
?>
<main id="main" class="site-main">
	<section class="section">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php echo esc_html( $ui['404_eyebrow'] ); ?></p>
				<h1><?php echo esc_html( $ui['404_title'] ); ?></h1>
				<p><?php echo esc_html( $ui['404_desc'] ); ?></p>
				<div class="advisory-actions">
					<a class="button" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( $ui['404_home'] ); ?> <?php echo pp_icon( 'arrow-up-right' ); ?></a>
					<a class="text-link" href="<?php echo esc_url( $consultation_url ); ?>"><?php echo esc_html( $ui['404_cta'] ); ?> <?php echo pp_icon( 'arrow-up-right' ); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
