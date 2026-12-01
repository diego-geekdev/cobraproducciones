<?php
/**
 * Template Name: Nosotros
 * Cobra Producciones: filosofía, visión (contenido de la página) y Cristián Salas.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/cabeza-pagina' );
	get_template_part( 'template-parts/seccion-filosofia' );
	if ( get_the_content() ) :
		?>
		<section class="seccion oscura">
			<div class="contenedor nota contenido-editor"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
	get_template_part( 'template-parts/seccion-cristian' );
	?>
	<section class="seccion banda-cta">
		<div class="contenedor">
			<h2>Súbete al ring con Cobra</h2>
			<div class="botones">
				<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'eventos' ) ); ?>">Ver eventos</a>
				<a class="btn btn-borde" href="<?php echo esc_url( cobra_t_contacto_url() ); ?>">Contactar</a>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
