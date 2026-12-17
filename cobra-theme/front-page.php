<?php
/**
 * Portada liviana: hero, en vivo (si hay transmisión), próximo evento, eventos,
 * transmisiones y adelantos de Clínicas, Nosotros, Prensa, Sponsors y Contacto.
 */
defined( 'ABSPATH' ) || exit;
get_header();

if ( ! cobra_t_activo() ) {
	echo '<section class="seccion"><div class="contenedor"><h1>Cobra Producciones</h1><p class="texto-secundario">Activa el plugin Cobra Core para ver el sitio completo.</p></div></section>';
	get_footer();
	return;
}

$destacado  = cobra_evento_destacado();
$proximos   = cobra_eventos( 'proximos' );
$realizados = cobra_eventos( 'realizados', 4 );
$hero_img   = (int) cobra_opcion( 'hero_imagen' );
$vivo       = cobra_t_en_vivo();
?>

<!-- HERO -->
<section class="hero" aria-labelledby="hero-titulo">
	<?php
	if ( $hero_img ) {
		echo wp_get_attachment_image( $hero_img, 'full', false, array( 'class' => 'hero-foto', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager' ) );
	} else {
		echo '<img class="hero-foto" src="' . esc_url( cobra_t_img( 'hero.jpg' ) ) . '" alt="" fetchpriority="high">';
	}
	?>
	<div class="contenedor">
		<h1 id="hero-titulo">
			<span><?php echo esc_html( cobra_opcion( 'hero_l1' ) ); ?></span>
			<span><?php echo esc_html( cobra_opcion( 'hero_l2' ) ); ?></span>
			<span class="linea-roja"><?php echo esc_html( cobra_opcion( 'hero_l3' ) ); ?></span>
			<span class="linea-roja"><?php echo esc_html( cobra_opcion( 'hero_l4' ) ); ?></span>
		</h1>
		<p class="hero-bajada"><?php echo esc_html( cobra_opcion( 'hero_bajada' ) ); ?></p>
		<div class="botones">
			<?php if ( $vivo ) : ?>
				<a class="btn btn-rojo" href="#en-vivo"><span class="punto-vivo punto-solo" aria-hidden="true"></span>Ver en vivo</a>
			<?php else : ?>
				<a class="btn btn-rojo" href="#eventos">Próximos eventos</a>
			<?php endif; ?>
			<a class="btn btn-borde" href="<?php echo esc_url( cobra_t_url( 'nosotros' ) ); ?>">Conoce Cobra</a>
		</div>
		<?php if ( $destacado ) : ?>
			<?php $iso = cobra_fecha_iso( $destacado->ID ); ?>
			<div>
				<a class="hero-proximo" href="#proximo">
					<?php if ( $iso && strtotime( $iso ) > time() ) : ?>
						<span class="num" data-dias-a="<?php echo esc_attr( $iso ); ?>">–</span>
						<span><small>Días para <?php echo esc_html( get_the_title( $destacado ) ); ?></small><strong><?php echo esc_html( cobra_fecha_evento( $destacado->ID, true, false ) ); ?></strong></span>
					<?php else : ?>
						<span class="num">Pronto</span>
						<span><small><?php echo esc_html( get_the_title( $destacado ) ); ?> · fecha por anunciar</small><strong><?php echo esc_html( cobra_opcion( 'hero_aviso' ) ); ?></strong></span>
					<?php endif; ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $vivo ) : ?>
	<!-- EN VIVO -->
	<section class="seccion en-vivo" id="en-vivo" aria-labelledby="vivo-titulo">
		<div class="contenedor">
			<p class="sello-vivo"><span class="punto-vivo">En vivo</span></p>
			<h2 id="vivo-titulo"><?php echo esc_html( cobra_tx_titulo() ); ?></h2>
			<?php $tx_hoy = function_exists( 'cobra_tx_actual' ) ? cobra_tx_actual() : null; ?>
			<?php cobra_t_reproductor( $tx_hoy ? $tx_hoy->ID : 0 ); ?>
			<?php if ( $tx_hoy ) : ?>
				<p style="margin-top:20px"><a class="btn btn-texto" href="<?php echo esc_url( get_permalink( $tx_hoy ) ); ?>">Programa, cartelera y detalles</a></p>
			<?php endif; ?>
			<?php cobra_t_presenta( $tx_hoy ? $tx_hoy->ID : 0 ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $destacado ) : ?>
	<?php
	$id       = $destacado->ID;
	$combates = cobra_combates_evento( $id );
	$estelar  = $combates ? $combates[0] : null;
	$ent_url  = cobra_campo( $id, 'entradas_url' );
	$lugar    = trim( cobra_campo( $id, 'ciudad' ) . ( cobra_campo( $id, 'lugar' ) ? ' · ' . cobra_campo( $id, 'lugar' ) : '' ), ' ·' );
	?>
	<!-- PRÓXIMO EVENTO -->
	<section class="seccion" id="proximo" aria-labelledby="proximo-titulo">
		<div class="contenedor destacado">
			<?php cobra_t_afiche( $id, 'El afiche oficial se publica aquí cuando Cobra lo lance' ); ?>
			<div>
				<?php cobra_t_estado( cobra_estado_evento( $id ) ); ?>
				<h2 id="proximo-titulo"><?php echo esc_html( get_the_title( $destacado ) ); ?></h2>
				<?php if ( has_excerpt( $id ) ) : ?>
					<p class="texto-secundario" style="margin:0"><?php echo esc_html( get_the_excerpt( $destacado ) ); ?></p>
				<?php endif; ?>

				<?php cobra_t_cuenta( $id ); ?>

				<dl class="datos">
					<dt>Fecha</dt><dd><?php echo esc_html( cobra_fecha_evento( $id ) ); ?></dd>
					<dt>Lugar</dt><dd><?php echo esc_html( $lugar ? $lugar : 'Por confirmar' ); ?></dd>
					<dt>Entradas</dt><dd><?php echo esc_html( cobra_campo( $id, 'entradas', 'A la venta pronto' ) ); ?></dd>
				</dl>

				<?php
				if ( $estelar ) {
					cobra_t_combate( $estelar, false, 'margin-bottom:28px' );
				}
				?>

				<div class="botones">
					<?php if ( $ent_url ) : ?>
						<a class="btn btn-rojo" href="<?php echo esc_url( $ent_url ); ?>" target="_blank" rel="noopener">Comprar entradas</a>
					<?php else : ?>
						<?php $wa = cobra_t_whatsapp( 'Hola Cobra, avísenme cuando salgan las entradas de ' . get_the_title( $destacado ) ); ?>
						<a class="btn btn-rojo" href="<?php echo esc_url( $wa ? $wa : cobra_t_contacto_url( 'Evento' ) ); ?>"<?php echo $wa ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( cobra_opcion( 'hero_aviso' ) ); ?></a>
					<?php endif; ?>
					<a class="btn btn-borde" href="<?php echo esc_url( get_permalink( $destacado ) ); ?>">Ver el evento</a>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- EVENTOS -->
<section class="seccion oscura" id="eventos" aria-labelledby="eventos-titulo">
	<div class="contenedor">
		<div class="seccion-cabeza">
			<div>
				<h2 id="eventos-titulo">Eventos</h2>
				<p>Cada velada con su cartelera, resultados y fotos.</p>
			</div>
			<a class="btn btn-texto" href="<?php echo esc_url( get_post_type_archive_link( 'cobra_evento' ) ); ?>">Ver todos los eventos</a>
		</div>
		<?php $ver_prox = (bool) $proximos; ?>
		<div class="pestanas" role="tablist" aria-label="Eventos">
			<button role="tab" id="tab-prox" aria-controls="panel-prox" aria-selected="<?php echo $ver_prox ? 'true' : 'false'; ?>"<?php echo $ver_prox ? '' : ' tabindex="-1"'; ?>>Próximos<span class="cuantos"><?php echo (int) count( $proximos ); ?></span></button>
			<button role="tab" id="tab-real" aria-controls="panel-real" aria-selected="<?php echo $ver_prox ? 'false' : 'true'; ?>"<?php echo $ver_prox ? ' tabindex="-1"' : ''; ?>>Realizados<span class="cuantos"><?php echo (int) count( cobra_eventos( 'realizados' ) ); ?></span></button>
		</div>
		<div role="tabpanel" id="panel-prox" aria-labelledby="tab-prox"<?php echo $ver_prox ? '' : ' hidden'; ?>>
			<div class="grilla-eventos">
				<?php
				foreach ( $proximos as $e ) {
					cobra_t_tarjeta_evento( $e );
				}
				if ( ! $proximos ) {
					echo '<p class="texto-secundario">Pronto anunciamos la próxima velada.</p>';
				}
				?>
			</div>
		</div>
		<div role="tabpanel" id="panel-real" aria-labelledby="tab-real"<?php echo $ver_prox ? ' hidden' : ''; ?>>
			<div class="grilla-eventos">
				<?php
				foreach ( $realizados as $e ) {
					cobra_t_tarjeta_evento( $e );
				}
				?>
			</div>
		</div>
	</div>
</section>

<!-- TRANSMISIONES (adelanto) -->
<?php if ( ! $vivo ) : ?>
	<?php $tx_prox = function_exists( 'cobra_tx_proxima' ) ? cobra_tx_proxima() : null; ?>
	<section class="seccion adelanto" id="transmisiones" aria-labelledby="transmisiones-titulo">
		<div class="contenedor adelanto-grid tx-grid">
			<div>
				<p class="antetitulo">Transmisiones</p>
				<h2 id="transmisiones-titulo"><?php echo esc_html( cobra_opcion( 'tx_titulo' ) ); ?></h2>
			</div>
			<div>
				<p class="adelanto-texto texto-secundario"><?php echo esc_html( cobra_opcion( 'tx_bajada' ) ); ?></p>
				<?php
				if ( $tx_prox ) {
					cobra_t_proxima_tx( $tx_prox );
				}
				cobra_t_botones_canales();
				?>
				<div class="botones" style="margin-top:16px">
					<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'transmisiones' ) ); ?>">Ver transmisiones</a>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- CLÍNICAS (adelanto) -->
