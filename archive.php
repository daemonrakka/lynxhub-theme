<?php
/**
 * Archive template for Lynxhub Theme.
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
			<div class="lh-eyebrow"><?php esc_html_e( 'Archives', 'lynxhub-theme' ); ?></div>
			<h1 class="lh-hero__title" style="font-size:clamp(1.75rem, 4vw, 2.6rem); margin-bottom:0.5rem;">
				<?php echo wp_kses_post( get_the_archive_title() ); ?>
			</h1>
			<?php
			$archive_desc = get_the_archive_description();
			if ( ! empty( $archive_desc ) ) :
				?>
				<div class="lh-hero__desc" style="margin-bottom:0;">
					<?php echo wp_kses_post( $archive_desc ); ?>
				</div>
			<?php endif; ?>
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
				<p><?php esc_html_e( 'Aucun contenu trouvé dans cette archive.', 'lynxhub-theme' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lh-btn lh-btn--primary">
					<?php esc_html_e( 'Retour à l’accueil', 'lynxhub-theme' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
