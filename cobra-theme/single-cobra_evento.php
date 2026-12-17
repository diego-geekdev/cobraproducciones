<?php
/** Ficha de evento: cartelera y resultados, fotos, sponsors y datos. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$estado   = cobra_estado_evento( $id );
	$fin      = 'finalizado' === $estado;
	$combates = cobra_combates_evento( $id );
	$fotos    = cobra_t_fotos_album( (int) cobra_campo( $id, 'album' ) );
	$sponsors = (array) cobra_campo( $id, 'sponsors', array() );
	$dest     = array_filter( array(
		'Título en juego'   => cobra_campo( $id, 'titulo_juego' ),
		'Invitado de honor' => cobra_campo( $id, 'invitado' ),
		'Homenaje'          => cobra_campo( $id, 'homenaje' ),
	) );
	$url      = get_permalink();
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas( array( get_post_type_archive_link( 'cobra_evento' ) => 'Eventos' ) ); ?>
			<?php cobra_t_estado( $estado ); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<?php if ( $dest ) : ?>
				<div class="destacados-evento">
					<?php foreach ( $dest as $k => $v ) : ?>
						<div><strong><?php echo esc_html( $k ); ?></strong><span><?php echo esc_html( $v ); ?></span></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="seccion" style="padding-top:clamp(40px,6vw,72px)">
		<div class="contenedor ficha-grid">
			<div class="ficha-texto">
				<?php cobra_t_afiche( $id, 'El afiche oficial se publica aquí cuando Cobra lo lance', ' style="max-width:520px;margin-bottom:40px"' ); ?>

				<?php if ( ! $fin ) : ?>
					<?php cobra_t_cuenta( $id ); ?>
				<?php endif; ?>

				<div class="contenido-editor"><?php the_content(); ?></div>

				<?php if ( $combates ) : ?>
					<h2 class="subtitulo"><?php echo $fin ? 'Cartelera y resultados' : 'Cartelera'; ?></h2>
					<?php
					foreach ( $combates as $c ) {
						cobra_t_combate( $c );
					}
					?>
				<?php endif; ?>

				<?php if ( $fotos ) : ?>
					<h2 class="subtitulo">Fotos</h2>
					<?php cobra_t_galeria( $fotos, 'Foto de ' . get_the_title() ); ?>
				<?php endif; ?>

				<?php if ( $sponsors ) : ?>
					<h2 class="subtitulo">Sponsors del evento</h2>
					<?php cobra_t_carrusel( $sponsors, 'Sponsors del evento' ); ?>
				<?php endif; ?>
			</div>

			<aside>
				<div class="caja">
					<h3>Datos del evento</h3>
					<dl class="datos" style="grid-template-columns:1fr;gap:2px">
						<dt>Fecha</dt><dd style="margin-bottom:12px"><?php echo esc_html( cobra_fecha_evento( $id ) ); ?></dd>
						<dt>Lugar</dt><dd style="margin-bottom:12px"><?php echo esc_html( trim( cobra_campo( $id, 'lugar', 'Por confirmar' ) . ( cobra_campo( $id, 'ciudad' ) ? ', ' . cobra_campo( $id, 'ciudad' ) : '' ) ) ); ?>
							<?php if ( cobra_campo( $id, 'lugar_nota' ) ) : ?><br><span class="texto-secundario"><?php echo esc_html( cobra_campo( $id, 'lugar_nota' ) ); ?></span><?php endif; ?></dd>
						<?php if ( cobra_campo( $id, 'entradas' ) || cobra_campo( $id, 'entradas_url' ) ) : ?>
							<dt>Entradas</dt><dd style="margin-bottom:12px"><?php echo esc_html( cobra_campo( $id, 'entradas', 'Online' ) ); ?></dd>
						<?php endif; ?>
						<dt>Organiza</dt><dd><?php bloginfo( 'name' ); ?></dd>
					</dl>
					<?php if ( ! $fin && cobra_campo( $id, 'entradas_url' ) ) : ?>
						<a class="btn btn-rojo" href="<?php echo esc_url( cobra_campo( $id, 'entradas_url' ) ); ?>" target="_blank" rel="noopener">Comprar entradas</a>
					<?php else : ?>
						<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'proximo' ) ); ?>">Ver el próximo evento</a>
					<?php endif; ?>
				</div>
				<?php if ( cobra_campo( $id, 'transmite' ) && ! $fin ) : ?>
					<?php
					$tx_url  = cobra_campo( $id, 'transmision_url' );
					$tx_post = function_exists( 'cobra_tx_de_evento' ) ? cobra_tx_de_evento( $id ) : null;
					?>
					<div class="caja caja-tx">
						<h3><?php echo cobra_t_en_vivo() ? '<span class="punto-vivo">En vivo</span>' : 'Transmisión en vivo'; // phpcs:ignore ?></h3>
						<p class="texto-secundario" style="margin:0 0 14px">Si no puedes ir, míralo en vivo con Cobra.</p>
						<?php if ( $tx_url ) : ?>
							<a class="btn btn-rojo" href="<?php echo esc_url( $tx_url ); ?>" target="_blank" rel="noopener">Ver la transmisión</a>
						<?php else : ?>
							<a class="btn btn-rojo" href="<?php echo esc_url( $tx_post ? get_permalink( $tx_post ) : cobra_t_url( 'transmisiones' ) ); ?>"><?php echo cobra_t_en_vivo() ? 'Ver en vivo ahora' : ( $tx_post ? 'Ver la transmisión' : 'Ver transmisiones' ); ?></a>
							<?php cobra_t_botones_canales(); ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="caja">
					<h3>Comparte el evento</h3>
					<div class="botones">
						<a class="btn btn-borde" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . $url ) ); ?>" target="_blank" rel="noopener" style="flex:1">WhatsApp</a>
						<a class="btn btn-borde" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ); ?>" target="_blank" rel="noopener" style="flex:1">Facebook</a>
					</div>
				</div>
				<div class="caja">
					<h3>Prensa</h3>
					<p class="texto-secundario" style="margin:0 0 14px">Fotos en alta resolución y acreditaciones para medios.</p>
					<a class="btn btn-texto" href="<?php echo esc_url( cobra_t_contacto_url( 'Medio de comunicación' ) ); ?>">Contactar a prensa</a>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
