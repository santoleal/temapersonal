<?php
/**
 * Capa de datos del CV: campos estructurados de la página Web-CV.
 *
 * El contenido vive en el post meta `_cv_fields` de la página con template
 * page-cv.php. Si la meta aún no existe (primer uso), se importa parseando
 * los [slot] del contenido actual de la página, de modo que la migración es
 * transparente: el front siempre tiene algo que mostrar y el dashboard
 * congela los valores en meta al primer guardado.
 *
 * @package felipelealarancibia
 */

/**
 * ID de la página que usa el template Página CV (page-cv.php).
 *
 * @return int
 */
function temapersonal_cv_page_id() {
	static $id = null;

	if ( null !== $id ) {
		return $id;
	}

	$pages = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'meta_key'               => '_wp_page_template',
			'meta_value'             => 'page-cv.php',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	$id = $pages ? (int) $pages[0] : 0;

	return $id;
}

/**
 * Claves de los campos de texto plano (títulos de sección).
 *
 * @return string[]
 */
function temapersonal_cv_title_keys() {
	return array(
		'cvcertificacionestitulo',
		'cvlaboraltitulo',
		'cvacademicatitulo',
		'cursostitulo',
		'otrosantecedentestitulo',
	);
}

/**
 * Claves de los campos de tarjeta (fecha + título + contenido).
 *
 * @return string[]
 */
function temapersonal_cv_card_keys() {
	return array(
		'cvcertificacionesbox1',
		'cvcertificacionesbox2',
		'cvcertificacionesbox3',
		'cvcertificacionesbox4',
		'cvcertificacionesbox5',
		'cvcertificacionesbox6',
		'cvlaboralbox1',
		'cvlaboralbox2',
		'cvlaboralbox3',
		'cvlaboralbox4',
		'cvlaboralbox5',
		'cvlaboralbox6',
		'cvlaboralbox7',
		'cvlaboralbox8',
		'cvacademicabox1',
		'cvacademicabox2',
		'cvacademicabox3',
		'cursosrealizados',
		'otrosantecedentesinvestigaciones',
		'otrosantecedentesponencias',
	);
}

/**
 * ¿Está vacía una tarjeta? (fecha, título, embed y contenido sin nada).
 *
 * Las ranuras sin usar (p. ej. badges por agregar) no se pintan en el front.
 * Un contenido con solo <img>/<iframe>/... cuenta como lleno: es el badge.
 *
 * @param string $key Clave del campo.
 * @return bool
 */
function temapersonal_cv_card_is_empty( $key ) {
	$fields = temapersonal_cv_fields();
	$card   = isset( $fields[ $key ] ) && is_array( $fields[ $key ] ) ? $fields[ $key ] : array();

	$fecha     = trim( (string) ( $card['fecha'] ?? '' ) );
	$titulo    = trim( (string) ( $card['titulo'] ?? '' ) );
	$embed     = trim( (string) ( $card['embed'] ?? '' ) );
	$contenido = trim( (string) ( $card['contenido'] ?? '' ) );

	if ( '' !== $fecha || '' !== $titulo || '' !== $embed ) {
		return false;
	}

	if ( '' === $contenido ) {
		return true;
	}

	$sin_texto = '' === trim( wp_strip_all_tags( $contenido ) );
	$tiene_media = (bool) preg_match( '/<(img|iframe|video|audio|embed|object)\b/i', $contenido );

	return $sin_texto && ! $tiene_media;
}

/**
 * Convierte el HTML de una tarjeta (slot) en campos estructurados.
 *
 * Estructura esperada (idéntica en las 14 tarjetas actuales):
 *   <div class="card-header [clases]">FECHA</div>
 *   <div class="card-body">
 *     <h5 class="card-title [clases]">TÍTULO</h5>
 *     ...contenido...
 *   </div>
 *
 * `hh` conserva si la cabecera existía aunque esté vacía (p. ej.
 * cvlaboralbox8), para reconstruir el markup exacto.
 *
 * @param string $html HTML interno de la tarjeta.
 * @return array{fecha:string,titulo:string,contenido:string,embed:string,hf:string,tf:string,hh:bool}
 */
function temapersonal_cv_parse_card( $html ) {
	$fecha     = '';
	$titulo    = '';
	$hf        = '';
	$tf        = '';
	$hh        = false;
	$contenido = trim( (string) $html );

	// Cabecera: texto plano, sin anidamientos.
	if ( preg_match( '/<div class="card-header([^"]*)"[^>]*>(.*?)<\/div>/is', $contenido, $m, PREG_OFFSET_CAPTURE ) ) {
		$hh        = true;
		$hf        = trim( $m[1][0] );
		$fecha     = trim( wp_strip_all_tags( $m[2][0] ) );
		$contenido = substr( $contenido, $m[0][1] + strlen( $m[0][0] ) );
	}

	// Cuerpo: desde card-body hasta el cierre final del slot.
	if ( preg_match( '/<div class="card-body">(.*)<\/div>\s*$/is', $contenido, $m ) ) {
		$contenido = trim( $m[1] );
	}

	// Título: primer h5.card-title del cuerpo.
	if ( preg_match( '/<h5 class="card-title([^"]*)"[^>]*>(.*?)<\/h5>/is', $contenido, $m, PREG_OFFSET_CAPTURE ) ) {
		$tf        = trim( $m[1][0] );
		$titulo    = trim( wp_strip_all_tags( $m[2][0] ) );
		$contenido = trim( substr( $contenido, $m[0][1] + strlen( $m[0][0] ) ) );
	}

	return array(
		'fecha'     => $fecha,
		'titulo'    => $titulo,
		'contenido' => $contenido,
		'embed'     => '',
		'hf'        => $hf,
		'tf'        => $tf,
		'hh'        => $hh,
	);
}

