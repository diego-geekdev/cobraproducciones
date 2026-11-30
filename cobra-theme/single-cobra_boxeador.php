<?php
/** Ficha de boxeador: récord automático, última y próxima pelea, historial y fotos. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$r        = cobra_record( $id );
	$combates = cobra_combates_boxeador( $id );
	$prox     = cobra_proximo_combate( $id );
	$ultima   = null;
	foreach ( $combates as $c ) {
		if ( cobra_campo( $c->ID, 'resultado' ) || ( (int) cobra_campo( $c->ID, 'evento' ) && 'finalizado' === cobra_estado_evento( (int) cobra_campo( $c->ID, 'evento' ) ) ) ) {
			$ultima = $c;
			break;
		}
	}
	$peso  = get_the_terms( $id, 'cobra_peso' );
	$fotos = cobra_t_fotos_album( (int) cobra_campo( $id, 'album' ) );
	$nom   = explode( ' ', get_the_title(), 2 );
	?>
	<section style="border-bottom:1px solid var(--linea)">
		<div class="contenedor">
			<div style="padding-top:28px"><?php cobra_t_migas( array( get_post_type_archive_link( 'cobra_boxeador' ) => 'Boxeadores' ) ); ?></div>
			<div class="boxeador-cabeza">
				<div class="retrato<?php echo has_post_thumbnail() ? '' : ' foto-pendiente'; ?>"><?php the_post_thumbnail( 'cobra-retrato', array( 'alt' => get_the_title() ) ); ?></div>
				<div>
					<h1><?php echo esc_html( $nom[0] ); ?><?php echo isset( $nom[1] ) ? '<br>' . esc_html( $nom[1] ) : ''; ?></h1>
					<p class="apodo"><?php echo esc_html( cobra_campo( $id, 'apodo' ) ? '“' . cobra_campo( $id, 'apodo' ) . '”' : '' ); ?></p>
					<div class="record-grande" aria-label="Récord profesional">
						<div class="g"><strong><?php echo $r['hay'] ? (int) $r['g'] : '–'; ?></strong><span>Ganadas</span></div>
						<div><strong><?php echo $r['hay'] ? (int) $r['p'] : '–'; ?></strong><span>Perdidas</span></div>
						<div><strong><?php echo $r['hay'] ? (int) $r['e'] : '–'; ?></strong><span>Empates</span></div>
						<div><strong><?php echo $r['hay'] ? (int) $r['ko'] : '–'; ?></strong><span>Por KO</span></div>
					</div>
					<div class="botones">
						<?php if ( $prox ) : ?>
							<a class="btn btn-rojo" href="<?php echo esc_url( get_permalink( (int) cobra_campo( $prox->ID, 'evento' ) ) ); ?>">Ver su próxima pelea</a>
						<?php else : ?>
							<a class="btn btn-rojo" href="<?php echo esc_url( get_post_type_archive_link( 'cobra_evento' ) ); ?>">Ver eventos</a>
						<?php endif; ?>
						<?php if ( cobra_campo( $id, 'instagram' ) ) : ?>
							<a class="btn btn-borde" href="<?php echo esc_url( cobra_campo( $id, 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="seccion" style="padding-top:clamp(40px,6vw,72px)">
		<div class="contenedor ficha-grid">
			<div class="ficha-texto">
				<?php if ( $prox ) : ?>
					<h2 class="subtitulo" style="margin-top:0">Próxima pelea</h2>
					<?php cobra_t_combate( $prox, true ); ?>
				<?php endif; ?>
				<?php if ( $ultima ) : ?>
					<h2 class="subtitulo"<?php echo $prox ? '' : ' style="margin-top:0"'; ?>>Última pelea</h2>
					<?php cobra_t_combate( $ultima, true ); ?>
				<?php endif; ?>

				<h2 class="subtitulo"<?php echo ( $prox || $ultima ) ? '' : ' style="margin-top:0"'; ?>>Biografía</h2>
				<?php if ( get_the_content() ) : ?>
					<div class="contenido-editor"><?php the_content(); ?></div>
				<?php else : ?>
					<p class="pendiente">Biografía por publicar.</p>
				<?php endif; ?>

				<?php
				$con_res = array_filter( $combates, function ( $c ) {
					return (bool) cobra_campo( $c->ID, 'resultado' );
				} );
				?>
				<?php if ( $con_res ) : ?>
					<h2 class="subtitulo">Historial de combates</h2>
					<div class="tabla-scroll">
						<table class="historial">
							<thead><tr><th>Resultado</th><th>Rival</th><th>Evento</th><th>Fecha</th><th>Método</th></tr></thead>
							<tbody>
							<?php foreach ( $con_res as $c ) : ?>
								<?php
								$res   = cobra_resultado_para( $c->ID, $id );
								$lado  = (int) cobra_campo( $c->ID, 'boxeador_a' ) === $id ? 'b' : 'a';
								$rival = cobra_esquina( $c->ID, $lado );
								$ev    = (int) cobra_campo( $c->ID, 'evento' );
								$letra = array( 'g' => 'G', 'p' => 'P', 'e' => 'E', 'nc' => 'SD' );
								$met   = trim( cobra_campo( $c->ID, 'metodo' ) . ( cobra_campo( $c->ID, 'round_fin' ) ? ', round ' . cobra_campo( $c->ID, 'round_fin' ) : '' ), ', ' );
								?>
								<tr>
									<td><span class="resultado <?php echo esc_attr( $res ); ?>"><?php echo esc_html( $letra[ $res ] ?? '—' ); ?></span></td>
									<td><?php echo $rival['url'] ? '<a href="' . esc_url( $rival['url'] ) . '">' . esc_html( $rival['nombre'] ) . '</a>' : esc_html( $rival['nombre'] ); ?></td>
									<td><?php echo $ev ? '<a href="' . esc_url( get_permalink( $ev ) ) . '">' . esc_html( get_the_title( $ev ) ) . '</a>' : '—'; ?></td>
									<td><?php echo esc_html( $ev ? cobra_fecha_evento( $ev, false, false ) : '—' ); ?></td>
									<td><?php echo esc_html( $met ? $met : '—' ); ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>

				<?php if ( $fotos ) : ?>
					<h2 class="subtitulo">Fotos</h2>
					<?php cobra_t_galeria( $fotos, get_the_title() ); ?>
				<?php endif; ?>
			</div>

			<aside>
				<div class="caja">
					<h3>Ficha</h3>
					<table class="medidas">
						<?php
						$ficha = array(
							'Récord'    => $r['texto'],
							'Categoría' => $peso && ! is_wp_error( $peso ) ? $peso[0]->name : '',
							'País'      => cobra_campo( $id, 'pais' ),
							'Ciudad'    => cobra_campo( $id, 'ciudad' ),
							'Guardia'   => cobra_campo( $id, 'guardia' ),
						);
						foreach ( $ficha as $k => $v ) {
							echo '<tr><th>' . esc_html( $k ) . '</th><td' . ( $v ? '' : ' class="pendiente"' ) . '>' . esc_html( $v ? $v : 'Por confirmar' ) . '</td></tr>';
						}
						$tit = cobra_campo( $id, 'titulos' );
						if ( $tit ) {
							echo '<tr><th>Títulos</th><td>' . nl2br( esc_html( $tit ) ) . '</td></tr>';
						}
						?>
					</table>
				</div>
				<div class="caja">
					<h3>¿Quieres contactar a su equipo?</h3>
					<p class="texto-secundario" style="margin:0 0 14px">Para combates, prensa o auspicios.</p>
					<a class="btn btn-rojo" href="<?php echo esc_url( add_query_arg( 'motivo', rawurlencode( 'Manager o entrenador' ), home_url( '/' ) ) . '#contacto' ); ?>">Contactar</a>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
