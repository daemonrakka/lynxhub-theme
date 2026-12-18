<?php
/**
 * Reusable post card template part.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
$first_cat  = ! empty( $categories ) ? $categories[0] : null;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-card lh-card--interactive lh-post-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="lh-post-card__media" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="lh-post-card__placeholder" aria-hidden="true">
				<?php echo esc_html( mb_strtoupper( mb_substr( get_bloginfo( 'name' ), 0, 2 ) ) ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $first_cat ) : ?>
			<span class="lh-post-card__cat"><?php echo esc_html( $first_cat->name ); ?></span>
		<?php endif; ?>
	</a>

	<div class="lh-post-card__body">
		<div class="lh-post-card__meta">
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

		<h3 class="lh-post-card__title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a>
		</h3>

		<div class="lh-post-card__excerpt">
			<?php echo wp_kses_post( wpautop( get_the_excerpt() ) ); ?>
		</div>

		<a href="<?php the_permalink(); ?>" class="lh-post-card__more">
			<?php esc_html_e( 'Lire l’article', 'lynxhub-theme' ); ?> <span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
