<?php
/**
 * Template Name: Contacto
 * Página de contacto con el formulario.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( get_the_content() ) {
		echo '<section class="seccion"><div class="contenedor nota contenido-editor">';
		the_content();
		echo '</div></section>';
	}
	get_template_part( 'template-parts/seccion-contacto' );
endwhile;
get_footer();