<?php $modalidades = cobra_terminos( 'cobra_modalidad' ); ?>
<section class="seccion seccion-blanca adelanto" id="clinicas" aria-labelledby="clinicas-titulo">
	<div class="contenedor adelanto-grid">
		<div>
			<p class="antetitulo">Psicología del deporte</p>
			<h2 id="clinicas-titulo"><?php echo esc_html( cobra_opcion( 'cli_titulo' ) ); ?></h2>
		</div>
		<div>
			<p class="adelanto-texto"><?php echo esc_html( cobra_opcion( 'cli_bajada' ) ); ?></p>
			<?php if ( $modalidades ) : ?>
				<ul class="temas"><?php foreach ( $modalidades as $m ) : ?><li><?php echo esc_html( $m->name ); ?></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<div class="botones">
				<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'clinicas' ) ); ?>#solicitar-clinica">Solicitar clínica</a>
				<a class="btn btn-borde" href="<?php echo esc_url( cobra_t_url( 'clinicas' ) ); ?>">Conoce las clínicas</a>
			</div>
		</div>
	</div>
</section>

<!-- NOSOTROS (adelanto) -->
<section class="seccion filosofia adelanto" id="cobra" aria-labelledby="cobra-titulo">
	<img class="marca-agua" src="<?php echo esc_url( cobra_t_img( 'simbolo-rojo.png' ) ); ?>" alt="">
	<div class="contenedor">
		<h2 id="cobra-titulo" class="sr-only">Nosotros</h2>
		<p class="cita-marca"><?php echo cobra_t_enfasis( cobra_opcion( 'cita' ) ); // phpcs:ignore ?></p>
		<p class="intro-cobra"><?php echo esc_html( cobra_opcion( 'intro' ) ); ?></p>
		<p class="fundada-linea">Fundada por <strong><?php echo esc_html( cobra_opcion( 'cri_nombre' ) ); ?></strong>, exboxeador profesional y psicólogo del deporte.</p>
		<a class="btn btn-borde" href="<?php echo esc_url( cobra_t_url( 'nosotros' ) ); ?>">Conoce Cobra</a>
	</div>
