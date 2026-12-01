<?php
/**
 * Template Name: Prensa
 * Noticias y galería en un solo lugar, más contacto para medios.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$noticias = get_posts( array( 'post_type' => 'post', 'numberposts' => 6 ) );
$albumes  = cobra_t_activo() ? get_posts( array( 'post_type' => 'cobra_album', 'numberposts' => 6 ) ) : array();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/cabeza-pagina' );
	?>
	<section class="seccion" id="noticias" aria-labelledby="noticias-titulo">
		<div class="contenedor">
			<div class="seccion-cabeza">
				<div><h2 id="noticias-titulo">Noticias</h2><p>Carteleras, resultados, pesajes, entrevistas y comunicados.</p></div>
				<a class="btn btn-texto" href="<?php echo esc_url( cobra_t_url( 'noticias' ) ); ?>">Ver todas las noticias</a>
			</div>
			<?php if ( $noticias ) : ?>
				<div class="grilla-noticias"><?php foreach ( $noticias as $n ) { cobra_t_noticia( $n ); } ?></div>
			<?php else : ?>
				<p class="texto-secundario">Pronto publicamos las primeras noticias.</p>
			<?php endif; ?>
		</div>
	</section>
	<?php if ( $albumes ) : ?>
		<section class="seccion oscura" id="galeria" aria-labelledby="galeria-titulo">
			<div class="contenedor">
				<div class="seccion-cabeza">
					<div><h2 id="galeria-titulo">Galería</h2><p>Veladas, pesajes, entrenamientos y clínicas.</p></div>
					<a class="btn btn-texto" href="<?php echo esc_url( cobra_t_url( 'galeria' ) ); ?>">Ver toda la galería</a>
				</div>
				<div class="grilla-noticias">
					<?php foreach ( $albumes as $a ) : ?>
						<?php $fotos = cobra_t_fotos_album( $a->ID ); ?>
						<a class="noticia" href="<?php echo esc_url( get_permalink( $a ) ); ?>">
							<div class="noticia-foto">
								<?php
								if ( has_post_thumbnail( $a ) ) {
									echo get_the_post_thumbnail( $a, 'cobra-noticia', array( 'alt' => '', 'loading' => 'lazy' ) );
								} elseif ( $fotos ) {
									echo wp_get_attachment_image( $fotos[0], 'cobra-noticia', false, array( 'alt' => '', 'loading' => 'lazy' ) );
								}
								?>
							</div>
							<h3><?php echo esc_html( get_the_title( $a ) ); ?></h3>
							<p><?php echo (int) count( $fotos ); ?> fotos</p>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<section class="seccion banda-cta">
		<div class="contenedor">
			<h2>¿Eres medio de comunicación?</h2>
			<p class="texto-secundario">Fotos en alta resolución, acreditaciones y entrevistas.</p>
			<div class="botones">
				<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_contacto_url( 'Medio de comunicación' ) ); ?>">Contactar a prensa</a>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
