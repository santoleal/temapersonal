<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package felipelealarancibia
 */


?>


<?php if ( is_active_sidebar( 'sidebar-etiquetas' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-etiquetas' ); ?>
<?php endif; ?>