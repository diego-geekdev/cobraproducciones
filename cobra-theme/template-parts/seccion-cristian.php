<?php
/** Cristián «La Cobra» Salas: retrato, roles y texto. */
defined( 'ABSPATH' ) || exit;
$foto = (int) cobra_opcion( 'cri_foto' );
?>
<section class="seccion" id="cristian" aria-labelledby="cristian-titulo">
	<div class="contenedor bloque-dividido">
		<div class="retrato<?php echo $foto ? '' : ' foto-pendiente'; ?>">
			<?php
			if ( $foto ) {
				echo wp_get_attachment_image( $foto, 'cobra-retrato', false, array( 'alt' => cobra_opcion( 'cri_nombre' ), 'loading' => 'lazy' ) );
			}
			?>
		</div>
		<div>
			<p class="fundada">Fundada por</p>
			<h2 id="cristian-titulo"><?php echo esc_html( cobra_opcion( 'cri_nombre' ) ); ?></h2>
			<div class="roles">
				<?php foreach ( array_filter( array_map( 'trim', explode( ',', cobra_opcion( 'cri_roles' ) ) ) ) as $r ) : ?>
					<span><?php echo esc_html( $r ); ?></span>
				<?php endforeach; ?>
			</div>
			<p><?php echo esc_html( cobra_opcion( 'cri_texto' ) ); ?></p>
		</div>
	</div>
</section>
