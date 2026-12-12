<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package felipelealarancibia
 */

get_header();
?>

	<main id="primary" class="site-main container my-4 contenedor__blog">

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'card mb-4 shadow-sm' ); ?>>

				<div class="card-body">

					<!-- Título y meta -->
					<header class="entry-header text-center p-3 p-sm-1">
						<h1 class="card-title"><?php the_title(); ?></h1>
						<div class="entry-meta">
							<?php
							temapersonal_posted_on();
							echo ' &middot; ';
							temapersonal_posted_by();
							echo ' &middot; ';
							temapersonal_reading_time();
							?>
						</div>
					</header>

					<!-- Extracto como lead -->
					<div class="card-text lead text-center p-3"><?php the_excerpt(); ?></div>

					<?php if ( is_singular( 'post' ) ) : ?>
					<!-- Modo Lector: el contenido se parte en slides (assets/js/lector.js) -->
					<div class="card-text entradas lector" id="lector">

						<button type="button" class="lector__toggle" id="lector-toggle" aria-expanded="false">&#9776; Índice</button>

						<aside class="lector__indice" id="lector-indice" aria-label="Índice">
							<span class="lector__indice-titulo">Índice</span>
							<ol id="lector-indice-lista"></ol>
						</aside>

						<div class="lector__panel">
							<div class="lector__progreso"><div class="lector__progreso-relleno" id="lector-progreso"></div></div>

							<div class="lector__visor" id="lector-visor" tabindex="0" aria-label="Contenido paginado"></div>

							<nav class="lector__nav" id="lector-nav" aria-label="Navegación de páginas">
								<button type="button" id="lector-ant" aria-label="Página anterior">&lsaquo;</button>
								<span class="lector__contador" id="lector-contador">1 / 1</span>
								<button type="button" id="lector-sig" aria-label="Página siguiente">&rsaquo;</button>
							</nav>
						</div>

						<div id="lector-fuente">
							<?php the_content(); ?>
						</div>
					</div>

					<?php else : ?>
					<!-- Índice: lo llena assets/js/entradas.js si el contenido tiene ≥3 títulos -->
					<nav class="entradas__toc" aria-label="Índice" hidden></nav>

					<!-- Contenido del post -->
					<div class="card-text entradas">
						<?php the_content(); ?>
					</div>
					<?php endif; ?>


					<!-- Imagen destacada (hero) -->
					<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail">
						<?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid rounded' ) ); ?>
					</div>
					<?php endif; ?>

					<!-- Categorías y etiquetas -->
					<?php if ( has_category() || has_tag() || current_user_can( 'edit_post', get_the_ID() ) ) : ?>
					<footer class="entry-footer mt-4 pt-3 border-top">
						<?php temapersonal_entry_footer(); ?>
					</footer>
					<?php endif; ?>
				</div>

				<?php if ( get_previous_post() || get_next_post() ) : ?>
				<!-- Navegación entre entradas -->
				<div class="card-footer bg-light">
					<?php
					the_post_navigation(
						array(
							'prev_text'          => '<span class="nav-subtitle">' . esc_html__( 'Anterior', 'temapersonal' ) . '</span> <span class="nav-title">%title</span>',
							'next_text'          => '<span class="nav-subtitle">' . esc_html__( 'Siguiente', 'temapersonal' ) . '</span> <span class="nav-title">%title</span>',
							'screen_reader_text' => esc_html__( 'Navegación de entradas', 'temapersonal' ),
						)
					);
					?>
				</div>
				<?php endif; ?>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #primary -->

<?php
get_footer();
