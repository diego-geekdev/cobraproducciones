<?php
/**
 * Template Name: Sponsors
 * Oportunidades para marcas: beneficios, marcas que acompañan y formulario.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$sponsors = cobra_t_activo() ? get_posts( array( 'post_type' => 'cobra_sponsor', 'numberposts' => 60, 'orderby' => 'menu_order title', 'order' => 'ASC', 'fields' => 'ids' ) ) : array();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/cabeza-pagina' );
	?>
	<section class="seccion">
		<div class="contenedor">
			<div class="seccion-cabeza">
				<h2><?php echo esc_html( cobra_opcion( 'spo_titulo' ) ); ?></h2>
				<a class="btn btn-rojo" href="#formulario">Quiero ser sponsor</a>
			</div>
			<div class="beneficios">
				<?php foreach ( cobra_opcion_pares( 'spo_beneficios' ) as $b ) : ?>
					<div class="beneficio"><strong><?php echo esc_html( $b[0] ); ?></strong><span><?php echo esc_html( $b[1] ); ?></span></div>
				<?php endforeach; ?>
			</div>
			<?php if ( get_the_content() ) : ?>
				<div class="nota contenido-editor"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php if ( $sponsors ) : ?>
				<p class="texto-secundario" style="margin:48px 0 16px">Marcas que han acompañado a Cobra</p>
				<?php cobra_t_carrusel( $sponsors ); ?>
			<?php endif; ?>
		</div>
	</section>
	<section class="seccion oscura" id="formulario" aria-labelledby="form-sponsor-titulo">
		<div class="contenedor contacto-grid">
			<div>
				<h2 id="form-sponsor-titulo">Hablemos de tu marca</h2>
				<p class="texto-secundario" style="margin-top:16px">Cuéntanos qué buscas y te enviamos una propuesta a la medida de la próxima velada.</p>
			</div>
			<?php cobra_t_form_contacto( 'Quiero ser sponsor' ); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
