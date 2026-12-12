<?php
/**
 * Render de una sección de la página CV (recibe $seccion por get_template_part).
 *
 * Va siempre dentro de la columna derecha (col-md-8), con su id en la
 * propia sección.
 *
 * @package felipelealarancibia
 */

// WP ≥6.9: load_template ya no extrae las claves de $args (llega como array).
$seccion = isset( $args['seccion'] ) && is_array( $args['seccion'] ) ? $args['seccion'] : array();

$tag     = ! empty( $seccion['tag'] ) ? $seccion['tag'] : 'section';
$id_attr = ! empty( $seccion['id'] ) ? ' id="' . esc_attr( $seccion['id'] ) . '"' : '';
?>

<?php // El tag se genera en una sola línea: si se parte en varias, PHP se
// come el salto de línea posterior al cierre y sin id sale
// "<sectionclass=...>" (etiqueta inválida). ?>
<<?php echo $tag . $id_attr . ' class="pagina row container-fluid"'; ?>>
	<details>
		<summary>
			<div class="titulo__pagina">
				<div class="titulo__efecto col-12">
					<?php
					$titulo_html = temapersonal_cv_title_html(
						$seccion['titulo'],
						$seccion['title_tag'] ?? 'h2'
					);
					echo $titulo_html ? $titulo_html : ( $seccion['titulo_fallback'] ?? '' );
					?>
				</div>
			</div>
		</summary>

		<?php foreach ( $seccion['filas'] as $fila ) : ?>
			<?php
			$con_row = ! empty( $fila['row_class'] );
			$row_tag = ! empty( $fila['row_tag'] ) ? $fila['row_tag'] : 'section';
			?>
			<?php if ( $con_row ) : ?>
			<<?php echo $row_tag; ?> class="<?php echo esc_attr( $fila['row_class'] ); ?>">
			<?php endif; ?>

			<?php foreach ( $fila['cajas'] as $caja ) : ?>
			<div class="<?php echo esc_attr( $caja['col'] ); ?>">
			<?php
			$lista = isset( $caja['slots'] ) ? $caja['slots'] : array( array( 'slot' => $caja['slot'] ) );
			foreach ( $lista as $s ) :
				// Ranuras sin usar (p. ej. badges por agregar): no se pinta nada.
				if ( temapersonal_cv_card_is_empty( $s['slot'] ) ) {
					continue;
				}
				?>
				<div class="card text-bg-light mb-3">
					<?php echo temapersonal_cv_card_html( $s['slot'] ); ?>
				</div>
			<?php endforeach; ?>
			</div>
			<?php endforeach; ?>

			<?php if ( $con_row ) : ?>
			</<?php echo $row_tag; ?>>
			<?php endif; ?>
		<?php endforeach; ?>
	</details>
</<?php echo $tag; ?>>
