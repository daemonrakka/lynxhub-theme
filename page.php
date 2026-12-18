<?php
/**
 * Page template for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="lh-single">
	<div class="lh-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-card lh-single__card' ); ?>>
				<h1 class="lh-single__title"><?php echo esc_html( get_the_title() ); ?></h1>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="lh-single__featured">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="lh-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="lh-pagination">',
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>
	</div>
</section>

<?php
get_footer();
