<?php
/**
 * Main fallback template for Lynxhub Theme.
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
		<div class="lh-section__head">
			<div>
				<h1 class="lh-section__title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						echo esc_html( single_post_title( '', false ) );
					} else {
						echo esc_html( get_bloginfo( 'name' ) );
					}
					?>
				</h1>
				<p class="lh-section__sub"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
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
				<p><?php esc_html_e( 'Aucun article trouvé.', 'lynxhub-theme' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
