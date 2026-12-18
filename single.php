<?php
/**
 * Single post template for Lynxhub Theme.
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
			$categories = get_the_category();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-card lh-single__card' ); ?>>
				<?php if ( ! empty( $categories ) ) : ?>
					<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" class="lh-eyebrow">
						<?php echo esc_html( $categories[0]->name ); ?>
					</a>
				<?php endif; ?>

				<h1 class="lh-single__title"><?php echo esc_html( get_the_title() ); ?></h1>

				<div class="lh-single__meta">
					<span>
						<?php
						printf(
							/* translators: %s: author name */
							esc_html__( 'Par %s', 'lynxhub-theme' ),
							'<strong>' . esc_html( get_the_author() ) . '</strong>'
						);
						?>
					</span>
					<span aria-hidden="true">&bull;</span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %d: reading time in minutes */
							esc_html__( '%d min de lecture', 'lynxhub-theme' ),
							(int) lynxhub_reading_time()
						);
						?>
					</span>
				</div>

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

				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					?>
					<div class="lh-tags">
						<?php foreach ( $tags as $tag_item ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $tag_item->term_id ) ); ?>">
								#<?php echo esc_html( $tag_item->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php
				$prev_post = get_previous_post();
				$next_post = get_next_post();
				if ( $prev_post || $next_post ) :
					?>
					<nav class="lh-post-nav" aria-label="<?php esc_attr_e( 'Navigation des articles', 'lynxhub-theme' ); ?>">
						<div>
							<?php if ( $prev_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
									<span class="lh-post-nav__label">&larr; <?php esc_html_e( 'Article précédent', 'lynxhub-theme' ); ?></span>
									<strong><?php echo esc_html( get_the_title( $prev_post ) ); ?></strong>
								</a>
							<?php endif; ?>
						</div>
						<div>
							<?php if ( $next_post ) : ?>
								<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
									<span class="lh-post-nav__label"><?php esc_html_e( 'Article suivant', 'lynxhub-theme' ); ?> &rarr;</span>
									<strong><?php echo esc_html( get_the_title( $next_post ) ); ?></strong>
								</a>
							<?php endif; ?>
						</div>
					</nav>
				<?php endif; ?>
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
