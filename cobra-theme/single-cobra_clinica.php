<?php
/** Una clínica (actividad o programa). */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas( array( home_url( '/#clinicas' ) => 'Clínicas' ) ); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>
	</section>
	<section class="seccion">
		<div class="contenedor ficha-grid">
			<div class="ficha-texto contenido-editor">
				<?php if ( has_post_thumbnail() ) : ?><div class="afiche" style="aspect-ratio:auto;margin-bottom:32px"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
				<?php the_content(); ?>
			</div>
			<aside>
				<div class="caja">
					<h3>Detalles</h3>
					<table class="medidas">
						<?php
						$mod = get_the_terms( get_the_ID(), 'cobra_modalidad' );
						$d   = array(
							'Modalidad' => $mod && ! is_wp_error( $mod ) ? $mod[0]->name : '',
							'Para'      => cobra_campo( get_the_ID(), 'para' ),
							'Duración'  => cobra_campo( get_the_ID(), 'duracion' ),
						);
						foreach ( array_filter( $d ) as $k => $v ) {
							echo '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
						}
						?>
					</table>
					<a class="btn btn-rojo" href="<?php echo esc_url( home_url( '/#solicitar-clinica' ) ); ?>">Solicitar clínica</a>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
