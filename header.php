<?php
/**
 * The header for Lynxhub Theme.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_text = get_theme_mod( 'lynxhub_header_cta_text', 'Explorer' );
$cta_url  = get_theme_mod( 'lynxhub_header_cta_url', '#articles' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( get_theme_mod( 'lynxhub_default_mode', 'dark' ) ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Aller au contenu principal', 'lynxhub-theme' ); ?>
</a>

<header class="lh-header" id="siteHeader" role="banner">
	<div class="lh-container">
		<div class="lh-header__inner">
			<div class="lh-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lh-brand" rel="home">
						<span class="lh-brand__mark" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
								<polygon points="12 2 15.5 8.5 22 9.3 17 14 18.5 21 12 17.5 5.5 21 7 14 2 9.3 8.5 8.5 12 2"/>
							</svg>
						</span>
						<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>

			<nav class="lh-nav" aria-label="<?php esc_attr_e( 'Menu principal', 'lynxhub-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'lh-nav__list',
						'fallback_cb'    => function () {
							echo '<ul class="lh-nav__list">';
							echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'lynxhub-theme' ) . '</a></li>';
							wp_list_pages(
								array(
									'title_li' => '',
									'depth'    => 1,
									'number'   => 4,
								)
							);
							echo '</ul>';
						},
					)
				);
				?>
			</nav>

			<div class="lh-header__actions">
				<button
					type="button"
					class="lh-theme-toggle"
					id="lhThemeToggle"
					aria-label="<?php esc_attr_e( 'Basculer entre mode sombre et mode clair', 'lynxhub-theme' ); ?>"
					title="<?php esc_attr_e( 'Mode Clair / Sombre', 'lynxhub-theme' ); ?>"
				></button>

				<?php if ( ! empty( $cta_text ) && ! empty( $cta_url ) ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="lh-btn lh-btn--primary lh-header__cta">
						<?php echo esc_html( $cta_text ); ?>
					</a>
				<?php endif; ?>

				<button
					type="button"
					class="lh-burger"
					id="lhBurgerBtn"
					aria-label="<?php esc_attr_e( 'Ouvrir le menu mobile', 'lynxhub-theme' ); ?>"
					aria-controls="lhMobileMenu"
					aria-expanded="false"
				>
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
						<line x1="4" y1="7" x2="20" y2="7"/>
						<line x1="4" y1="12" x2="20" y2="12"/>
						<line x1="4" y1="17" x2="20" y2="17"/>
					</svg>
				</button>
			</div>
		</div>

		<div class="lh-card lh-mobile-menu" id="lhMobileMenu" aria-hidden="true">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'lh-mobile-menu__list',
					'fallback_cb'    => function () {
						echo '<ul class="lh-mobile-menu__list">';
						echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'lynxhub-theme' ) . '</a></li>';
						wp_list_pages(
							array(
								'title_li' => '',
								'depth'    => 1,
								'number'   => 4,
							)
						);
						echo '</ul>';
					},
				)
			);
			?>
			<?php if ( ! empty( $cta_text ) && ! empty( $cta_url ) ) : ?>
				<a href="<?php echo esc_url( $cta_url ); ?>" class="lh-btn lh-btn--primary" style="width:100%;">
					<?php echo esc_html( $cta_text ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<main id="main-content" class="lh-main" role="main">
