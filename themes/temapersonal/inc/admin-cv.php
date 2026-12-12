<?php
/**
 * Pestaña "Web-CV" en el dashboard: edición de contenidos por sección.
 *
 * Un menú de nivel superior con pestañas (Laboral | Certificaciones |
 * Académica | Cursos | Otros). Cada campo se edita por separado: títulos
 * como texto, el destacado con editor HTML y cada tarjeta como Fecha +
 * Título + Contenido. Los datos se guardan en el meta `_cv_fields` de la
 * página CV (ver inc/cv-fields.php).
 *
 * También oculta el editor clásico de la página CV para que el contenido no
 * se edite "todo mezclado" desde ahí.
 *
 * @package felipelealarancibia
 */

/**
 * Configuración de las pestañas del dashboard.
 *
 * @return array
 */
function temapersonal_cv_admin_tabs() {
	return array(
		'laboral'    => array(
			'label'     => 'Laboral',
			'titulo'    => 'cvlaboraltitulo',
			'destacado' => 'cvlaboraldestacado',
			'cards'     => array(
				'cvlaboralbox1' => 'Tarjeta 1',
				'cvlaboralbox2' => 'Tarjeta 2',
				'cvlaboralbox3' => 'Tarjeta 3',
				'cvlaboralbox4' => 'Tarjeta 4',
				'cvlaboralbox5' => 'Tarjeta 5',
				'cvlaboralbox6' => 'Tarjeta 6',
				'cvlaboralbox7' => 'Tarjeta 7',
				'cvlaboralbox8' => 'Tarjeta 8',
			),
		),
		'certificaciones' => array(
			'label'  => 'Certificaciones',
			'titulo' => 'cvcertificacionestitulo',
			'embed'  => true,
			'cards'  => array(
				'cvcertificacionesbox1' => 'Badge 1',
				'cvcertificacionesbox2' => 'Badge 2',
				'cvcertificacionesbox3' => 'Badge 3',
				'cvcertificacionesbox4' => 'Badge 4',
				'cvcertificacionesbox5' => 'Badge 5',
				'cvcertificacionesbox6' => 'Badge 6',
			),
		),
		'academica'  => array(
			'label'  => 'Académica',
			'titulo' => 'cvacademicatitulo',
			'cards'  => array(
				'cvacademicabox1' => 'Tarjeta 1',
				'cvacademicabox2' => 'Tarjeta 2',
				'cvacademicabox3' => 'Tarjeta 3',
				'cvacademicabox4' => 'Tarjeta 4',				
			),
		),
		'cursos'     => array(
			'label'  => 'Cursos',
			'titulo' => 'cursostitulo',
			'cards'  => array(
				'cursosrealizados' => 'Tarjeta única',
			),
		),
		'otros'      => array(
			'label'  => 'Otros antecedentes',
			'titulo' => 'otrosantecedentestitulo',
			'cards'  => array(
				'otrosantecedentesinvestigaciones' => 'Investigaciones',
				'otrosantecedentesponencias'       => 'Ponencias',
			),
		),
	);
}

/**
 * Registra el menú superior "Web-CV".
 */
function temapersonal_cv_admin_menu() {
	add_menu_page(
		'Web-CV',
		'Web-CV',
		'edit_pages',
		'web-cv',
		'temapersonal_cv_admin_render',
		'dashicons-id',
		16 // justo después de Páginas.
	);
}
add_action( 'admin_menu', 'temapersonal_cv_admin_menu' );

/**
 * Renderiza la página del dashboard (pestañas + formularios).
 */
