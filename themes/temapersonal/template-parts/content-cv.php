<?php
/**
 * Template part para la página CV.
 *
 * Estructura: una fila con columna izquierda sticky (destacado) y columna
 * derecha con las secciones en <details>/<summary>, todos cerrados.
 *
 * Los contenidos vienen de los campos estructurados (inc/cv-fields.php):
 * títulos como texto, tarjetas como Fecha + Título + Contenido. Se editan
 * desde el menú del dashboard "Web-CV". La estructura de secciones vive en
 * $secciones abajo: para agregar una sección nueva basta con una entrada
 * aquí + sus campos en inc/admin-cv.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

// Slot de la columna izquierda sticky.
$destacado_key = 'cvlaboraldestacado';

/*
 * Cada sección: tag (section|div) opcional, id opcional, titulo = clave del
 * campo título, title_tag = nivel de encabezado, titulo_fallback opcional,
 * y filas. Cada fila: row_class (vacío = sin wrapper), row_tag (section|div,
 * por defecto section) y cajas. Cada caja: col = clases Bootstrap, y slot =
 * clave de la tarjeta (simple) o slots (lista apilada). El render de cada
 * sección vive en content-cv-seccion.php.
 */
$secciones = array(
	array(
		'id'              => 'certificaciones',
		'titulo'          => 'cvcertificacionestitulo',
		'title_tag'       => 'h2',
		'titulo_fallback' => '<h2>Certificaciones Internacionales</h2>',
		'filas'           => array(
			array(
				'row_class' => 'row',
				'cajas'     => array(
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox1' ),
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox2' ),
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox3' ),
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox4' ),
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox5' ),
					array( 'col' => 'col-12 col-md-4', 'slot' => 'cvcertificacionesbox6' ),
				),
			),
		),
	),
	array(
		'tag'      => 'div',
		'id'       => 'laboral',
		'titulo'   => 'cvlaboraltitulo',
		'title_tag' => 'h2',
		'filas'    => array(
			array(
				'row_class' => '',
				'cajas'     => array(
					array(
						'col'   => 'col-12',
						'slots' => array(
							array( 'slot' => 'cvlaboralbox1' ),
							array( 'slot' => 'cvlaboralbox2' ),
							array( 'slot' => 'cvlaboralbox3' ),
							array( 'slot' => 'cvlaboralbox4' ),
							array( 'slot' => 'cvlaboralbox5' ),
							array( 'slot' => 'cvlaboralbox6' ),
							array( 'slot' => 'cvlaboralbox7' ),
							array( 'slot' => 'cvlaboralbox8' ),
						),
					),
				),
			),
		),
	),
	array(
		'id'       => 'academica',
		'titulo'   => 'cvacademicatitulo',
		'title_tag' => 'h2',
		'filas'    => array(
			array(
				'row_class' => 'row',
				'cajas'     => array(
					array( 'col' => 'col-md', 'slot' => 'cvacademicabox1' ),
					array( 'col' => 'col-md', 'slot' => 'cvacademicabox2' ),
					array( 'col' => 'col-md', 'slot' => 'cvacademicabox3' ),
				),
			),
		),
	),
	array(
		'titulo'          => 'cursostitulo',
		'title_tag'       => 'h2',
		'titulo_fallback' => '<h2>Cursos realizados</h2>',
		'filas'           => array(
			array(
				'row_class' => '',
				'cajas'     => array(
					array( 'col' => 'col-md', 'slot' => 'cursosrealizados' ),
				),
			),
		),
	),
	array(
		'titulo'          => 'otrosantecedentestitulo',
		'title_tag'       => 'h2',
		'titulo_fallback' => '<h2>Otros antecedentes académicos</h2>',
		'filas'           => array(
			array(
				'row_class' => 'row contenedor__secundario',
				'row_tag'   => 'div',
				'cajas'     => array(
					array( 'col' => 'col-12 col-md-5', 'slot' => 'otrosantecedentesinvestigaciones' ),
					array( 'col' => 'col-12 col-md-7', 'slot' => 'otrosantecedentesponencias' ),
				),
			),
		),
	),
);

// Nota: las secciones NO llevan la clase .contenedor: su height:100% las
// estiraba a la altura de la columna y desbordaba sobre el footer.
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<header class="entry-header text-center">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header><!-- .entry-header -->

	<?php temapersonal_post_thumbnail(); ?>

	<div class="entry-content">

		<section class="row contenedor__centrado contenedor__cv">

			<!-- Columna izquierda: destacado sticky (top igual que home) -->
			<div class="col-md-4 sticky-top">
				<div class="contenedor__destacado">
					<?php echo wp_kses_post( temapersonal_cv_fields()[ $destacado_key ] ?? '' ); ?>
				</div>
			</div>

			<!-- Columna derecha: secciones en details/summary (cerrados) -->
			<div class="col-md-8">

				<?php foreach ( $secciones as $seccion ) : ?>
					<?php get_template_part( 'template-parts/content-cv', 'seccion', array( 'seccion' => $seccion ) ); ?>
				<?php endforeach; ?>

			</div><!-- .col-md-8 -->

		</section><!-- .contenedor__cv -->

	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->
