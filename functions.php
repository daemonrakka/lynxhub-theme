<?php
/**
 * Lynxhub Theme functions and definitions.
 *
 * @package Lynxhub_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LYNXHUB_THEME_VERSION', '1.3.1' );

/**
 * Set up theme defaults and register support for various WordPress features.
 */
function lynxhub_theme_setup() {
	load_theme_textdomain( 'lynxhub-theme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Menu principal (Header)', 'lynxhub-theme' ),
			'footer'  => esc_html__( 'Menu secondaire (Pied de page)', 'lynxhub-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'lynxhub_theme_setup' );

/**
 * Enqueue scripts and styles properly.
 */
function lynxhub_enqueue_assets() {
	wp_enqueue_style(
		'lynxhub-style',
		get_stylesheet_uri(),
		array(),
		LYNXHUB_THEME_VERSION
	);

	wp_enqueue_script(
		'lynxhub-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		LYNXHUB_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$default_mode = get_theme_mod( 'lynxhub_default_mode', 'dark' );
	if ( ! in_array( $default_mode, array( 'dark', 'light' ), true ) ) {
		$default_mode = 'dark';
	}

	wp_localize_script(
		'lynxhub-main',
		'lynxhubConfig',
		array(
			'defaultMode' => $default_mode,
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'lynxhub_enqueue_assets' );

/**
 * Prevent flash of wrong theme mode before CSS paints.
 */
function lynxhub_inline_theme_mode_init() {
	$default_mode = get_theme_mod( 'lynxhub_default_mode', 'dark' );
	if ( ! in_array( $default_mode, array( 'dark', 'light' ), true ) ) {
		$default_mode = 'dark';
	}
	?>
	<script>
	(function() {
		try {
			var mode = localStorage.getItem('lynxhub-theme-mode') || <?php echo wp_json_encode( $default_mode ); ?>;
			document.documentElement.setAttribute('data-theme', mode === 'light' ? 'light' : 'dark');
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'lynxhub_inline_theme_mode_init', 1 );

/**
 * Register widget areas in the footer.
 */
function lynxhub_widgets_init() {
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: %d: footer column number */
					esc_html__( 'Pied de page — Colonne %d', 'lynxhub-theme' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'description'   => esc_html__( 'Ajoutez des widgets dans cette colonne du pied de page.', 'lynxhub-theme' ),
				'before_widget' => '<div id="%1$s" class="lh-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="lh-footer__title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'lynxhub_widgets_init' );

/**
 * Register WordPress Customizer options for Lynxhub.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function lynxhub_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'lynxhub_options',
		array(
			'title'       => esc_html__( 'Options Lynxhub', 'lynxhub-theme' ),
			'description' => esc_html__( 'Personnalisez l’apparence, le bouton CTA et la page d’accueil.', 'lynxhub-theme' ),
			'priority'    => 30,
		)
	);

	// Section: Appearance & Header CTA.
	$wp_customize->add_section(
		'lynxhub_header_section',
		array(
			'title' => esc_html__( 'En-tête & Mode par défaut', 'lynxhub-theme' ),
			'panel' => 'lynxhub_options',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_default_mode',
		array(
			'default'           => 'dark',
			'sanitize_callback' => 'lynxhub_sanitize_mode',
		)
	);
	$wp_customize->add_control(
		'lynxhub_default_mode',
		array(
			'label'   => esc_html__( 'Mode glassmorphism par défaut', 'lynxhub-theme' ),
			'section' => 'lynxhub_header_section',
			'type'    => 'select',
			'choices' => array(
				'dark'  => esc_html__( 'Sombre (recommandé)', 'lynxhub-theme' ),
				'light' => esc_html__( 'Clair', 'lynxhub-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'lynxhub_header_cta_text',
		array(
			'default'           => 'Explorer',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'lynxhub_header_cta_text',
		array(
			'label'   => esc_html__( 'Texte du bouton CTA (Header)', 'lynxhub-theme' ),
			'section' => 'lynxhub_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_header_cta_url',
		array(
			'default'           => '#articles',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'lynxhub_header_cta_url',
		array(
			'label'   => esc_html__( 'URL du bouton CTA (Header)', 'lynxhub-theme' ),
			'section' => 'lynxhub_header_section',
			'type'    => 'url',
		)
	);

	// Section: Front Page Hero.
	$wp_customize->add_section(
		'lynxhub_hero_section',
		array(
			'title' => esc_html__( 'Page d’accueil — Section Hero', 'lynxhub-theme' ),
			'panel' => 'lynxhub_options',
		)
	);

	$hero_fields = array(
		'lynxhub_hero_eyebrow'  => array(
			'label'   => __( 'Sur-titre (badge)', 'lynxhub-theme' ),
			'default' => 'Des idées pour voir plus loin',
			'type'    => 'text',
		),
		'lynxhub_hero_title'    => array(
			'label'   => __( 'Titre principal', 'lynxhub-theme' ),
			'default' => 'Explorez, créez et propulsez vos projets web',
			'type'    => 'text',
		),
		'lynxhub_hero_subtitle' => array(
			'label'   => __( 'Sous-titre', 'lynxhub-theme' ),
			'default' => 'Bienvenue sur Lynxhub : un espace moderne dédié aux idées nouvelles, à l’automatisation et au design web.',
			'type'    => 'textarea',
		),
		'lynxhub_hero_btn_text' => array(
			'label'   => __( 'Texte du bouton principal', 'lynxhub-theme' ),
			'default' => 'Découvrir les articles',
			'type'    => 'text',
		),
		'lynxhub_hero_btn_url'  => array(
			'label'   => __( 'URL du bouton principal', 'lynxhub-theme' ),
			'default' => '#articles',
			'type'    => 'url',
		),
	);

	foreach ( $hero_fields as $key => $field ) {
		$sanitize = ( 'url' === $field['type'] ) ? 'esc_url_raw' : ( ( 'textarea' === $field['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => esc_html( $field['label'] ),
				'section' => 'lynxhub_hero_section',
				'type'    => $field['type'],
			)
		);
	}

	// Hero visibility & background image controls.
	$wp_customize->add_setting(
		'lynxhub_hero_show',
		array(
			'default'           => true,
			'sanitize_callback' => 'lynxhub_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'lynxhub_hero_show',
		array(
			'label'   => esc_html__( 'Afficher la section Hero', 'lynxhub-theme' ),
			'section' => 'lynxhub_hero_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_hero_bg_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'lynxhub_hero_bg_image',
			array(
				'label'       => esc_html__( 'Image de fond du Hero', 'lynxhub-theme' ),
				'description' => esc_html__( 'Sélectionnez une image depuis la médiathèque. Laissez vide pour conserver le fond glassmorphism/dégradé par défaut.', 'lynxhub-theme' ),
				'section'     => 'lynxhub_hero_section',
			)
		)
	);

	$wp_customize->add_setting(
		'lynxhub_hero_bg_position',
		array(
			'default'           => 'center center',
			'sanitize_callback' => 'lynxhub_sanitize_bg_position',
		)
	);
	$wp_customize->add_control(
		'lynxhub_hero_bg_position',
		array(
			'label'   => esc_html__( 'Position de l’image de fond', 'lynxhub-theme' ),
			'section' => 'lynxhub_hero_section',
			'type'    => 'select',
			'choices' => array(
				'center center' => esc_html__( 'Centrée (recommandé)', 'lynxhub-theme' ),
				'top center'    => esc_html__( 'Haut centré', 'lynxhub-theme' ),
				'bottom center' => esc_html__( 'Bas centré', 'lynxhub-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'lynxhub_hero_bg_overlay',
		array(
			'default'           => 55,
			'sanitize_callback' => 'lynxhub_sanitize_overlay',
		)
	);
	$wp_customize->add_control(
		'lynxhub_hero_bg_overlay',
		array(
			'label'       => esc_html__( 'Opacité du voile sombre sur l’image (%)', 'lynxhub-theme' ),
			'description' => esc_html__( 'Garantit la lisibilité du texte au-dessus de l’image (0 à 90 %).', 'lynxhub-theme' ),
			'section'     => 'lynxhub_hero_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 90,
				'step' => 5,
			),
		)
	);

	// Section: Modular Home Sections & Rakkor integration.
	$wp_customize->add_section(
		'lynxhub_home_sections',
		array(
			'title'       => esc_html__( 'Page d’accueil — Sections & Rakkor', 'lynxhub-theme' ),
			'description' => esc_html__( 'Réorganisez l’ordre des blocs de la page d’accueil et pilotez l’intégration des sections modulables Rakkor.', 'lynxhub-theme' ),
			'panel'       => 'lynxhub_options',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_home_order',
		array(
			'default'           => 'hero,rakkor,posts,cta',
			'sanitize_callback' => 'lynxhub_sanitize_home_order',
		)
	);
	$wp_customize->add_control(
		'lynxhub_home_order',
		array(
			'label'   => esc_html__( 'Ordre des sections sur l’accueil', 'lynxhub-theme' ),
			'section' => 'lynxhub_home_sections',
			'type'    => 'select',
			'choices' => array(
				'hero,rakkor,posts,cta' => esc_html__( 'Hero → Sections Rakkor → Articles → CTA', 'lynxhub-theme' ),
				'hero,posts,rakkor,cta' => esc_html__( 'Hero → Articles → Sections Rakkor → CTA', 'lynxhub-theme' ),
				'hero,rakkor'           => esc_html__( 'Hero → Sections Rakkor uniquement', 'lynxhub-theme' ),
				'rakkor,posts,cta'      => esc_html__( 'Sections Rakkor → Articles → CTA', 'lynxhub-theme' ),
				'rakkor'                => esc_html__( '100 % Sections Rakkor', 'lynxhub-theme' ),
			),
		)
	);

	$wp_customize->add_setting(
		'lynxhub_show_recent_posts',
		array(
			'default'           => true,
			'sanitize_callback' => 'lynxhub_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'lynxhub_show_recent_posts',
		array(
			'label'   => esc_html__( 'Afficher la grille « Dernières publications »', 'lynxhub-theme' ),
			'section' => 'lynxhub_home_sections',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_show_cta',
		array(
			'default'           => true,
			'sanitize_callback' => 'lynxhub_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'lynxhub_show_cta',
		array(
			'label'   => esc_html__( 'Afficher le bloc CTA final', 'lynxhub-theme' ),
			'section' => 'lynxhub_home_sections',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'lynxhub_home_rakkor_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'lynxhub_home_rakkor_page',
		array(
			'label'       => esc_html__( 'Page source Rakkor (optionnel)', 'lynxhub-theme' ),
			'description' => esc_html__( 'Laissez vide pour utiliser automatiquement votre page d’accueil statique.', 'lynxhub-theme' ),
			'section'     => 'lynxhub_home_sections',
			'type'        => 'dropdown-pages',
		)
	);

	// Section: Bottom CTA.
	$wp_customize->add_section(
		'lynxhub_cta_section',
		array(
			'title' => esc_html__( 'Page d’accueil — Bloc CTA final', 'lynxhub-theme' ),
			'panel' => 'lynxhub_options',
		)
	);

	$cta_fields = array(
		'lynxhub_cta_title'    => array(
			'label'   => __( 'Titre du bloc CTA', 'lynxhub-theme' ),
			'default' => 'Envie d’échanger autour d’un projet ?',
			'type'    => 'text',
		),
		'lynxhub_cta_text'     => array(
			'label'   => __( 'Description du bloc CTA', 'lynxhub-theme' ),
			'default' => 'Découvrez nos ressources, suivez les dernières publications ou prenez contact pour collaborer.',
			'type'    => 'textarea',
		),
		'lynxhub_cta_btn_text' => array(
			'label'   => __( 'Texte du bouton CTA', 'lynxhub-theme' ),
			'default' => 'Nous contacter',
			'type'    => 'text',
		),
		'lynxhub_cta_btn_url'  => array(
			'label'   => __( 'URL du bouton CTA', 'lynxhub-theme' ),
			'default' => '#top',
			'type'    => 'url',
		),
	);

	foreach ( $cta_fields as $key => $field ) {
		$sanitize = ( 'url' === $field['type'] ) ? 'esc_url_raw' : ( ( 'textarea' === $field['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => esc_html( $field['label'] ),
				'section' => 'lynxhub_cta_section',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'lynxhub_customize_register' );

/**
 * Sanitize theme mode choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function lynxhub_sanitize_mode( $value ) {
	return in_array( $value, array( 'dark', 'light' ), true ) ? $value : 'dark';
}

/**
 * Sanitize checkbox value.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function lynxhub_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize Hero background position.
 *
 * @param string $value Raw value.
 * @return string
 */
function lynxhub_sanitize_bg_position( $value ) {
	$allowed = array( 'center center', 'top center', 'bottom center' );
	return in_array( $value, $allowed, true ) ? $value : 'center center';
}

/**
 * Sanitize Hero overlay opacity (0-90).
 *
 * @param mixed $value Raw value.
 * @return int
 */
function lynxhub_sanitize_overlay( $value ) {
	return max( 0, min( 90, absint( $value ) ) );
}

/**
 * Sanitize home sections order preset.
 *
 * @param string $value Raw value.
 * @return string
 */
function lynxhub_sanitize_home_order( $value ) {
	$allowed = array(
		'hero,rakkor,posts,cta',
		'hero,posts,rakkor,cta',
		'hero,rakkor',
		'rakkor,posts,cta',
		'rakkor',
	);
	return in_array( $value, $allowed, true ) ? $value : 'hero,rakkor,posts,cta';
}

/**
 * Check whether Rakkor Page Builder is active for a given post ID.
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function lynxhub_is_rakkor_active( $post_id = null ) {
	$id = $post_id ? absint( $post_id ) : get_the_ID();
	if ( ! $id || ! class_exists( 'Rakkor_Renderer' ) ) {
		return false;
	}
	return Rakkor_Renderer::is_enabled( $id );
}

/**
 * Estimate reading time in minutes for a post.
 *
 * @param int|null $post_id Optional post ID.
 * @return int
 */
function lynxhub_reading_time( $post_id = null ) {
	$content    = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$word_count = str_word_count( wp_strip_all_tags( (string) $content ) );
	return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Shorten excerpt length cleanly for cards.
 *
 * @param int $length Default excerpt length.
 * @return int
 */
function lynxhub_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 22;
}
add_filter( 'excerpt_length', 'lynxhub_excerpt_length', 999 );

// Autorise les balises HTML (liens, gras, etc.) dans la description des catégories/taxonomies.
remove_filter( 'pre_term_description', 'wp_filter_kses' );
remove_filter( 'term_description', 'wp_kses_data' );
