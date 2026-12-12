<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

get_header();
?>


<div id="primary" class="content-area">
    <main id="main" class="site-main container-fluid py-5">

        <header class="page-header text-center mb-5">
            <?php
            // Muestra el título del archivo (ej. "Archivos de Categoría: Noticias")
            the_archive_title('<h1 class="page-title">', '</h1>');

            // Muestra una descripción del archivo, si existe
            the_archive_description('<div class="archive-description lead">', '</div>');
            ?>
        </header>

        <div class="row">
            <?php
            if (have_posts()) :
                /* Comienza el loop de WordPress */
                while (have_posts()) :
                    the_post();
                    // Columna de Bootstrap para cada post
                    // Se apila en móviles, y muestra 2 posts por fila en pantallas grandes
/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */

            ?>
   
			<article id="post-<?php the_ID(); ?>" <?php post_class('col-12 col-md-6 mb-4'); ?>>
    			<div class="card h-100 d-flex justify-content-center">
					<div class="row g-0">
						<?php if (has_post_thumbnail()) : ?>
							<div class="col-md-4 d-flex align-items-center">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail('medium', ['class' => 'img-fluid rounded-start']); ?>
								</a>
                			</div>
            			<?php endif; ?>
            			<div class="<?php echo has_post_thumbnail() ? 'col-md-8' : 'col-md-12'; ?>">
                			<div class="card-body">
								<h2 class="card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="card-text">
									<?php the_excerpt(); ?>
								</p>
								<a href="<?php the_permalink(); ?>" class="btn btn-primary">Leer más</a>
							</div>
						</div>
					</div>
				</div>
			</article>



            <?php
                endwhile;
                // Paginación
                the_posts_pagination();
            else :
                // Mensaje si no hay posts
                get_template_part('template-parts/content', 'none');
            endif;
            ?>
        </div>

    </main>
</div>

<?php
get_sidebar();
get_footer();
