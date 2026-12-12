<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package felipelealarancibia
 */

$temapersonal_footer_prefix = get_theme_mod( 'temapersonal_footer_prefix', 'Sitio desarrollado por' );
$temapersonal_footer_link   = get_theme_mod( 'temapersonal_footer_link', '# CONTESYS #' );
$temapersonal_footer_url    = get_theme_mod( 'temapersonal_footer_url', 'https://contesys.cl/' );
$temapersonal_footer_tagline = get_theme_mod( 'temapersonal_footer_tagline', 'Consultora en Comunicaciones, Tecnologías y Sistemas' );

?>

	<footer id="colophon" class="site-footer">
		<div class="site-info">
			<h6><?php echo esc_html( $temapersonal_footer_prefix ); ?> <a href="<?php echo esc_url( $temapersonal_footer_url ); ?>" target="_blank" rel="noopener"><span class="empresa__1"><?php echo esc_html( $temapersonal_footer_link ); ?></span></a></h6>
			<h6 class="empresa__2" title="Visítanos"><a href="<?php echo esc_url( $temapersonal_footer_url ); ?>" target="_blank" rel="noopener"><em><?php echo esc_html( $temapersonal_footer_tagline ); ?></em></a></h6>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
</div>

</body>
</html>
