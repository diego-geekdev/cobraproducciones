<?php
/**
 * Template Name: Transmisiones
 * En vivo: reproductor (Twitch, Kick o YouTube) con selector de plataforma.
 * Sin transmisión: próxima transmisión, canales para seguir.
 * Debajo: próximas transmisiones y anteriores, cada una con su página.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$vivo    = cobra_t_en_vivo();
$proxima = function_exists( 'cobra_tx_proxima' ) ? cobra_tx_proxima() : null;
$actual  = function_exists( 'cobra_tx_actual' ) ? cobra_tx_actual() : null;
$proximas   = function_exists( 'cobra_tx_lista' ) ? cobra_tx_lista( 'proximas', 6 ) : array();
$anteriores = function_exists( 'cobra_tx_lista' ) ? cobra_tx_lista( 'anteriores', 9 ) : array();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/cabeza-pagina' );
	?>

	<?php if ( $vivo ) : ?>
		<section class="seccion en-vivo" id="en-vivo" aria-labelledby="vivo-titulo">
			<div class="contenedor">
				<p class="sello-vivo"><span class="punto-vivo">En vivo</span></p>
				<h2 id="vivo-titulo"><?php echo esc_html( cobra_tx_titulo() ); ?></h2>
				<?php cobra_t_reproductor( $actual ? $actual->ID : 0 ); ?>
				<?php if ( $actual ) : ?>
					<p style="margin-top:20px"><a class="btn btn-texto" href="<?php echo esc_url( get_permalink( $actual ) ); ?>">Programa, cartelera y detalles</a></p>
				<?php endif; ?>
				<?php cobra_t_presenta( $actual ? $actual->ID : 0 ); ?>
			</div>
		</section>
	<?php else : ?>
		<section class="seccion" aria-labelledby="tx-titulo">
			<div class="contenedor adelanto-grid tx-grid">
				<div>
					<h2 id="tx-titulo" class="subtitulo-chico"><?php echo esc_html( cobra_opcion( 'tx_titulo' ) ); ?></h2>
					<p class="adelanto-texto texto-secundario"><?php echo esc_html( cobra_opcion( 'tx_bajada' ) ); ?></p>
					<?php if ( ! cobra_t_botones_canales( 'Sigue a Cobra en' ) ) : ?>
						<p class="texto-secundario">Muy pronto anunciamos nuestros canales.</p>
					<?php endif; ?>
				</div>
				<div>
					<?php
					if ( $proxima ) {
						cobra_t_proxima_tx( $proxima );
						cobra_t_cuenta_iso( $proxima['ts'] ? wp_date( 'c', $proxima['ts'] ) : '', 'Cuando confirmemos la hora, aquí corre la cuenta regresiva.', '¡Ya comenzó! Recarga la página para ver la transmisión.' );
					} else {
						echo '<div class="proxima-tx"><p class="antetitulo">Próxima transmisión</p><h3>Por anunciar</h3><p class="texto-secundario">Sigue nuestros canales y te avisamos cuando estemos en vivo.</p></div>';
					}
					?>
				</div>
			</div>
			<?php if ( get_the_content() ) : ?>
				<div class="contenedor"><div class="nota contenido-editor"><?php the_content(); ?></div></div>
			<?php endif; ?>
			<?php if ( function_exists( 'cobra_tx' ) && cobra_tx( 'presenta' ) ) : ?>
				<div class="contenedor"><?php cobra_t_presenta(); ?></div>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( count( $proximas ) > 1 ) : ?>
		<section class="seccion oscura" aria-labelledby="proximas-tx">
			<div class="contenedor">
				<div class="seccion-cabeza"><h2 id="proximas-tx">Próximas transmisiones</h2></div>
				<div class="grilla-videos">
					<?php
					foreach ( $proximas as $t ) {
						cobra_t_tarjeta_tx( $t );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $anteriores ) : ?>
		<section class="seccion<?php echo count( $proximas ) > 1 ? '' : ' oscura'; ?>" aria-labelledby="anteriores-titulo">
			<div class="contenedor">
				<div class="seccion-cabeza">
					<div>
						<h2 id="anteriores-titulo">Transmisiones anteriores</h2>
						<p>Revive las veladas completas.</p>
					</div>
					<?php $canales = cobra_t_canales(); ?>
					<?php if ( isset( $canales['youtube'] ) ) : ?>
						<a class="btn btn-texto" href="<?php echo esc_url( $canales['youtube'][1] ); ?>" target="_blank" rel="noopener">Ver todo en YouTube</a>
					<?php endif; ?>
				</div>
				<div class="grilla-videos">
					<?php
					foreach ( $anteriores as $t ) {
						cobra_t_tarjeta_tx( $t );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="seccion oscura banda-cta" aria-labelledby="tx-marcas">
		<div class="contenedor">
			<h2 id="tx-marcas"><?php echo esc_html( cobra_opcion( 'tx_marcas' ) ); ?></h2>
			<p class="texto-secundario"><?php echo esc_html( cobra_opcion( 'tx_marcas_texto' ) ); ?></p>
			<div class="botones">
				<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'sponsors' ) ); ?>#formulario">Quiero ser sponsor</a>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
