<?php
/** Encabezado de página interna: migas, título y bajada (extracto). */
defined( 'ABSPATH' ) || exit;
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<?php cobra_t_migas(); ?>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="bajada-pagina"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</section>
