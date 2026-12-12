(function($) {
	var backgroundImages = ['/wp-content/themes/temapersonal/assets/img/f_leal_1.webp', '/wp-content/themes/temapersonal/assets/img/f_leal_2.webp', '/wp-content/themes/temapersonal/assets/img/f_leal_3.webp', '/wp-content/themes/temapersonal/assets/img/f_leal_4.webp']; // Agrega las URL de imágenes de fondo aquí
	var randomImage = backgroundImages[Math.floor(Math.random() * backgroundImages.length)];
	$('.contenedor__fondo').css('background-image', 'url(' + randomImage + ')');
  } (jQuery) );



