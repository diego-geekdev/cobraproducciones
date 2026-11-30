<?php
/** Un álbum de fotos. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$ev = (int) cobra_campo( get_the_ID(), 'evento' );
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas( array( get_post_type_archive_link( 'cobra_album' ) => 'Galería' ) ); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( $ev ) : ?>
				<p class="texto-secundario" style="margin-top:16px">Fotos de <a href="<?php echo esc_url( get_permalink( $ev ) ); ?>"><?php echo esc_html( get_the_title( $ev ) ); ?></a></p>
			<?php endif; ?>
		</div>
	</section>
	<section class="seccion oscura">
		<div class="contenedor">
			<?php
			if ( ! cobra_t_galeria( cobra_t_fotos_album( get_the_ID() ), get_the_title() ) ) {
				echo '<p class="texto-secundario">Este álbum aún no tiene fotos.</p>';
			}
			?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
