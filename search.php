<?php
/**
 * Search results template for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="lh-section">
	<div class="lh-container">
		<div class="lh-card lh-hero__card" style="margin-bottom:2rem; padding:clamp(1.5rem, 4vw, 2.5rem);">
			<div class="lh-eyebrow"><?php esc_html_e( 'Recherche', 'lynxhub-theme' ); ?></div>
			<h1 class="lh-hero__title" style="font-size:clamp(1.6rem, 3.8vw, 2.4rem);">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Résultats pour : « %s »', 'lynxhub-theme' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<div style="display:flex; justify-content:center; margin-top:1.25rem;">
				<?php get_search_form(); ?>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="lh-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>

			<div class="lh-pagination">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'prev_text' => '&larr;',
							'next_text' => '&rarr;',
						)
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="lh-card lh-single__card" style="text-align:center;">
				<p><?php esc_html_e( 'Aucun résultat ne correspond à votre recherche. Essayez avec d’autres mots-clés.', 'lynxhub-theme' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
