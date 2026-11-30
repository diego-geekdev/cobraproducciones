<?php
/**
 * Portada: hero, próximo evento, eventos, Cobra, boxeadores, clínicas, Cristián,
 * noticias, galería, sponsors y contacto.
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
$realizados = cobra_eventos( 'realizados', 8 );
$hero_img   = (int) cobra_opcion( 'hero_imagen' );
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
			<a class="btn btn-rojo" href="#eventos">Próximos eventos</a>
			<a class="btn btn-borde" href="#cobra">Conoce Cobra</a>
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
						<a class="btn btn-rojo" href="<?php echo esc_url( $wa ? $wa : '#contacto' ); ?>"<?php echo $wa ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( cobra_opcion( 'hero_aviso' ) ); ?></a>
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

<!-- COBRA / FILOSOFÍA -->
<section class="seccion filosofia" id="cobra" aria-labelledby="cobra-titulo">
	<img class="marca-agua" src="<?php echo esc_url( cobra_t_img( 'simbolo-rojo.png' ) ); ?>" alt="">
	<div class="contenedor">
		<h2 id="cobra-titulo" class="sr-only"><?php bloginfo( 'name' ); ?></h2>
		<p class="cita-marca"><?php echo cobra_t_enfasis( cobra_opcion( 'cita' ) ); // phpcs:ignore ?></p>
		<p class="intro-cobra"><?php echo esc_html( cobra_opcion( 'intro' ) ); ?></p>
		<div class="valores">
			<?php foreach ( cobra_opcion_pares( 'valores' ) as $v ) : ?>
				<div class="valor"><h3><?php echo esc_html( $v[0] ); ?></h3><p><?php echo esc_html( $v[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<?php if ( cobra_opcion( 'cobra_url' ) ) : ?>
			<p style="margin-top:44px"><a class="btn btn-borde" href="<?php echo esc_url( cobra_opcion( 'cobra_url' ) ); ?>">Conoce Cobra Producciones</a></p>
		<?php endif; ?>
	</div>
</section>

<!-- BOXEADORES -->
<?php
$boxeadores = get_posts( array( 'post_type' => 'cobra_boxeador', 'numberposts' => 8 ) );
usort( $boxeadores, function ( $a, $b ) {
	return (int) cobra_campo( $a->ID, 'orden', 99 ) - (int) cobra_campo( $b->ID, 'orden', 99 );
} );
?>
<section class="seccion oscura" id="boxeadores" aria-labelledby="boxeadores-titulo">
	<div class="contenedor">
		<div class="seccion-cabeza">
			<div>
				<h2 id="boxeadores-titulo">Boxeadores Cobra</h2>
				<p><?php echo esc_html( cobra_opcion( 'box_bajada' ) ); ?></p>
			</div>
			<a class="btn btn-texto" href="<?php echo esc_url( get_post_type_archive_link( 'cobra_boxeador' ) ); ?>">Ver todos los boxeadores</a>
		</div>
		<div class="grilla-boxeadores">
			<?php
			foreach ( $boxeadores as $b ) {
				cobra_t_tarjeta_boxeador( $b );
			}
			if ( count( $boxeadores ) < 4 ) {
				echo '<div class="tarjeta-boxeador tarjeta-vacia"><div class="foto">Pronto, más boxeadores Cobra</div></div>';
			}
			?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/seccion-clinicas' ); ?>

<!-- CRISTIÁN -->
<section class="seccion" id="cristian" aria-labelledby="cristian-titulo">
	<div class="contenedor bloque-dividido">
		<?php $foto = (int) cobra_opcion( 'cri_foto' ); ?>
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
			<?php if ( cobra_opcion( 'cri_url' ) ) : ?>
				<a class="btn btn-borde" href="<?php echo esc_url( cobra_opcion( 'cri_url' ) ); ?>">Conoce a Cristián</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- NOTICIAS -->
<?php $noticias = get_posts( array( 'post_type' => 'post', 'numberposts' => 3 ) ); ?>
<?php if ( $noticias ) : ?>
	<section class="seccion" id="noticias" aria-labelledby="noticias-titulo">
		<div class="contenedor">
			<div class="seccion-cabeza">
				<div>
					<h2 id="noticias-titulo">Noticias y prensa</h2>
					<p>Carteleras, resultados, pesajes, entrevistas y comunicados oficiales.</p>
				</div>
				<?php $blog = get_option( 'page_for_posts' ); ?>
				<?php if ( $blog ) : ?>
					<a class="btn btn-texto" href="<?php echo esc_url( get_permalink( $blog ) ); ?>">Ver todas las noticias</a>
				<?php endif; ?>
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

<!-- GALERÍA -->
<?php
$album = get_posts( array( 'post_type' => 'cobra_album', 'numberposts' => 1 ) );
$fotos = $album ? array_slice( cobra_t_fotos_album( $album[0]->ID ), 0, 6 ) : array();
?>
<?php if ( $fotos ) : ?>
	<section class="seccion oscura" id="galeria" aria-labelledby="galeria-titulo">
		<div class="contenedor">
			<div class="seccion-cabeza">
				<div>
					<h2 id="galeria-titulo">Galería</h2>
					<p>Veladas, pesajes, entrenamientos y clínicas. Toca una foto para verla en grande.</p>
				</div>
				<a class="btn btn-texto" href="<?php echo esc_url( get_post_type_archive_link( 'cobra_album' ) ); ?>">Ver todos los álbumes</a>
			</div>
			<?php cobra_t_galeria( $fotos, get_the_title( $album[0] ) ); ?>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/seccion-sponsors' ); ?>
<?php get_template_part( 'template-parts/seccion-contacto' ); ?>

<?php
get_footer();
