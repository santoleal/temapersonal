<?php
/**
 * Shortcodes editoriales del tema.
 *
 * [nota tipo="info|aviso|tip"]...[/nota]   → callout con ícono
 * [pasos]...[/pasos]                       → lista de pasos numerados (contenido con <li>)
 * [figura src="ID-o-URL" pie="..." fuente="..."] → figura con pie y línea de fuente
 * [datos ratio="16/9" url="..." titulo="..."]    → wrapper responsive para iframes
 *                                              (Datawrapper, Flourish, Tableau, vídeo)
 *
 * @package felipelealarancibia
 */

/**
 * [nota]: recuadro destacado info / aviso / tip.
 */
function temapersonal_shortcode_nota( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'tipo' => 'info',
		),
		$atts,
		'nota'
	);

	$tipo = in_array( $atts['tipo'], array( 'info', 'aviso', 'tip' ), true ) ? $atts['tipo'] : 'info';

	$iconos = array(
		'info'  => '<svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18"><circle cx="10" cy="10" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M10 8.6v5M10 5.8v.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'aviso' => '<svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18"><path d="M10 2.5 18.5 17.5H1.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M10 8v3.4M10 14.2v.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'tip'   => '<svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18"><circle cx="10" cy="10" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m6.2 10.4 2.6 2.6 5-5.4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	);

	return sprintf(
		'<div class="nota nota--%1$s"><span class="nota__icono">%2$s</span><div class="nota__cuerpo">%3$s</div></div>',
		esc_attr( $tipo ),
		$iconos[ $tipo ],
		do_shortcode( (string) $content )
	);
}
add_shortcode( 'nota', 'temapersonal_shortcode_nota' );

/**
 * [pasos]: lista numerada para tutoriales. El contenido debe venir con <li>.
 */
function temapersonal_shortcode_pasos( $atts, $content = null ) {
	$content = trim( (string) $content );
	// Si el contenido ya viene envuelto en <ol>, se conserva solo el interior.
	$content = preg_replace( '#^\s*<ol[^>]*>|</ol>\s*$#i', '', $content );

	return '<ol class="pasos">' . $content . '</ol>';
}
add_shortcode( 'pasos', 'temapersonal_shortcode_pasos' );

/**
 * [figura]: imagen con pie de foto y línea de fuente (para gráficos exportados).
 * src acepta un ID de adjunto (numérico) o una URL.
 */
function temapersonal_shortcode_figura( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'src'    => '',
			'pie'    => '',
			'fuente' => '',
		),
		$atts,
		'figura'
	);

	if ( '' === $atts['src'] ) {
		return '';
	}

	if ( is_numeric( $atts['src'] ) ) {
		$imagen = wp_get_attachment_image( (int) $atts['src'], 'large', false, array( 'loading' => 'lazy' ) );
	} else {
		$imagen = sprintf(
			'<img src="%s" alt="" loading="lazy">',
			esc_url( $atts['src'] )
		);
	}

	$pie = '';
	if ( '' !== $atts['pie'] ) {
		$pie = '<figcaption>' . wp_kses_post( $atts['pie'] );
		if ( '' !== $atts['fuente'] ) {
			$pie .= ' <span class="figura__fuente">Fuente: ' . wp_kses_post( $atts['fuente'] ) . '</span>';
		}
		$pie .= '</figcaption>';
	} elseif ( '' !== $atts['fuente'] ) {
		$pie = '<figcaption><span class="figura__fuente">Fuente: ' . wp_kses_post( $atts['fuente'] ) . '</span></figcaption>';
	}

	return '<figure class="figura-datos">' . $imagen . $pie . '</figure>';
}
add_shortcode( 'figura', 'temapersonal_shortcode_figura' );

/**
 * [datos]: contenedor responsive para incrustaciones de visualización de datos.
 * ratio: valor de aspect-ratio CSS ("16/9", "4/3", "1.4"...).
 */
function temapersonal_shortcode_datos( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'ratio'  => '16/9',
			'url'    => '',
			'titulo' => '',
		),
		$atts,
		'datos'
	);

	if ( '' === $atts['url'] ) {
		return '';
	}

	// Solo valores seguros para aspect-ratio CSS.
	$ratio = preg_match( '/^\d+(\.\d+)?(\/\d+(\.\d+)?)?$/', $atts['ratio'] ) ? $atts['ratio'] : '16/9';

	$titulo = '' !== $atts['titulo'] ? $atts['titulo'] : get_the_title();

	return sprintf(
		'<div class="datos" style="aspect-ratio:%s"><iframe src="%s" title="%s" loading="lazy" allowfullscreen></iframe></div>',
		esc_attr( $ratio ),
		esc_url( $atts['url'] ),
		esc_attr( $titulo )
	);
}
add_shortcode( 'datos', 'temapersonal_shortcode_datos' );
