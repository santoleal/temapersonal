<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

?>

<section class="no-results not-found text-center py-5">
    <header class="page-header mb-4">
        <h1 class="page-title lead">
            <?php esc_html_e('Nada encontrado', 'tudominio'); ?>
        </h1>
    </header>

    <div class="page-content">
        <?php
        if (is_home() && current_user_can('publish_posts')) : ?>

            <p class="mb-4">
                <?php
                printf(
                    wp_kses(
                        /* translators: 1: link to WP admin new post page. */
                        __('¿Listo para publicar su primer post? <a href="%1$s">Comience aquí</a>.', 'tudominio'),
                        array(
                            'a' => array(
                                'href' => array(),
                            ),
                        )
                    ),
                    esc_url(admin_url('post-new.php'))
                );
                ?>
            </p>

        <?php elseif (is_search()) : ?>

            <p class="mb-4">
                <?php esc_html_e('Lo sentimos, pero no se encontraron coincidencias para su búsqueda. Por favor, intente con otras palabras clave.', 'tudominio'); ?>
            </p>
            
            <?php get_search_form(); // Muestra el formulario de búsqueda ?>

        <?php else : ?>

            <p class="mb-4">
                <?php esc_html_e('Parece que no podemos encontrar lo que está buscando. Quizás una búsqueda relacionada pueda ayudar.', 'tudominio'); ?>
            </p>
            
            <?php get_search_form(); // Muestra el formulario de búsqueda ?>

        <?php endif; ?>
    </div><!-- .page-content -->
</section><!-- .no-results -->
