<?php
/**
 * felipelealarancibia functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package felipelealarancibia
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function temapersonal_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on temapersonal, use a find and replace
		* to change 'temapersonal' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'temapersonal', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'temapersonal' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'temapersonal_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Soportes para contenido profesional (bloques, embeds y editor fiel al front).
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'temapersonal_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function temapersonal_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'temapersonal_content_width', 640 );
}
add_action( 'after_setup_theme', 'temapersonal_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function temapersonal_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'temapersonal' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'temapersonal' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Nube Etiquetas Home', 'temapersonal' ),
			'id'            => 'sidebar-etiquetas',
			'description'   => esc_html__( 'Agregar el plugin de Nube Etiquetas dinámico.', 'temapersonal' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Bienvenida Home', 'temapersonal' ),
			'id'            => 'sidebar-bienvenida',
			'description'   => esc_html__( 'Agregar mensaje de presentación y bienvenida.', 'temapersonal' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'temapersonal_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function temapersonal_scripts() {
	wp_enqueue_style( 'temapersonal-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'temapersonal-style', 'rtl', 'replace' );

	wp_enqueue_script( 'temapersonal-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), _S_VERSION, true );

	

	// Adding Bootstrap to the Theme - Start

	wp_enqueue_style( 'bootstrap-style', get_template_directory_uri() . '/assets/css/bootstrap.min.css' );
	wp_enqueue_script( 'bootstrap-js' , get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery') );

	// Adding Bootstrap to the Theme - Start
	
    wp_enqueue_script( 'efectos-js', get_template_directory_uri() . '/assets/js/efectos.js', array(), '1.0.0', true );

	


	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Entradas (single post): índice automático + copiar código + highlight.
	if ( is_singular( 'post' ) ) {
		// hljs se encola primero para que cargue antes que entradas.js.
		$contenido_post = (string) get_post_field( 'post_content', get_queried_object_id() );
		if ( false !== strpos( $contenido_post, '<pre' ) ) {
			wp_enqueue_script(
				'temapersonal-hljs',
				get_template_directory_uri() . '/assets/vendor/highlight/highlight.min.js',
				array(),
				'11.9.0',
				true
			);
		}

		wp_enqueue_script(
			'temapersonal-entradas',
			get_template_directory_uri() . '/assets/js/entradas.js',
			array(),
			'1.0.0',
			true
		);

		// Lector: contenido de la entrada en slides horizontales.
		$lector_js      = get_template_directory() . '/assets/js/lector.js';
		$lector_version = file_exists( $lector_js ) ? (string) filemtime( $lector_js ) : '1.0.0';
		wp_enqueue_script(
			'temapersonal-lector',
			get_template_directory_uri() . '/assets/js/lector.js',
			array(),
			$lector_version,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'temapersonal_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Shortcodes editoriales: notas, pasos, figuras y datos.
 */
require get_template_directory() . '/inc/shortcodes.php';

/**
 * Campos estructurados del CV (página Web-CV).
 */
require get_template_directory() . '/inc/cv-fields.php';

/**
 * Dashboard "Web-CV" (edición de contenidos por sección).
 */
if ( is_admin() ) {
	require get_template_directory() . '/inc/admin-cv.php';
}

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


/**
 * Register Custom Navigation Walker
 */
require_once('class-wp-bootstrap-navwalker.php');



function estilos_propios() {
    $css_path = get_template_directory() . '/assets/css/style.css';
    $css_version = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0';
    wp_enqueue_style('style', get_template_directory_uri() . '/assets/css/style.css', array(), $css_version, 'all');
}
add_action('wp_enqueue_scripts', 'estilos_propios');



/*
SHORTCODE para introducir texto en determinadas partes de una plantilla
*/
/*
 * SHORTCODE [slot]: en el render normal no muestra nada.
 * El contenido se consume en la plantilla vía get_page_slots().
 */
add_shortcode( 'slot', function( $atts, $content = null ) {
	return '';
} );

/**
 * Extrae el contenido de todos los [slot name="x"]...[/slot] del post actual.
 * Resultado cacheado por petición (una sola extracción por página).
 */
function get_page_slots( $post_id = null ) {
	static $cache = [];
	$post_id = $post_id ?: get_the_ID();

	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$raw = get_post_field( 'post_content', $post_id );

	// Elimina comentarios HTML antes de buscar slots (incluye los <!-- wp:... --> del
	// editor de bloques). Así un [slot] citado dentro de un comentario —real o a medias—
	// no se empareja con el [/slot] de otro y se pierde un hueco.
	$raw = preg_replace( '/<!--.*?-->/s', '', $raw );

	$slots = [];

	// Regex tolerante: acepta atributos en cualquier orden, comillas simples y guiones en el nombre.
	if ( preg_match_all( '/\[slot\b([^\]]*)\](.*?)\[\/slot\]/s', $raw, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $match ) {
			$atts = shortcode_parse_atts( trim( $match[1] ) );
			if ( empty( $atts['name'] ) ) {
				continue;
			}
			$content = trim( $match[2] );
			// Limpia párrafos vacíos que el editor suele generar (<p> </p>, <p>&nbsp;</p>).
			$content = preg_replace( '/<p>(\s|&nbsp;)*<\/p>/', '', $content );
			$slots[ $atts['name'] ] = do_shortcode( $content );
		}
	}

	$cache[ $post_id ] = $slots;
	return $slots;
}


// Ahora, un shortcode para salto de línea

add_shortcode('br', function() {
    return '<br>';
});   
