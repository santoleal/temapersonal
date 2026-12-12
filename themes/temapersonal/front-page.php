<?php
/**
 * The main template file
 *
 * Front page: renders the content of the static front page (Page)
 * in the left column and the tag cloud widget area in the right column.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

get_header();
?>

<main id="primary" class="site-main contenedor__fondo">

	<section id="home" class="pagina row container-fluid contenedor contenedor__centrado">
		

		<aside class="col-12 col-md-6 col-lg-4 text-center contenedor__destacado">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</aside>
		
		<div class="col-lg-2 d-none d-lg-block">
		</div>
			
		<aside class="col-12 col-md-6 col-lg-6 text-center contenedor__etiquetas">
			<?php get_sidebar('etiquetas'); ?>
		</aside>
			


		<section class="col-12 col-lg-8"><!--<img src="./assets/img/f_leal_francia...jpeg" class="img-fluid" alt="...">--></section>
		
	</section>

</main>

<?php
get_sidebar();
get_footer();
