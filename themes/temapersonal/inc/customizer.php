<?php
/**
 * felipelealarancibia Theme Customizer
 *
 * @package felipelealarancibia
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function temapersonal_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	// Pie de página.
	$wp_customize->add_section( 'temapersonal_footer', array(
		'title'    => __( 'Pie de página', 'temapersonal' ),
		'priority' => 130,
	) );

	$wp_customize->add_setting( 'temapersonal_footer_prefix', array(
		'default'           => 'Sitio desarrollado por',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'temapersonal_footer_prefix', array(
		'label'       => __( 'Texto inicial', 'temapersonal' ),
		'description' => __( 'Ej.: Sitio desarrollado por', 'temapersonal' ),
		'section'     => 'temapersonal_footer',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'temapersonal_footer_link', array(
		'default'           => '# CONTESYS #',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'temapersonal_footer_link', array(
		'label'       => __( 'Texto del enlace', 'temapersonal' ),
		'description' => __( 'Ej.: # CONTESYS #', 'temapersonal' ),
		'section'     => 'temapersonal_footer',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'temapersonal_footer_url', array(
		'default'           => 'https://contesys.cl/',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'temapersonal_footer_url', array(
		'label'   => __( 'URL del enlace', 'temapersonal' ),
		'section' => 'temapersonal_footer',
		'type'    => 'url',
	) );

	$wp_customize->add_setting( 'temapersonal_footer_tagline', array(
		'default'           => 'Agencia e Innovación Tecno-Comunicacional',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'temapersonal_footer_tagline', array(
		'label'       => __( 'Segunda línea', 'temapersonal' ),
		'description' => __( 'Ej.: Agencia e Innovación Tecno-Comunicacional', 'temapersonal' ),
		'section'     => 'temapersonal_footer',
		'type'        => 'text',
	) );

	// Imagen og:image (compartir en redes).
	$wp_customize->add_setting( 'temapersonal_og_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'temapersonal_og_image', array(
		'label'       => __( 'Imagen para compartir (og:image)', 'temapersonal' ),
		'description' => __( 'Imagen usada al compartir el sitio. Si está vacía, se usa la imagen destacada o el logotipo.', 'temapersonal' ),
		'section'     => 'title_tagline',
	) ) );

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'temapersonal_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'temapersonal_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'temapersonal_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function temapersonal_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function temapersonal_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function temapersonal_customize_preview_js() {
	wp_enqueue_script( 'temapersonal-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'temapersonal_customize_preview_js' );
