<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package felipelealarancibia
 */

?>


<?php if ( is_active_sidebar( 'sidebar-bienvenida' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-bienvenida' ); ?>
<?php endif; ?>