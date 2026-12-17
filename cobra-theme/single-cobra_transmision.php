<?php
/**
 * Ficha de transmisión: reproductor en vivo, cuenta regresiva o repetición,
 * dónde verla, programa, cartelera del evento y marcas que la presentan.
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$estado   = cobra_tx_estado( $id );
	$ts       = cobra_tx_ts( $id );
	$ev       = (int) cobra_campo( $id, 'evento' );
	$ev       = $ev && get_post( $ev ) ? $ev : 0;
	$canales  = cobra_tx_canales_de( $id );
	$programa = cobra_tx_programa( $id );
	$rep      = cobra_tx_repeticion( $id );
	$combates = $ev ? cobra_combates_evento( $ev ) : array();
	$url      = get_permalink();
	$hub      = cobra_t_url( 'transmisiones' );
	$dest     = array_filter( array(
		'Fecha'       => $ts ? ucfirst( wp_date( 'l j \d\e F · H:i \h\r\s', $ts ) ) : 'Por anunciar',
		'Dónde verla' => $canales ? implode( ' · ', wp_list_pluck( $canales, 0 ) ) : '',
		'Relato'      => cobra_campo( $id, 'relato' ),
	) );
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas( array( $hub => 'Transmisiones' ) ); ?>
			<?php cobra_t_estado_tx( $estado ); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="destacados-evento">
				<?php foreach ( $dest as $k => $v ) : ?>
					<div><strong><?php echo esc_html( $k ); ?></strong><span><?php echo esc_html( $v ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="seccion" style="padding-top:clamp(40px,6vw,72px)">
		<div class="contenedor ficha-grid">
			<div class="ficha-texto">
				<?php if ( 'vivo' === $estado ) : ?>
					<?php cobra_t_reproductor( $id ); ?>
				<?php elseif ( $rep ) : ?>
					<div class="reproductor">
						<div class="reproductor-marco"><iframe src="<?php echo esc_url( 'https://www.youtube-nocookie.com/embed/' . $rep ); ?>" title="<?php echo esc_attr( 'Repetición: ' . get_the_title() ); ?>" allow="fullscreen; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>
					</div>
				<?php else : ?>
					<div class="tx-portada"><?php echo cobra_t_imagen_tx( $id ); // phpcs:ignore ?></div>
					<?php if ( 'proxima' === $estado ) : ?>
						<?php cobra_t_cuenta_iso( $ts ? wp_date( 'c', $ts ) : '', 'Cuando confirmemos la hora, aquí corre la cuenta regresiva.', '¡Ya comenzó! Recarga la página para ver la transmisión.' ); ?>
					<?php else : ?>
						<p class="nota" style="margin-top:24px">La repetición se publica aquí cuando esté disponible.</p>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( get_the_content() ) : ?>
					<div class="contenido-editor" style="margin-top:40px"><?php the_content(); ?></div>
				<?php endif; ?>

				<?php if ( $programa ) : ?>
					<h2 class="subtitulo">Programa</h2>
					<ol class="programa">
						<?php foreach ( $programa as $b ) : ?>
							<li><span class="programa-hora"><?php echo esc_html( $b[0] ); ?></span><span><?php echo esc_html( $b[1] ); ?></span></li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>

				<?php if ( $combates ) : ?>
					<h2 class="subtitulo">Cartelera</h2>
					<?php
					foreach ( $combates as $c ) {
						cobra_t_combate( $c );
					}
					?>
					<a class="btn btn-texto" href="<?php echo esc_url( get_permalink( $ev ) ); ?>">Ver el evento completo</a>
				<?php endif; ?>

				<?php cobra_t_presenta( $id ); ?>
			</div>

			<aside>
				<div class="caja caja-tx">
					<h3><?php echo 'vivo' === $estado ? '<span class="punto-vivo">En vivo</span>' : 'Dónde verla'; // phpcs:ignore ?></h3>
					<?php if ( cobra_campo( $id, 'enlace' ) ) : ?>
						<a class="btn btn-rojo" href="<?php echo esc_url( cobra_campo( $id, 'enlace' ) ); ?>" target="_blank" rel="noopener">Ver la transmisión</a>
					<?php endif; ?>
					<?php if ( ! cobra_t_botones_canales( '', 'btn-borde', $canales ) && ! cobra_campo( $id, 'enlace' ) ) : ?>
						<p class="texto-secundario" style="margin:0">Los canales se anuncian pronto.</p>
					<?php endif; ?>
				</div>
				<div class="caja">
					<h3>Datos</h3>
					<dl class="datos" style="grid-template-columns:1fr;gap:2px">
						<dt>Fecha</dt><dd style="margin-bottom:12px"><?php echo esc_html( $ts ? ucfirst( wp_date( 'j \d\e F Y · H:i \h\r\s', $ts ) ) : 'Por anunciar' ); ?></dd>
						<?php if ( $ev ) : ?>
							<dt>Evento</dt><dd style="margin-bottom:12px"><a href="<?php echo esc_url( get_permalink( $ev ) ); ?>"><?php echo esc_html( get_the_title( $ev ) ); ?></a></dd>
						<?php endif; ?>
						<?php if ( cobra_campo( $id, 'relato' ) ) : ?>
							<dt>Relato</dt><dd style="margin-bottom:12px"><?php echo esc_html( cobra_campo( $id, 'relato' ) ); ?></dd>
						<?php endif; ?>
						<?php if ( cobra_campo( $id, 'comentarios' ) ) : ?>
							<dt>Comentarios</dt><dd style="margin-bottom:12px"><?php echo esc_html( cobra_campo( $id, 'comentarios' ) ); ?></dd>
						<?php endif; ?>
						<dt>Produce</dt><dd><?php bloginfo( 'name' ); ?></dd>
					</dl>
					<?php if ( 'proxima' === $estado && $ts ) : ?>
						<?php
						$cal = add_query_arg( array(
							'action'  => 'TEMPLATE',
							'text'    => rawurlencode( get_the_title() ),
							'dates'   => gmdate( 'Ymd\THis\Z', $ts ) . '/' . gmdate( 'Ymd\THis\Z', $ts + 3 * HOUR_IN_SECONDS ),
							'details' => rawurlencode( $url ),
						), 'https://calendar.google.com/calendar/render' );
						?>
						<a class="btn btn-borde" href="<?php echo esc_url( $cal ); ?>" target="_blank" rel="noopener">Agregar a mi calendario</a>
					<?php endif; ?>
				</div>
				<div class="caja">
					<h3>Compártela</h3>
					<div class="botones">
						<a class="btn btn-borde" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . $url ) ); ?>" target="_blank" rel="noopener" style="flex:1">WhatsApp</a>
						<a class="btn btn-borde" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ); ?>" target="_blank" rel="noopener" style="flex:1">Facebook</a>
					</div>
				</div>
				<div class="caja">
					<h3><?php echo esc_html( cobra_opcion( 'tx_marcas' ) ); ?></h3>
					<p class="texto-secundario" style="margin:0 0 14px"><?php echo esc_html( cobra_opcion( 'tx_marcas_texto' ) ); ?></p>
					<a class="btn btn-texto" href="<?php echo esc_url( cobra_t_url( 'sponsors' ) ); ?>#formulario">Quiero ser sponsor</a>
				</div>
			</aside>
		</div>
	</section>

	<?php
	$otras = array_filter(
		array_merge( cobra_tx_lista( 'proximas', 4 ), cobra_tx_lista( 'anteriores', 4 ) ),
		function ( $t ) use ( $id ) {
			return (int) $t->ID !== (int) $id;
		}
	);
	$otras = array_slice( $otras, 0, 3 );
	?>
	<?php if ( $otras ) : ?>
		<section class="seccion oscura" aria-labelledby="mas-tx">
			<div class="contenedor">
				<div class="seccion-cabeza">
					<h2 id="mas-tx">Más transmisiones</h2>
					<a class="btn btn-texto" href="<?php echo esc_url( $hub ); ?>">Ver todas</a>
				</div>
				<div class="grilla-videos">
					<?php
					foreach ( $otras as $t ) {
						cobra_t_tarjeta_tx( $t );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
