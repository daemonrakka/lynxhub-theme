<?php
/**
 * 404 Not Found template for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="lh-hero">
	<div class="lh-container">
		<div class="lh-card lh-hero__card">
			<div class="lh-eyebrow">Erreur 404</div>
			<h1 class="lh-hero__title">
				<?php esc_html_e( 'Cette page est introuvable', 'lynxhub-theme' ); ?>
			</h1>
			<p class="lh-hero__desc">
				<?php esc_html_e( 'Le lien suivi a peut-être été déplacé ou supprimé. Vous pouvez revenir à l’accueil ou lancer une recherche.', 'lynxhub-theme' ); ?>
			</p>
			<div class="lh-hero__actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lh-btn lh-btn--primary">
					&larr; <?php esc_html_e( 'Retour à l’accueil', 'lynxhub-theme' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
