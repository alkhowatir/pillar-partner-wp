<?php
/**
 * Singular post/page template part using #main landmark to match the skip link.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" <?php post_class( 'site-main' ); ?>>
		<?php if ( apply_filters( 'hello_elementor_page_title', true ) ) : ?>
			<div class="page-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			</div>
		<?php endif; ?>

		<div class="page-content">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
			<?php if ( has_tag() ) : ?>
				<div class="post-tags">
					<?php the_tags( '<span class="tag-links">' . esc_html__( 'Tagged ', 'hello-elementor-child' ), ', ', '</span>' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php comments_template(); ?>
	</main>
	<?php
endwhile;
