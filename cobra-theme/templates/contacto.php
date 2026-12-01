<?php
/**
 * Template Name: Contacto
 * Página de contacto: canales y formulario.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/cabeza-pagina' );
	if ( get_the_content() ) {
		echo '<section class="seccion" style="padding-bottom:0"><div class="contenedor nota contenido-editor">';
		the_content();
		echo '</div></section>';
	}
	get_template_part( 'template-parts/seccion-contacto', null, array( 'pagina' => true ) );
endwhile;
get_footer();
