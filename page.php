<?php
/**
 * Page template for Lynxhub Theme (native full-width modular layout when Rakkor is active).
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();

	if ( lynxhub_is_rakkor_active( get_the_ID() ) ) :
		?>
		<section class="lh-rakkor-page-wrap">
			<div class="lh-container">
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	else :
		?>
		<section class="lh-single">
			<div class="lh-container">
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
				?>
			</div>
		</section>
		<?php
	endif;
endwhile;
?>

<?php
get_footer();
