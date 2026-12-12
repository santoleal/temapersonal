<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package felipelealarancibia
 */

get_header();
?>



<div id="primary" class="content-area">
    <main id="main" class="site-main container-fluid text-center py-5">

        <section class="error-404 not-found">
            <header class="page-header mb-4">
                <h1 class="page-title display-1 fw-bold">404</h1>
                <h2 class="page-subtitle lead">
                    <?php esc_html_e('¡Ups! Esa página no se pudo encontrar.', 'temapersonal'); ?>
                </h2>
            </header>

            <div class="page-content mb-5">
                <p>
                    <?php esc_html_e('Parece que nada se encontró en esta ubicación. Quizás un intento de búsqueda pueda ayudar.', 'temapersonal'); ?>
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <?php get_search_form(); // Muestra el formulario de búsqueda ?>
                </div>
            </div>

            <hr class="my-5">
            <h3 class="mb-4">
                <?php esc_html_e('O puede que le interese el siguiente contenido:', 'temapersonal	'); ?>
            </h3>

            <div class="row justify-content-center">
                <?php
                // Argumentos para la consulta: 6 posts recientes
                $args = array(
                    'posts_per_page' => 6,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );

                $recent_posts = new WP_Query($args);

                if ($recent_posts->have_posts()) :
                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                ?>
                        <article class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 d-flex justify-content-center">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium', ['class' => 'img-fluid rounded-start']); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h5>
                                </div>
                            </div>
                        </article>
                <?php
                    endwhile;
                    wp_reset_postdata(); // Restaura los datos globales del post
                endif;
                ?>
            </div>
        </section>

    </main>
</div>

<?php
get_footer(); // Incluye el archivo footer.php
