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



	<main id="primary" class="site-main container my-4">

		<?php
		while ( have_posts() ) :
			the_post();

			// Contenedor de cada contenido en una tarjeta Bootstrap
			?>
			<article <?php post_class('card mb-4 shadow-sm'); ?>>

				<?php
				// Si hay imagen destacada, se muestra en la parte superior
				if ( has_post_thumbnail() ) :
					?>
					<div class="card-img-top">
						<?php the_post_thumbnail('full', ['class' => 'img-fluid rounded']); ?>
					</div>
				<?php endif; ?>

				<div class="card-body">
					<!-- Título del post -->
					<h2 class="card-title"><?php the_title(); ?></h2>

					<!-- Contenido del post -->
					<div class="card-text">
						<?php the_content(); ?>
					</div>
				</div>

				<!-- Opcional: pie de página con navegación previa/siguiente -->
				<div class="card-footer d-flex justify-content-between bg-light">
					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'temapersonal' ) . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'temapersonal' ) . '</span> <span class="nav-title">%title</span>',
							'screen_reader_text' => 'Navigation'
						)
					);
					?>
				</div>
			</article>
			<!-- <?php

			// Comentarios
			/*if ( comments_open() || get_comments_number() ) :*/
				?>
				<section class="comments-area mb-4">
					<?php /* comments_template(); */?>
				</section> -->
				<?php
			// endif;

		endwhile; // End of the loop.
		?>
	</main>



<?php
get_sidebar();
get_footer();
