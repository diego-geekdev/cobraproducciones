<?php
/** Todos los eventos: próximos arriba, realizados abajo. */
defined( 'ABSPATH' ) || exit;
get_header();
$proximos   = cobra_eventos( 'proximos' );
$realizados = cobra_eventos( 'realizados' );
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<nav class="migas" aria-label="Migas de pan"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> / Eventos</nav>
		<h1>Eventos</h1>
		<p class="texto-secundario" style="margin-top:16px;font-size:19px">Cada velada con su cartelera, resultados y fotos.</p>
	</div>
</section>
<section class="seccion oscura">
	<div class="contenedor">
		<?php if ( $proximos ) : ?>
			<h2 class="subtitulo" style="margin-top:0">Próximos</h2>
			<div class="grilla-eventos"><?php foreach ( $proximos as $e ) { cobra_t_tarjeta_evento( $e ); } ?></div>
		<?php endif; ?>
		<?php if ( $realizados ) : ?>
			<h2 class="subtitulo"<?php echo $proximos ? '' : ' style="margin-top:0"'; ?>>Realizados</h2>
			<div class="grilla-eventos"><?php foreach ( $realizados as $e ) { cobra_t_tarjeta_evento( $e ); } ?></div>
		<?php endif; ?>
		<?php if ( ! $proximos && ! $realizados ) : ?>
			<p class="texto-secundario">Pronto anunciamos la próxima velada.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