/**
 * Importa los [slot] de la página CV a campos estructurados.
 *
 * @return array
 */
function temapersonal_cv_import() {
	$slots = function_exists( 'get_page_slots' ) ? get_page_slots( temapersonal_cv_page_id() ) : array();
	$data  = array();

	foreach ( temapersonal_cv_title_keys() as $key ) {
		$data[ $key ] = isset( $slots[ $key ] ) ? trim( wp_strip_all_tags( $slots[ $key ] ) ) : '';
	}

	$data['cvlaboraldestacado'] = isset( $slots['cvlaboraldestacado'] ) ? trim( $slots['cvlaboraldestacado'] ) : '';

	foreach ( temapersonal_cv_card_keys() as $key ) {
		$data[ $key ] = temapersonal_cv_parse_card( isset( $slots[ $key ] ) ? $slots[ $key ] : '' );
	}

	return $data;
}

/**
 * Campos estructurados del CV (meta `_cv_fields`; si no existe, importa
 * desde los [slot] sin escribir — el front nunca escribe en la BD).
 *
 * @return array
 */
function temapersonal_cv_fields() {
	static $cache = null;

	if ( null !== $cache ) {
		return $cache;
	}

	$id   = temapersonal_cv_page_id();
	$meta = $id ? get_post_meta( $id, '_cv_fields', true ) : '';

	$cache = ( is_array( $meta ) && $meta ) ? $meta : temapersonal_cv_import();

	return $cache;
}

/**
 * Guarda los campos estructurados en la meta de la página CV.
 *
 * @param array $data Campos a guardar.
 * @return bool|int Meta ID o false.
 */
function temapersonal_cv_save( array $data ) {
	$id = temapersonal_cv_page_id();

	if ( ! $id ) {
		return false;
	}

	return update_post_meta( $id, '_cv_fields', $data );
}

/**
 * Renderiza una tarjeta (fecha + título + contenido) con el markup actual.
 *
 * @param string $key Clave del campo (p. ej. cvlaboralbox1).
 * @return string HTML.
 */
function temapersonal_cv_card_html( $key ) {
	$fields = temapersonal_cv_fields();
	$card   = isset( $fields[ $key ] ) && is_array( $fields[ $key ] ) ? $fields[ $key ] : array();

	if ( ! $card ) {
		return '';
	}

	$fecha  = isset( $card['fecha'] ) ? (string) $card['fecha'] : '';
	$titulo = isset( $card['titulo'] ) ? (string) $card['titulo'] : '';
	$embed  = isset( $card['embed'] ) ? (string) $card['embed'] : '';
	$hf     = isset( $card['hf'] ) ? (string) $card['hf'] : '';
	$tf     = isset( $card['tf'] ) ? (string) $card['tf'] : '';
	$hh     = ! empty( $card['hh'] );

	$html = '';

	// Cabecera: si la tarjeta original la traía (hh) o si se le escribió una
	// fecha en el dashboard (tarjetas nuevas nacen sin hh).
	if ( $hh || '' !== trim( $fecha ) ) {
		$html .= '<div class="card-header' . ( $hf ? ' ' . esc_attr( $hf ) : '' ) . '">' . esc_html( $fecha ) . '</div>';
	}

	$html .= '<div class="card-body">';

	if ( '' !== $titulo ) {
		$html .= '<h5 class="card-title' . ( $tf ? ' ' . esc_attr( $tf ) : '' ) . '">' . esc_html( $titulo ) . '</h5>';
	}

	// Embed: se guarda crudo para quien tiene unfiltered_html (el <script>
	// del proveedor es parte del código); para el resto, kses al guardar.
	if ( '' !== trim( $embed ) ) {
		$html .= '<div class="cv-embed">' . $embed . '</div>';
	}

	$html .= wp_kses_post( isset( $card['contenido'] ) ? $card['contenido'] : '' );
	$html .= '</div>';

	return $html;
}

/**
 * Renderiza el título de una sección con su nivel de encabezado.
 *
 * @param string $key Clave del campo (p. ej. cvlaboraltitulo).
 * @param string $tag Etiqueta HTML (h1|h2|...).
 * @return string HTML (vacío si el campo está vacío).
 */
function temapersonal_cv_title_html( $key, $tag = 'h2' ) {
	$fields = temapersonal_cv_fields();
	$text   = isset( $fields[ $key ] ) ? trim( (string) $fields[ $key ] ) : '';

	if ( '' === $text ) {
		return '';
	}

	$tag = preg_replace( '/[^a-z0-9]/', '', strtolower( $tag ) );

	if ( ! $tag ) {
		$tag = 'h2';
	}

	return '<' . $tag . '>' . esc_html( $text ) . '</' . $tag . '>';
}
