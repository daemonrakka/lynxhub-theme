<?php
/**
 * The footer for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="lh-footer" role="contentinfo">
	<div class="lh-container">
		<div class="lh-footer__grid">
			<div class="lh-footer__col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<div class="lh-brand" style="color:var(--lh-text-primary); margin-bottom:0.8rem;">
						<span class="lh-brand__mark" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
								<polygon points="12 2 15.5 8.5 22 9.3 17 14 18.5 21 12 17.5 5.5 21 7 14 2 9.3 8.5 8.5 12 2"/>
							</svg>
						</span>
						<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					</div>
					<p style="margin:0; max-width:36ch; font-size:0.92rem;">
						<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="lh-footer__col">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h3 class="lh-footer__title"><?php esc_html_e( 'Navigation', 'lynxhub-theme' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => function () {
								echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'lynxhub-theme' ) . '</a></li></ul>';
							},
						)
					);
					?>
				<?php endif; ?>
			</div>

			<div class="lh-footer__col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h3 class="lh-footer__title"><?php esc_html_e( 'Recherche', 'lynxhub-theme' ); ?></h3>
					<?php get_search_form(); ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="lh-footer__bottom">
			<span>
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> — <?php esc_html_e( 'Tous droits réservés.', 'lynxhub-theme' ); ?>
			</span>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'lh-footer__legal-menu',
						'depth'          => 1,
					)
				);
			}
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