function temapersonal_cv_admin_render() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'No tienes permisos para editar estos contenidos.', 'felipelealarancibia' ) );
	}

	$id = temapersonal_cv_page_id();

	// Primera visita: congelar la importación desde los [slot] en meta.
	if ( $id && ! get_post_meta( $id, '_cv_fields', true ) ) {
		temapersonal_cv_save( temapersonal_cv_fields() );
	}

	$fields = temapersonal_cv_fields();
	$tabs   = temapersonal_cv_admin_tabs();
	?>
	<div class="wrap">
		<h1>Web-CV — Contenidos</h1>

		<?php if ( isset( $_GET['saved'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Contenidos guardados.</p></div>
		<?php endif; ?>

		<p class="description">
			La página publica en <a href="<?php echo esc_url( get_permalink( $id ) ); ?>" target="_blank">Web-CV</a>.
			Cada sección se edita en su pestaña; la columna izquierda (destacado) está en la pestaña Laboral.
		</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'temapersonal_save_cv' ); ?>
			<input type="hidden" name="action" value="temapersonal_save_cv" />

			<nav class="nav-tab-wrapper">
				<?php foreach ( $tabs as $tab_id => $tab ) : ?>
					<a href="#<?php echo esc_attr( $tab_id ); ?>"
						class="nav-tab<?php echo 'laboral' === $tab_id ? ' nav-tab-active' : ''; ?>"
						data-tab="<?php echo esc_attr( $tab_id ); ?>">
						<?php echo esc_html( $tab['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php foreach ( $tabs as $tab_id => $tab ) : ?>
				<div class="cv-tab-panel" data-panel="<?php echo esc_attr( $tab_id ); ?>"
					<?php if ( 'laboral' !== $tab_id ) : ?>style="display:none"<?php endif; ?>>

					<?php if ( ! empty( $tab['titulo'] ) ) : ?>
						<h2>Título de la sección</h2>
						<p>
							<input type="text" class="widefat"
								name="cv_fields[<?php echo esc_attr( $tab['titulo'] ); ?>]"
								value="<?php echo esc_attr( isset( $fields[ $tab['titulo'] ] ) ? $fields[ $tab['titulo'] ] : '' ); ?>" />
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $tab['destacado'] ) ) : ?>
						<h2>Destacado (columna izquierda)</h2>
						<?php
						wp_editor(
							isset( $fields[ $tab['destacado'] ] ) ? $fields[ $tab['destacado'] ] : '',
							'cv_editor_destacado',
							array(
								'textarea_name' => 'cv_fields[cvlaboraldestacado]',
								'textarea_rows' => 8,
								'media_buttons' => true,
							)
						);
						?>
					<?php endif; ?>

					<?php foreach ( $tab['cards'] as $key => $label ) : ?>
						<?php
						$card = isset( $fields[ $key ] ) && is_array( $fields[ $key ] ) ? $fields[ $key ] : array();
						$card = array_merge(
							array(
								'fecha'     => '',
								'titulo'    => '',
								'contenido' => '',
								'embed'     => '',
								'hf'        => '',
								'tf'        => '',
								'hh'        => false,
							),
							$card
						);
						?>
						<h2>
							<?php echo esc_html( $label ); ?>
							<?php if ( '' !== $card['fecha'] ) : ?>
								<span style="color:#666;font-weight:400">— <?php echo esc_html( $card['fecha'] ); ?></span>
							<?php endif; ?>
						</h2>

						<table class="form-table" style="max-width:900px">
							<tr>
								<th scope="row" style="width:120px"><label for="cvf_<?php echo esc_attr( $key ); ?>_fecha">Fecha</label></th>
								<td>
									<input type="text" class="widefat" style="max-width:420px"
										id="cvf_<?php echo esc_attr( $key ); ?>_fecha"
										name="cv_fields[<?php echo esc_attr( $key ); ?>][fecha]"
										value="<?php echo esc_attr( $card['fecha'] ); ?>" />
									<input type="hidden" name="cv_fields[<?php echo esc_attr( $key ); ?>][hf]" value="<?php echo esc_attr( $card['hf'] ); ?>" />
									<input type="hidden" name="cv_fields[<?php echo esc_attr( $key ); ?>][tf]" value="<?php echo esc_attr( $card['tf'] ); ?>" />
									<input type="hidden" name="cv_fields[<?php echo esc_attr( $key ); ?>][hh]" value="<?php echo $card['hh'] ? '1' : ''; ?>" />
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="cvf_<?php echo esc_attr( $key ); ?>_titulo">Título</label></th>
								<td>
									<input type="text" class="widefat" style="max-width:860px"
										id="cvf_<?php echo esc_attr( $key ); ?>_titulo"
										name="cv_fields[<?php echo esc_attr( $key ); ?>][titulo]"
										value="<?php echo esc_attr( $card['titulo'] ); ?>" />
								</td>
							</tr>
						</table>

						<?php if ( ! empty( $tab['embed'] ) ) : ?>
							<p style="margin-bottom:0">
								<label for="cvf_<?php echo esc_attr( $key ); ?>_embed"><strong>Embed</strong></label><br />
								<textarea class="large-text code" rows="4" style="max-width:860px"
									id="cvf_<?php echo esc_attr( $key ); ?>_embed"
									name="cv_fields[<?php echo esc_attr( $key ); ?>][embed]"><?php echo esc_textarea( $card['embed'] ); ?></textarea>
							</p>
							<p class="description" style="margin-top:4px">
								Código de embed (Credly, etc.): se muestra sobre el Contenido. No lo pegues en Contenido,
								allí se eliminan las etiquetas &lt;script&gt;.
							</p>
						<?php endif; ?>

						<p><strong>Contenido</strong></p>
						<?php
						wp_editor(
							$card['contenido'],
							'cv_editor_' . $key,
							array(
								'textarea_name' => "cv_fields[$key][contenido]",
								'textarea_rows' => 10,
								'media_buttons' => true,
							)
						);
						?>

					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>

			<?php submit_button( 'Guardar cambios' ); ?>
		</form>
	</div>

	<script>
	( function () {
		document.querySelectorAll( '.nav-tab[data-tab]' ).forEach( function ( tab ) {
			tab.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var id = tab.getAttribute( 'data-tab' );

				document.querySelectorAll( '.nav-tab[data-tab]' ).forEach( function ( t ) {
					t.classList.toggle( 'nav-tab-active', t === tab );
				} );
				document.querySelectorAll( '.cv-tab-panel' ).forEach( function ( p ) {
					p.style.display = ( p.getAttribute( 'data-panel' ) === id ) ? '' : 'none';
				} );

				// TinyMCE necesita un repaint al mostrarse en un panel oculto.
				if ( window.tinyMCE ) {
					setTimeout( function () {
						document.querySelectorAll( '.cv-tab-panel[data-panel="' + id + '"] textarea' ).forEach( function ( t ) {
							var m = tinyMCE.get( t.id );
							if ( m ) { m.execCommand( 'mceRepaint' ); }
						} );
					}, 50 );
				}
			} );
		} );
	} )();
	</script>
	<?php
}