</section>

<!-- PRENSA (adelanto) -->
<?php $noticias = get_posts( array( 'post_type' => 'post', 'numberposts' => 3 ) ); ?>
<?php if ( $noticias ) : ?>
	<section class="seccion oscura" id="noticias" aria-labelledby="noticias-titulo">
		<div class="contenedor">
			<div class="seccion-cabeza">
				<div>
					<h2 id="noticias-titulo">Prensa</h2>
					<p>Carteleras, resultados, pesajes, entrevistas y fotos.</p>
				</div>
				<a class="btn btn-texto" href="<?php echo esc_url( cobra_t_url( 'prensa' ) ); ?>">Ver noticias y galería</a>
			</div>
			<div class="grilla-noticias">
				<?php
				foreach ( $noticias as $n ) {
					cobra_t_noticia( $n );
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- SPONSORS (adelanto) -->
<?php $sponsors = get_posts( array( 'post_type' => 'cobra_sponsor', 'numberposts' => 60, 'orderby' => 'menu_order title', 'order' => 'ASC', 'fields' => 'ids' ) ); ?>
<section class="seccion" id="sponsors" aria-labelledby="sponsors-titulo">
	<div class="contenedor">
		<div class="seccion-cabeza">
			<div>
				<h2 id="sponsors-titulo"><?php echo esc_html( cobra_opcion( 'spo_titulo' ) ); ?></h2>
				<p><?php echo esc_html( cobra_opcion( 'spo_bajada' ) ); ?></p>
			</div>
			<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'sponsors' ) ); ?>">Quiero ser sponsor</a>
		</div>
		<?php cobra_t_carrusel( $sponsors ); ?>
	</div>
</section>

<!-- CONTACTO (banda) -->
<?php $wa = cobra_t_whatsapp(); ?>
<section class="seccion oscura banda-cta" id="contacto" aria-labelledby="contacto-titulo">
	<div class="contenedor">
		<h2 id="contacto-titulo"><?php echo esc_html( cobra_opcion( 'con_titulo' ) ); ?></h2>
		<p class="texto-secundario"><?php echo esc_html( cobra_opcion( 'con_bajada' ) ); ?></p>
		<div class="botones">
			<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_contacto_url() ); ?>">Escríbenos</a>
			<?php if ( $wa ) : ?>
				<a class="btn btn-borde" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
