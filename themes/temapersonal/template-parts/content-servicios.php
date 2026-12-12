<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package felipelealarancibia
 */

?>

<!-- Personalizado, para agregar shortcodes -->
<?php $slots = function_exists( 'get_page_slots' ) ? get_page_slots() : []; ?>
<!-- Fin Personalizado -->

<article id="post-<?php the_ID(); ?>" class="<?php post_class(); ?> row contenedor__centrado">

	<div class="col-md-4">

		<header class="entry-header">
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			endif;

			if ( 'post' === get_post_type() ) :
				?>
				<div class="entry-meta">
					<?php
					temapersonal_posted_on();
					temapersonal_posted_by();
					?>
				</div><!-- .entry-meta -->
			<?php endif; ?>
		</header><!-- .entry-header -->

		<?php temapersonal_post_thumbnail(); ?>
	</div>

	<div class="entry-content">
		<div class="cajon__grilla">
			<div class="cajon cajon__1 parrafo__resaltado contenedor__destacado">
					<?php echo $slots['objetivogeneral'] ?? ''; ?>
			</div>
		
			<div class="cajon cajon__2 parrafo__resaltado contenedor__destacado">
					<?php echo $slots['servicio1'] ?? ''; ?>
			</div>

			<div class="cajon cajon__3 parrafo__resaltado contenedor__destacado">
					<?php echo $slots['servicio2'] ?? ''; ?>
			</div>

			<div class="cajon cajon__4 parrafo__resaltado contenedor__destacado">
					<?php echo $slots['servicio3'] ?? ''; ?>
			</div>
			<div class="cajon cajon__5 parrafo__resaltado contenedor__destacado">
					<?php echo $slots['servicio4'] ?? ''; ?>
			</div>
		</div>
	</div>
	
	<div class="entry-content contenedor__destacado cajon__inferior">
		<h5 class="parrafo__resaltado">
			<?php echo $slots['objetivocomplemento'] ?? ''; ?>


			<?php echo $slots['objetivocomplementodetalle'] ?? ''; ?>
		</h5>
	</div>
		  
	  

	<footer class="entry-footer">
		<?php temapersonal_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->



