<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package felipelealarancibia
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>

		<?php
		// Solo ejecuta las etiquetas OG si estamos en una entrada (post) o página individual
		if ( is_single() || is_page() ) {

			// 1. Título (og:title)
			$og_title = get_the_title();

			// 2. Descripción (og:description)
			if ( has_excerpt() ) {
				$og_description = wp_strip_all_tags( get_the_excerpt(), true );
			} else {
				$og_description = substr( wp_strip_all_tags( get_the_content(), true ), 0, 160 ) . '...';
			}

			// 3. Imagen (og:image): destacada > Customizer > logotipo
			$og_image = '';

			if ( has_post_thumbnail() ) {
				$og_image = get_the_post_thumbnail_url( get_the_ID(), 'full' );
			} else {
				$og_image = get_theme_mod( 'temapersonal_og_image' );

				if ( ! $og_image ) {
					$logo_id = (int) get_theme_mod( 'custom_logo' );
					if ( $logo_id ) {
						$og_image = wp_get_attachment_image_url( $logo_id, 'full' );
					}
				}
			}
			?>

			<meta property="og:title" content="<?php echo esc_attr( $og_title ); ?>" />
			<meta property="og:description" content="<?php echo esc_attr( $og_description ); ?>" />
			<?php if ( $og_image ) : ?>
			<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
			<?php endif; ?>
			<meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>" />
			<meta property="og:type" content="article" />
	<?php
		  }

	?>



</head>

<body class="container-fluid text-bg-dark">


		<header id="masthead" class="row text-bg-light barrasuperior">
            <div class="col-12 col-lg-3 logo">
                <!-- <a href=".././index.html" class="navbar-brand"><img src=".././assets/img/logo_cv.png" alt="Logo"></a> -->
				<?php the_custom_logo();
					if ( is_front_page() && is_home() ) :?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
						<?php else : ?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php endif;
					$temapersonal_description = get_bloginfo( 'description', 'display' );
					if ( $temapersonal_description || is_customize_preview() ) :?>
						<p class="site-description"><?php echo $temapersonal_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
            </div> <!-- .site-branding -->
            <nav class="navbar navbar-expand-lg col-12 col-lg-9" data-bs-theme="light">
                <div class="container-fluid justify-content-right">
					<button class="navbar-toggler contenedor__simple" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon contenedor__simple"></span>
					</button>
                    <div class="collapse navbar-collapse contenedor__simple" id="navbarTogglerDemo01">

						<?php /* Primary navigation */ 
							wp_nav_menu( array(
							'theme_location' => 'menu-1',
							'depth' => 2,
							'container' => false,
							'menu_class' => 'navbar-nav',
							//Process nav menu using our custom nav walker 
							'walker' => new wp_bootstrap_navwalker())
							);
						?>


                    </div>
                </div>
            </nav>   <!-- #site-navigation -->    
    </header> <!-- #masthead -->




	
<div id="page" class="">

	<div class="">
