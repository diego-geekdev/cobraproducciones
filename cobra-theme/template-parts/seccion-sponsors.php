<?php
/** Sección Sponsors: beneficios y carrusel. */
defined( 'ABSPATH' ) || exit;
$sponsors = cobra_t_activo() ? get_posts( array( 'post_type' => 'cobra_sponsor', 'numberposts' => 60, 'orderby' => 'menu_order title', 'order' => 'ASC', 'fields' => 'ids' ) ) : array();
?>
<section class="seccion" id="sponsors" aria-labelledby="sponsors-titulo">
	<div class="contenedor">
		<div class="seccion-cabeza">
			<div>
				<h2 id="sponsors-titulo"><?php echo esc_html( cobra_opcion( 'spo_titulo' ) ); ?></h2>
				<p><?php echo esc_html( cobra_opcion( 'spo_bajada' ) ); ?></p>
			</div>
			<a class="btn btn-rojo" href="<?php echo esc_url( is_front_page() ? '#contacto' : add_query_arg( 'motivo', rawurlencode( 'Quiero ser sponsor' ), home_url( '/' ) ) . '#contacto' ); ?>" data-motivo="Quiero ser sponsor">Quiero ser sponsor</a>
		</div>
		<div class="beneficios">
			<?php foreach ( cobra_opcion_pares( 'spo_beneficios' ) as $b ) : ?>
				<div class="beneficio"><strong><?php echo esc_html( $b[0] ); ?></strong><span><?php echo esc_html( $b[1] ); ?></span></div>
			<?php endforeach; ?>
		</div>
		<?php if ( $sponsors ) : ?>
			<p class="texto-secundario" style="margin:0 0 16px">Marcas que han acompañado a Cobra</p>
			<?php cobra_t_carrusel( $sponsors ); ?>
		<?php endif; ?>
	</div>
</section>