/**
 * Guarda los campos enviados por el formulario.
 */
function temapersonal_cv_admin_save() {
	check_admin_referer( 'temapersonal_save_cv' );

	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'No tienes permisos para guardar estos contenidos.', 'felipelealarancibia' ) );
	}

	$in   = isset( $_POST['cv_fields'] ) && is_array( $_POST['cv_fields'] ) ? wp_unslash( $_POST['cv_fields'] ) : array();
	$data = array();

	foreach ( temapersonal_cv_title_keys() as $key ) {
		$data[ $key ] = isset( $in[ $key ] ) ? sanitize_text_field( $in[ $key ] ) : '';
	}

	$data['cvlaboraldestacado'] = isset( $in['cvlaboraldestacado'] ) ? wp_kses_post( $in['cvlaboraldestacado'] ) : '';

	foreach ( temapersonal_cv_card_keys() as $key ) {
		$c = isset( $in[ $key ] ) && is_array( $in[ $key ] ) ? $in[ $key ] : array();

		// Embed: crudo para quien tiene unfiltered_html (el <script> del
		// proveedor es parte del código); el resto pasa por kses.
		$embed = isset( $c['embed'] ) ? (string) $c['embed'] : '';

		$data[ $key ] = array(
			'fecha'     => isset( $c['fecha'] ) ? sanitize_text_field( $c['fecha'] ) : '',
			'titulo'    => isset( $c['titulo'] ) ? sanitize_text_field( $c['titulo'] ) : '',
			'contenido' => isset( $c['contenido'] ) ? wp_kses_post( $c['contenido'] ) : '',
			'embed'     => current_user_can( 'unfiltered_html' ) ? trim( $embed ) : wp_kses_post( $embed ),
			'hf'        => isset( $c['hf'] ) ? temapersonal_cv_sanitize_classes( $c['hf'] ) : '',
			'tf'        => isset( $c['tf'] ) ? temapersonal_cv_sanitize_classes( $c['tf'] ) : '',
			'hh'        => ! empty( $c['hh'] ),
		);
	}

	temapersonal_cv_save( $data );

	wp_safe_redirect( add_query_arg( array( 'page' => 'web-cv', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_temapersonal_save_cv', 'temapersonal_cv_admin_save' );

/**
 * Sanea una lista de clases CSS separadas por espacios.
 *
 * @param string $value Cadena de clases.
 * @return string
 */
function temapersonal_cv_sanitize_classes( $value ) {
	$parts = array_filter( array_map( 'sanitize_html_class', explode( ' ', (string) $value ) ) );

	return implode( ' ', $parts );
}

/*
 * La página CV se edita desde el menú Web-CV: se desactiva el editor de
 * bloques (vuelve al clásico), se oculta su área de contenido y se muestra
 * un aviso con el enlace.
 */
add_filter(
	'use_block_editor_for_post',
	function ( $enabled, $post ) {
		if ( $post && $post->ID === temapersonal_cv_page_id() ) {
			return false;
		}
		return $enabled;
	},
	10,
	2
);

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( $post->ID === temapersonal_cv_page_id() ) {
			printf(
				'<div class="notice notice-info"><p>Los contenidos de esta página (tarjetas, fechas y textos) se editan en el menú <a href="%s"><strong>Web-CV</strong></a>. Aquí solo se ajustan título, URL y plantilla.</p></div>',
				esc_url( admin_url( 'admin.php?page=web-cv' ) )
			);
		}
	}
);

add_action(
	'admin_head-post.php',
	function () {
		$screen = get_current_screen();

		if ( $screen && 'page' === $screen->post_type && isset( $_GET['post'] ) && (int) $_GET['post'] === temapersonal_cv_page_id() ) {
			echo '<style>#postdivrich{display:none !important}</style>';
		}
	}
);
