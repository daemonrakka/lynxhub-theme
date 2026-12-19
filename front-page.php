<?php
/**
 * Front page template for Lynxhub Theme (Hero with background image + modular Rakkor sections).
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$show_hero        = (bool) get_theme_mod( 'lynxhub_hero_show', true );
$hero_eyebrow     = get_theme_mod( 'lynxhub_hero_eyebrow', 'Des idées pour voir plus loin' );
$hero_title       = get_theme_mod( 'lynxhub_hero_title', 'Explorez, créez et propulsez vos projets web' );
$hero_subtitle    = get_theme_mod( 'lynxhub_hero_subtitle', 'Bienvenue sur Lynxhub : un espace moderne dédié aux idées nouvelles, à l’automatisation et au design web.' );
$hero_btn_text    = get_theme_mod( 'lynxhub_hero_btn_text', 'Découvrir les articles' );
$hero_btn_url     = get_theme_mod( 'lynxhub_hero_btn_url', '#articles' );
$hero_bg_image    = get_theme_mod( 'lynxhub_hero_bg_image', '' );
$hero_bg_position = get_theme_mod( 'lynxhub_hero_bg_position', 'center center' );
$hero_bg_overlay  = lynxhub_sanitize_overlay( get_theme_mod( 'lynxhub_hero_bg_overlay', 55 ) );

$show_posts       = (bool) get_theme_mod( 'lynxhub_show_recent_posts', true );
$show_cta         = (bool) get_theme_mod( 'lynxhub_show_cta', true );
$cta_title        = get_theme_mod( 'lynxhub_cta_title', 'Envie d’échanger autour d’un projet ?' );
$cta_text         = get_theme_mod( 'lynxhub_cta_text', 'Découvrez nos ressources, suivez les dernières publications ou prenez contact pour collaborer.' );
$cta_btn_text     = get_theme_mod( 'lynxhub_cta_btn_text', 'Nous contacter' );
$cta_btn_url      = get_theme_mod( 'lynxhub_cta_btn_url', '#top' );

$home_order_raw   = lynxhub_sanitize_home_order( get_theme_mod( 'lynxhub_home_order', 'hero,rakkor,posts,cta' ) );
$home_order       = explode( ',', $home_order_raw );
$rakkor_source_id = absint( get_theme_mod( 'lynxhub_home_rakkor_page', 0 ) );

foreach ( $home_order as $block_key ) :
	if ( 'hero' === $block_key && $show_hero ) :
		$hero_classes = 'lh-card lh-hero__card';
		$hero_style   = '';
		if ( ! empty( $hero_bg_image ) ) {
			$hero_classes .= ' has-bg-image';
			$overlay_alpha = number_format( $hero_bg_overlay / 100, 2, '.', '' );
			$hero_style    = sprintf(
				'background-image:url(%s);--lh-hero-bg-pos:%s;--lh-hero-overlay:%s;',
				esc_url( $hero_bg_image ),
				esc_attr( $hero_bg_position ),
				esc_attr( $overlay_alpha )
			);
		}
		?>
		<section class="lh-hero">
			<div class="lh-container">
				<div class="<?php echo esc_attr( $hero_classes ); ?>"<?php echo '' !== $hero_style ? ' style="' . esc_attr( $hero_style ) . '"' : ''; ?>>
					<div class="lh-hero__inner">
						<?php if ( ! empty( $hero_eyebrow ) ) : ?>
							<div class="lh-eyebrow">
								<span aria-hidden="true">&#10022;</span>
								<?php echo esc_html( $hero_eyebrow ); ?>
							</div>
						<?php endif; ?>

						<h1 class="lh-hero__title"><?php echo esc_html( $hero_title ); ?></h1>

						<?php if ( ! empty( $hero_subtitle ) ) : ?>
							<p class="lh-hero__desc"><?php echo esc_html( $hero_subtitle ); ?></p>
						<?php endif; ?>

						<div class="lh-hero__actions">
							<?php if ( ! empty( $hero_btn_text ) && ! empty( $hero_btn_url ) ) : ?>
								<a href="<?php echo esc_url( $hero_btn_url ); ?>" class="lh-btn lh-btn--primary">
									<?php echo esc_html( $hero_btn_text ); ?> <span aria-hidden="true">&rarr;</span>
								</a>
							<?php endif; ?>
							<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="lh-btn lh-btn--glass">
								<?php esc_html_e( 'Tous les articles', 'lynxhub-theme' ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	elseif ( 'rakkor' === $block_key ) :
		// 1. Custom Rakkor source page selected in Customizer.
		if ( $rakkor_source_id && class_exists( 'Rakkor_Renderer' ) && Rakkor_Renderer::is_enabled( $rakkor_source_id ) ) :
			$rendered = method_exists( 'Rakkor_Renderer', 'render_post' ) ? Rakkor_Renderer::render_post( $rakkor_source_id ) : '';
			if ( '' !== $rendered ) :
				?>
				<section class="lh-section lh-rakkor-sections">
					<div class="lh-container">
						<?php echo $rendered; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside Rakkor_Renderer. ?>
					</div>
				</section>
				<?php
			endif;
		// 2. Static front page: native full-width Rakkor sections or Gutenberg card fallback.
		elseif ( 'page' === get_option( 'show_on_front' ) ) :
			while ( have_posts() ) :
				the_post();
				if ( lynxhub_is_rakkor_active( get_the_ID() ) ) :
					?>
					<section class="lh-section lh-rakkor-sections">
						<div class="lh-container">
							<?php the_content(); ?>
						</div>
					</section>
					<?php
				else :
					$raw_content = trim( (string) get_the_content() );
					if ( '' !== $raw_content ) :
						?>
						<section class="lh-section">
							<div class="lh-container">
								<div class="lh-card lh-single__card">
									<div class="lh-prose">
										<?php the_content(); ?>
									</div>
								</div>
							</div>
						</section>
						<?php
					endif;
				endif;
			endwhile;
			rewind_posts();
		endif;
	elseif ( 'posts' === $block_key && $show_posts ) :
		?>
		<section class="lh-section" id="articles">
			<div class="lh-container">
				<div class="lh-section__head">
					<div>
						<h2 class="lh-section__title"><?php esc_html_e( 'Dernières publications', 'lynxhub-theme' ); ?></h2>
						<p class="lh-section__sub"><?php esc_html_e( 'Explorez les articles récents publiés sur le site.', 'lynxhub-theme' ); ?></p>
					</div>
				</div>

				<?php
				$recent_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 6,
						'ignore_sticky_posts' => false,
					)
				);
				?>

				<?php if ( $recent_query->have_posts() ) : ?>
					<div class="lh-grid">
						<?php
						while ( $recent_query->have_posts() ) :
							$recent_query->the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<div class="lh-card lh-single__card" style="text-align:center;">
						<p><?php esc_html_e( 'Aucun article publié pour le moment. Créez votre premier article depuis le tableau de bord WordPress !', 'lynxhub-theme' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	elseif ( 'cta' === $block_key && $show_cta && ! empty( $cta_title ) ) :
		?>
		<section class="lh-cta">
			<div class="lh-container">
				<div class="lh-card lh-cta__card">
					<div class="lh-cta__copy">
						<h2 class="lh-cta__title"><?php echo esc_html( $cta_title ); ?></h2>
						<?php if ( ! empty( $cta_text ) ) : ?>
							<p class="lh-cta__text"><?php echo esc_html( $cta_text ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $cta_btn_text ) && ! empty( $cta_btn_url ) ) : ?>
						<div>
							<a href="<?php echo esc_url( $cta_btn_url ); ?>" class="lh-btn lh-btn--primary">
								<?php echo esc_html( $cta_btn_text ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endforeach;

get_footer();
