<?php
/**
 * Template Name: Clínicas
 * Página de clínicas: contenido de la página + modalidades + formulario.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas(); ?>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>
	<?php if ( get_the_content() ) : ?>
		<section class="seccion"><div class="contenedor nota contenido-editor"><?php the_content(); ?></div></section>
	<?php endif; ?>
	<?php
	get_template_part( 'template-parts/seccion-clinicas' );
	$cl = cobra_t_activo() ? get_posts( array( 'post_type' => 'cobra_clinica', 'numberposts' => 12 ) ) : array();
	if ( $cl ) :
		?>
		<section class="seccion">
			<div class="contenedor">
				<h2 class="subtitulo" style="margin-top:0">Clínicas realizadas</h2>
				<div class="grilla-noticias">
					<?php foreach ( $cl as $p ) : ?>
						<a class="noticia" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<div class="noticia-foto"><?php echo has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'cobra-noticia', array( 'alt' => '' ) ) : ''; ?></div>
							<h3><?php echo esc_html( get_the_title( $p ) ); ?></h3>
							<p><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
