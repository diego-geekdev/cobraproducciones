<?php
/**
 * Piezas de plantilla reutilizables (mismo marcado que el prototipo v4).
 */
defined( 'ABSPATH' ) || exit;

function cobra_t_activo() {
	return function_exists( 'cobra_eventos' );
}

function cobra_t_img( $archivo ) {
	return get_template_directory_uri() . '/assets/img/' . $archivo;
}

function cobra_t_ajuste( $k, $d = '' ) {
	return function_exists( 'cobra_ajuste' ) ? cobra_ajuste( $k, $d ) : $d;
}

/** Enlace a una sección de la portada (#ancla) desde cualquier página. */
function cobra_t_ancla( $ancla ) {
	return is_front_page() ? '#' . $ancla : home_url( '/#' . $ancla );
}

/** Páginas propias del sitio: slug → título, plantilla y texto inicial. */
function cobra_t_paginas() {
	return array(
		'nosotros'      => array( 'Nosotros', 'templates/nosotros.php' ),
		'transmisiones' => array( 'Transmisiones', 'templates/transmisiones.php' ),
		'clinicas'      => array( 'Clínicas', 'templates/clinicas.php' ),
		'sponsors' => array( 'Sponsors', 'templates/sponsors.php' ),
		'prensa'   => array( 'Prensa', 'templates/prensa.php' ),
		'noticias' => array( 'Noticias', '' ),
		'contacto' => array( 'Contacto', 'templates/contacto.php' ),
	);
}

/**
 * URL de cada destino del sitio. Usa la página si existe; si no, la sección de la portada.
 * Claves: eventos, boxeadores, galeria, noticias, proximo y las de cobra_t_paginas().
 */
function cobra_t_url( $clave ) {
	static $cache = array();
	if ( isset( $cache[ $clave ] ) ) {
		return $cache[ $clave ];
	}
	$url = '';
	if ( 'eventos' === $clave || 'boxeadores' === $clave || 'galeria' === $clave ) {
		$tipo = array( 'eventos' => 'cobra_evento', 'boxeadores' => 'cobra_boxeador', 'galeria' => 'cobra_album' )[ $clave ];
		$url  = post_type_exists( $tipo ) ? get_post_type_archive_link( $tipo ) : '';
	} elseif ( 'proximo' === $clave ) {
		$e   = function_exists( 'cobra_evento_destacado' ) ? cobra_evento_destacado() : null;
		$url = $e ? get_permalink( $e ) : cobra_t_url( 'eventos' );
	} elseif ( 'noticias' === $clave && get_option( 'page_for_posts' ) ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
	} else {
		$pag = get_page_by_path( $clave );
		$url = ( $pag && 'publish' === $pag->post_status ) ? get_permalink( $pag ) : '';
	}
	if ( ! $url ) {
		$url = cobra_t_ancla( $clave );
	}
	return $cache[ $clave ] = $url; // phpcs:ignore
}

/** Enlace al formulario de contacto con el motivo ya elegido. */
function cobra_t_contacto_url( $motivo = '' ) {
	$base = cobra_t_url( 'contacto' );
	$hash = '';
	if ( false !== strpos( $base, '#' ) ) {
		list( $base, $hash ) = explode( '#', $base, 2 );
	}
	$url = $motivo ? add_query_arg( 'motivo', rawurlencode( $motivo ), $base ) : $base;
	return $url . '#' . ( $hash ? $hash : 'formulario' );
}

/** ¿Estamos en esta sección? (para marcar el menú). */
function cobra_t_actual( $clave ) {
	switch ( $clave ) {
		case 'eventos':
			return is_post_type_archive( 'cobra_evento' ) || is_singular( 'cobra_evento' );
		case 'boxeadores':
			return is_post_type_archive( 'cobra_boxeador' ) || is_singular( 'cobra_boxeador' );
		case 'clinicas':
			return is_page( 'clinicas' ) || is_singular( 'cobra_clinica' );
		case 'transmisiones':
			return is_page( 'transmisiones' ) || is_singular( 'cobra_transmision' );
		case 'prensa':
			return is_page( 'prensa' ) || is_home() || is_singular( 'post' ) || is_category() || is_post_type_archive( 'cobra_album' ) || is_singular( 'cobra_album' ) || is_tax( 'cobra_tipo_album' );
		default:
			return is_page( $clave );
	}
}

function cobra_t_logo() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		echo wp_get_attachment_image( $id, 'full', false, array( 'alt' => get_bloginfo( 'name' ), 'data-alternativo' => get_bloginfo( 'name' ) ) );
	} else {
		echo '<img src="' . esc_url( cobra_t_img( 'logo-negativo.png' ) ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" data-alternativo="' . esc_attr( get_bloginfo( 'name' ) ) . '" width="230" height="46">';
	}
}

/** Menú principal: el de Apariencia › Menús o, si no hay, las secciones del sitio. */
function cobra_t_menu_items() {
	return array(
		'eventos'       => 'Eventos',
		'transmisiones' => 'Transmisiones',
		'clinicas'      => 'Clínicas',
		'sponsors'      => 'Sponsors',
		'prensa'        => 'Prensa',
		'nosotros'      => 'Nosotros',
	);
}

function cobra_t_menu() {
	$cta = '<li class="nav-cta-item"><a class="nav-cta" href="' . esc_url( cobra_t_url( 'contacto' ) ) . '"' . ( cobra_t_actual( 'contacto' ) ? ' aria-current="page"' : '' ) . '>Contacto</a></li>';
	if ( has_nav_menu( 'principal' ) ) {
		wp_nav_menu( array( 'theme_location' => 'principal', 'container' => false, 'depth' => 1, 'items_wrap' => '<ul>%3$s' . $cta . '</ul>' ) );
		return;
	}
	echo '<ul>';
	foreach ( cobra_t_menu_items() as $k => $t ) {
		$vivo = 'transmisiones' === $k && cobra_t_en_vivo();
		echo '<li><a href="' . esc_url( cobra_t_url( $k ) ) . '"' . ( cobra_t_actual( $k ) ? ' aria-current="page"' : '' ) . ( $vivo ? ' class="nav-vivo"' : '' ) . '>' . esc_html( $t ) . ( $vivo ? ' <span class="punto-vivo">En vivo</span>' : '' ) . '</a></li>';
	}
	echo $cta . '</ul>'; // phpcs:ignore
}

function cobra_t_redes() {
	$r = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ) as $k => $t ) {
		$u = cobra_t_ajuste( $k, 'instagram' === $k ? 'https://www.instagram.com/cobra_producciones_/' : '' );
		if ( $u ) {
			$r[ $t ] = $u;
		}
	}
	foreach ( cobra_t_canales() as $k => $c ) {
		if ( ! isset( $r[ $c[0] ] ) ) {
			$r[ $c[0] ] = $c[1];
		}
	}
	return $r;
}

function cobra_t_whatsapp( $texto = '' ) {
	return function_exists( 'cobra_whatsapp_url' ) ? cobra_whatsapp_url( $texto ) : '';
}

function cobra_t_estado( $estado ) {
	$clase = array( 'finalizado' => 'estado-finalizado', 'confirmado' => 'estado-confirmado', 'suspendido' => 'estado-ejemplo' );
	$c     = isset( $clase[ $estado ] ) ? $clase[ $estado ] : 'estado-proximamente';
	echo '<span class="estado ' . esc_attr( $c ) . '">' . esc_html( cobra_estado_texto( $estado ) ) . '</span>';
}

/** Afiche del evento o el símbolo con texto de "por publicar". */
function cobra_t_afiche( $evento_id, $pendiente = 'Afiche por publicar', $extra = '' ) {
	if ( has_post_thumbnail( $evento_id ) ) {
		echo '<div class="afiche"' . $extra . '>' . get_the_post_thumbnail( $evento_id, 'cobra-afiche', array( 'alt' => 'Afiche de ' . get_the_title( $evento_id ), 'loading' => 'lazy' ) ) . '</div>'; // phpcs:ignore
	} else {
		echo '<div class="afiche afiche-pendiente"' . $extra . '><img src="' . esc_url( cobra_t_img( 'simbolo-rojo.png' ) ) . '" alt=""><span>' . esc_html( $pendiente ) . '</span></div>'; // phpcs:ignore
	}
}

function cobra_t_tarjeta_evento( $e ) {
	$estado = cobra_estado_evento( $e->ID );
	$fin    = 'finalizado' === $estado;
	$lugar  = trim( cobra_campo( $e->ID, 'lugar' ) . ( cobra_campo( $e->ID, 'lugar' ) && cobra_campo( $e->ID, 'ciudad' ) && false === strpos( cobra_campo( $e->ID, 'lugar' ), cobra_campo( $e->ID, 'ciudad' ) ) ? ', ' . cobra_campo( $e->ID, 'ciudad' ) : '' ) );
	echo '<a class="tarjeta-evento" href="' . esc_url( get_permalink( $e ) ) . '">';
	cobra_t_afiche( $e->ID );
	echo '<div class="cuerpo">';
	cobra_t_estado( $estado );
	echo '<h3>' . esc_html( get_the_title( $e ) ) . '</h3>';
	echo '<span class="fecha">' . esc_html( cobra_fecha_evento( $e->ID, false, false ) ) . '</span>';
	echo '<span class="lugar">' . esc_html( $lugar ? $lugar : cobra_campo( $e->ID, 'ciudad', 'Santiago' ) ) . '</span>';
	echo '<span class="ver">' . ( $fin ? 'Resultados y fotos' : 'Ver evento' ) . '</span>';
	echo '</div></a>';
}

/** Un combate. $con_evento muestra el evento y la fecha (para fichas de boxeador). */
function cobra_t_combate( $c, $con_evento = false, $estilo = '' ) {
	$a   = cobra_esquina( $c->ID, 'a' );
	$b   = cobra_esquina( $c->ID, 'b' );
	$res = cobra_campo( $c->ID, 'resultado' );
	$pen = ! $a['id'] && ! $b['id'] && in_array( $a['nombre'], array( 'Por confirmar', 'Por anunciar' ), true );
	echo '<div class="combate' . ( $pen ? ' combate-pendiente' : '' ) . '"' . ( $estilo ? ' style="' . esc_attr( $estilo ) . '"' : '' ) . '>';
	foreach ( array( 'a' => $a, 'b' => $b ) as $l => $e ) {
		$gana   = ( 'gana_' . $l ) === $res;
		$nombre = esc_html( $e['nombre'] );
		if ( $e['url'] ) {
			$nombre = '<a href="' . esc_url( $e['url'] ) . '" style="text-decoration:none">' . $nombre . '</a>';
		}
		echo '<div class="esquina esquina-' . $l . '"><span class="nombre' . ( $gana ? ' ganador' : '' ) . '">' . $nombre . '</span><span class="record">' . esc_html( $e['record'] ) . '</span></div>'; // phpcs:ignore
		if ( 'a' === $l ) {
			echo '<span class="vs" aria-label="contra">vs</span>';
		}
	}
	$meta = array();
	$tit  = cobra_campo( $c->ID, 'titulo' );
	$meta[] = '<span class="principal">' . esc_html( cobra_tipo_combate_texto( $c->ID ) . ( $tit ? ' · Título de ' . $tit : '' ) ) . '</span>';
	if ( $con_evento ) {
		$ev = (int) cobra_campo( $c->ID, 'evento' );
		if ( $ev ) {
			$meta[] = '<span><a href="' . esc_url( get_permalink( $ev ) ) . '">' . esc_html( get_the_title( $ev ) ) . '</a></span>';
			$meta[] = '<span>' . esc_html( cobra_fecha_evento( $ev, false, false ) ) . '</span>';
			if ( cobra_campo( $ev, 'lugar' ) ) {
				$meta[] = '<span>' . esc_html( cobra_campo( $ev, 'lugar' ) ) . '</span>';
			}
		}
	}
	if ( cobra_campo( $c->ID, 'rounds' ) ) {
		$meta[] = '<span>' . (int) cobra_campo( $c->ID, 'rounds' ) . ' rounds</span>';
	}
	$terms = get_the_terms( $c->ID, 'cobra_peso' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$meta[] = '<span>' . esc_html( $terms[0]->name ) . '</span>';
	}
	$rt = cobra_resultado_texto( $c->ID );
	if ( $rt ) {
		$meta[] = '<span class="ganador">' . esc_html( $rt ) . '</span>';
	} elseif ( ! $con_evento ) {
		$ev     = (int) cobra_campo( $c->ID, 'evento' );
		$meta[] = '<span>' . ( $ev && 'finalizado' === cobra_estado_evento( $ev ) ? 'Resultado por cargar' : 'Categoría y rounds por confirmar' ) . '</span>';
	}
	echo '<div class="combate-meta">' . implode( '', $meta ) . '</div></div>'; // phpcs:ignore
}

function cobra_t_tarjeta_boxeador( $b ) {
	$t   = get_the_terms( $b->ID, 'cobra_peso' );
	$cat = $t && ! is_wp_error( $t ) ? $t[0]->name : 'Categoría por confirmar';
	$ap  = cobra_campo( $b->ID, 'apodo' );
	echo '<a class="tarjeta-boxeador" href="' . esc_url( get_permalink( $b ) ) . '"><div class="foto' . ( has_post_thumbnail( $b ) ? '' : ' foto-pendiente' ) . '">';
	if ( has_post_thumbnail( $b ) ) {
		echo get_the_post_thumbnail( $b, 'cobra-retrato', array( 'alt' => get_the_title( $b ), 'loading' => 'lazy' ) );
	}
	echo '<span class="categoria">' . esc_html( $cat ) . '</span></div>';
	echo '<h3>' . esc_html( get_the_title( $b ) ) . '</h3>';
	echo '<span class="apodo">' . esc_html( $ap ? '“' . $ap . '”' : 'Ver ficha y récord' ) . '</span></a>';
}

function cobra_t_noticia( $p ) {
	$cats = get_the_category( $p->ID );
	echo '<a class="noticia" href="' . esc_url( get_permalink( $p ) ) . '">';
	echo '<div class="noticia-foto">' . ( has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'cobra-noticia', array( 'alt' => '', 'loading' => 'lazy' ) ) : '<img src="' . esc_url( cobra_t_img( 'hero.jpg' ) ) . '" alt="" loading="lazy">' ) . '</div>';
	echo '<div class="noticia-meta">' . ( $cats ? '<span class="categoria-noticia">' . esc_html( $cats[0]->name ) . '</span>' : '' ) . '<time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'j M Y', $p ) ) . '</time></div>';
	echo '<h3>' . esc_html( get_the_title( $p ) ) . '</h3>';
	echo '<p>' . esc_html( get_the_excerpt( $p ) ) . '</p></a>';
}

/** Galería con visor (los botones abren .visor). */
function cobra_t_galeria( $ids, $alt = 'Foto' ) {
	$ids = array_filter( array_map( 'intval', is_array( $ids ) ? $ids : explode( ',', (string) $ids ) ) );
	if ( ! $ids ) {
		return false;
	}
	echo '<div class="galeria">';
	foreach ( $ids as $id ) {
		$grande = wp_get_attachment_image_url( $id, 'large' );
		$a      = get_post_meta( $id, '_wp_attachment_image_alt', true );
		echo '<button type="button" data-grande="' . esc_url( $grande ) . '">' . wp_get_attachment_image( $id, 'cobra-foto', false, array( 'alt' => $a ? $a : $alt, 'loading' => 'lazy' ) ) . '</button>';
	}
	echo '</div>';
	return true;
}

/** Fotos de un álbum. */
function cobra_t_fotos_album( $album_id ) {
	return $album_id ? array_filter( array_map( 'intval', explode( ',', (string) cobra_campo( $album_id, 'fotos' ) ) ) ) : array();
}

/** Carrusel de sponsors (logos o nombres). */
function cobra_t_carrusel( $sponsors, $etiqueta = 'Sponsors de Cobra Producciones' ) {
	if ( ! $sponsors ) {
		return;
	}
	$items = '';
	foreach ( $sponsors as $s ) {
		$s   = get_post( $s );
		if ( ! $s ) {
			continue;
		}
		$url = cobra_campo( $s->ID, 'url' );
		$in  = has_post_thumbnail( $s ) ? get_the_post_thumbnail( $s, 'medium', array( 'alt' => get_the_title( $s ), 'loading' => 'lazy' ) ) : esc_html( get_the_title( $s ) );
		$items .= '<li>' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . $in . '</a>' : $in ) . '</li>';
	}
	echo '<div class="carrusel-bloque" data-carrusel><div class="carrusel-sponsors"><div class="carrusel-pista">';
	echo '<ul class="carrusel-lista" aria-label="' . esc_attr( $etiqueta ) . '">' . $items . '</ul>'; // phpcs:ignore
	echo '<ul class="carrusel-lista" aria-hidden="true">' . str_replace( '<a ', '<a tabindex="-1" ', $items ) . '</ul>'; // phpcs:ignore
	echo '</div></div><button type="button" class="carrusel-pausa" aria-pressed="false" data-carrusel-pausa>Pausar</button></div>';
}

/** Cuenta regresiva en vivo o, sin fecha, el recuadro en espera. */
function cobra_t_cuenta( $evento_id ) {
	cobra_t_cuenta_iso( $evento_id ? cobra_fecha_iso( $evento_id ) : '' );
}

function cobra_t_cuenta_iso( $iso, $nota = 'Cuando Cobra publique la fecha, aquí corre una cuenta regresiva en vivo.', $fin = '' ) {
	if ( $iso && strtotime( $iso ) > time() ) {
		echo '<div class="cuenta" data-cuenta="' . esc_attr( $iso ) . '"' . ( $fin ? ' data-fin="' . esc_attr( $fin ) . '"' : '' ) . ' role="timer" aria-label="Cuenta regresiva">';
		echo '<div><strong data-d>–</strong><span>días</span></div><div><strong data-h>–</strong><span>horas</span></div><div><strong data-m>–</strong><span>min</span></div><div><strong data-s>–</strong><span>seg</span></div></div>';
	} else {
		echo '<div class="cuenta cuenta-espera" role="note"><div><strong>–</strong><span>días</span></div><div><strong>–</strong><span>horas</span></div><div><strong>–</strong><span>min</span></div><div><strong>–</strong><span>seg</span></div>';
		echo '<p class="cuenta-nota">' . esc_html( $nota ) . '</p></div>';
	}
}

/** Visor de fotos (una vez por página, en el pie). */
function cobra_t_visor() {
	echo '<div class="visor" role="dialog" aria-modal="true" aria-label="Foto ampliada"><img src="" alt=""><button class="cerrar" aria-label="Cerrar">✕</button><button class="ant" aria-label="Foto anterior">‹</button><button class="sig" aria-label="Foto siguiente">›</button><p class="contador"></p></div>';
}

function cobra_t_form_contacto( $motivo = '' ) {
	$motivos = array( 'Soy boxeador', 'Manager o entrenador', 'Quiero ser sponsor', 'Medio de comunicación', 'Organización deportiva', 'Club o gimnasio', 'Solicitud de clínica', 'Evento', 'Otro' );
	$pre     = $motivo ? $motivo : ( isset( $_GET['motivo'] ) ? sanitize_text_field( wp_unslash( $_GET['motivo'] ) ) : '' ); // phpcs:ignore
	?>
	<form class="formulario" id="form-contacto" novalidate data-cobra-form data-endpoint="<?php echo cobra_t_activo() ? esc_url( rest_url( 'cobra/v1/enviar' ) ) : ''; ?>">
		<?php cobra_t_activo() && cobra_form_ocultos( 'contacto' ); ?>
		<div class="campo"><label for="f-nombre">Nombre</label><input id="f-nombre" name="nombre" autocomplete="name" required><p class="error">Escribe tu nombre.</p></div>
		<div class="campo"><label for="f-org">Organización o empresa</label><input id="f-org" name="organizacion" autocomplete="organization"></div>
		<div class="campo"><label for="f-correo">Correo</label><input id="f-correo" name="correo" type="email" autocomplete="email" required><p class="error">Escribe un correo válido.</p></div>
		<div class="campo"><label for="f-tel">Teléfono</label><input id="f-tel" name="telefono" type="tel" autocomplete="tel" placeholder="+56 9 1234 5678"></div>
		<div class="campo ancho"><label for="f-motivo">Motivo de contacto</label>
			<select id="f-motivo" name="motivo" required>
				<option value="">Elige una opción</option>
				<?php foreach ( $motivos as $m ) : ?>
					<option <?php selected( $pre, $m ); ?>><?php echo esc_html( $m ); ?></option>
				<?php endforeach; ?>
			</select><p class="error">Elige un motivo.</p></div>
		<div class="campo ancho"><label for="f-msj">Mensaje</label><textarea id="f-msj" name="mensaje" required></textarea><p class="error">Cuéntanos en qué te podemos ayudar.</p></div>
		<div class="ancho"><button class="btn btn-rojo" type="submit">Enviar mensaje</button></div>
		<div class="form-ok" role="status" aria-live="polite"></div>
	</form>
	<?php
}

function cobra_t_form_clinica() {
	$modalidades = cobra_t_activo() ? wp_list_pluck( cobra_terminos( 'cobra_modalidad' ), 'name' ) : array( 'Clínica grupal', 'Taller', 'Charla', 'Sesión especial' );
	$temas       = cobra_t_activo() ? wp_list_pluck( cobra_terminos( 'cobra_tema' ), 'name' ) : array();
	?>
	<form class="formulario form-claro" id="solicitar-clinica" novalidate data-cobra-form data-endpoint="<?php echo cobra_t_activo() ? esc_url( rest_url( 'cobra/v1/enviar' ) ) : ''; ?>">
		<?php cobra_t_activo() && cobra_form_ocultos( 'clinica' ); ?>
		<div class="ancho">
			<h3 class="form-titulo">¿Quieres una clínica en tu gimnasio, club o federación?</h3>
			<p class="texto-secundario" style="margin:6px 0 0">Cuéntanos sobre tu organización y te enviamos una propuesta.</p>
		</div>
		<div class="campo"><label for="c-nombre">Nombre</label><input id="c-nombre" name="nombre" autocomplete="name" required><p class="error">Escribe tu nombre.</p></div>
		<div class="campo"><label for="c-org">Organización</label><input id="c-org" name="organizacion" autocomplete="organization" required><p class="error">Indica tu club, gimnasio u organización.</p></div>
		<div class="campo"><label for="c-cargo">Cargo</label><input id="c-cargo" name="cargo" placeholder="Entrenador, presidente, coordinador…"></div>
		<div class="campo"><label for="c-ciudad">Ciudad</label><input id="c-ciudad" name="ciudad" autocomplete="address-level2" required><p class="error">Indica la ciudad.</p></div>
		<div class="campo"><label for="c-correo">Correo</label><input id="c-correo" name="correo" type="email" autocomplete="email" required><p class="error">Escribe un correo válido.</p></div>
		<div class="campo"><label for="c-tel">Teléfono</label><input id="c-tel" name="telefono" type="tel" autocomplete="tel" placeholder="+56 9 1234 5678"></div>
		<div class="campo"><label for="c-modalidad">Modalidad</label>
			<select id="c-modalidad" name="modalidad">
				<?php foreach ( $modalidades as $m ) : ?>
					<option><?php echo esc_html( $m ); ?></option>
				<?php endforeach; ?>
				<option>No lo sé todavía</option>
			</select></div>
		<div class="campo"><label for="c-participantes">Participantes aproximados</label><input id="c-participantes" name="participantes" type="number" min="1" inputmode="numeric" placeholder="20"></div>
		<div class="campo"><label for="c-tema">Tema de interés</label>
			<select id="c-tema" name="tema" required>
				<option value="">Elige un tema</option>
				<?php foreach ( $temas as $t ) : ?>
					<option><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
				<option>Otro tema</option>
			</select><p class="error">Elige un tema.</p></div>
		<div class="campo"><label for="c-fecha">Fecha tentativa</label><input id="c-fecha" name="fecha" type="date"></div>
		<div class="campo ancho"><label for="c-msj">Mensaje</label><textarea id="c-msj" name="mensaje" placeholder="Objetivos, nivel de los deportistas, horarios posibles…"></textarea></div>
		<div class="ancho"><button class="btn btn-rojo" type="submit">Solicitar clínica</button></div>
		<div class="form-ok" role="status" aria-live="polite"></div>
	</form>
	<?php
}

/** Migas de pan simples. */
function cobra_t_migas( $intermedio = array() ) {
	echo '<nav class="migas" aria-label="Migas de pan"><a href="' . esc_url( home_url( '/' ) ) . '">Inicio</a>';
	foreach ( $intermedio as $url => $t ) {
		echo ' / <a href="' . esc_url( $url ) . '">' . esc_html( $t ) . '</a>';
	}
	echo ' / ' . esc_html( get_the_title() ) . '</nav>';
}

/** Texto con *énfasis* → <em>. */
function cobra_t_enfasis( $t ) {
	return preg_replace( '/\*(.+?)\*/', '<em>$1</em>', esc_html( $t ) );
}

/* -------------------------------------------------------------------------
 * Transmisiones (datos en Cobra › Transmisiones, plugin Cobra Core).
 * ---------------------------------------------------------------------- */

function cobra_t_en_vivo() {
	return function_exists( 'cobra_tx_en_vivo' ) && cobra_tx_en_vivo();
}

function cobra_t_canales() {
	return function_exists( 'cobra_tx_canales' ) ? cobra_tx_canales() : array();
}

/** Botones a los canales. $prefijo: "Sigue a Cobra en" / "Ver en". */
function cobra_t_botones_canales( $prefijo = '', $clase = 'btn-borde', $canales = null ) {
	$c = null === $canales ? cobra_t_canales() : $canales;
	if ( ! $c ) {
		return false;
	}
	echo '<div class="botones tx-canales">';
	foreach ( $c as $k => $x ) {
		echo '<a class="btn ' . esc_attr( $clase ) . ' canal canal-' . esc_attr( $k ) . '" href="' . esc_url( $x[1] ) . '" target="_blank" rel="noopener"><span class="canal-punto" aria-hidden="true"></span>' . esc_html( trim( $prefijo . ' ' . $x[0] ) ) . '</a>';
	}
	echo '</div>';
	return true;
}

/** Reproductor en vivo con selector de plataforma (si hay más de una). */
function cobra_t_reproductor( $tx = 0 ) {
	$r = function_exists( 'cobra_tx_reproductores' ) ? cobra_tx_reproductores( $tx ) : array();
	if ( ! $r ) {
		echo '<div class="reproductor reproductor-vacio"><p>La transmisión está por comenzar.</p></div>';
		return;
	}
	$primero = reset( $r );
	wp_enqueue_script( 'cobra-transmisiones', get_template_directory_uri() . '/assets/js/transmisiones.js', array(), COBRA_TEMA_VERSION, true );
	echo '<div class="reproductor" data-reproductor>';
	echo '<div class="reproductor-marco"><iframe src="' . esc_url( $primero[1] ) . '" title="Transmisión en vivo de Cobra Producciones" allow="autoplay; fullscreen; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
	if ( count( $r ) > 1 ) {
		echo '<div class="reproductor-plataformas" role="group" aria-label="Elegir plataforma">';
		$i = 0;
		foreach ( $r as $k => $x ) {
			echo '<button type="button" class="canal-' . esc_attr( $k ) . '" data-src="' . esc_url( $x[1] ) . '" aria-pressed="' . ( 0 === $i++ ? 'true' : 'false' ) . '"><span class="canal-punto" aria-hidden="true"></span>' . esc_html( $x[0] ) . '</button>';
		}
		echo '</div>';
	}
	$enlaces = array();
	foreach ( cobra_t_canales() as $k => $x ) {
		$enlaces[] = '<a href="' . esc_url( $x[1] ) . '" target="_blank" rel="noopener">' . esc_html( $x[0] ) . '</a>';
	}
	if ( $enlaces ) {
		echo '<p class="abrir-app">¿Prefieres la app? Ábrelo en ' . implode( ' · ', $enlaces ) . '</p>'; // phpcs:ignore
	}
	echo '</div>';
}

/** Logos de las marcas que presentan la transmisión. */
function cobra_t_presenta( $tx = 0 ) {
	$ids = function_exists( 'cobra_tx_presenta_ids' ) ? cobra_tx_presenta_ids( $tx ) : array();
	if ( ! $ids ) {
		return;
	}
	echo '<div class="presenta"><p class="presenta-titulo">Presentado por</p>';
	cobra_t_carrusel( $ids, 'Marcas que presentan la transmisión' );
	echo '</div>';
}

/** Tarjeta de la próxima transmisión. */
function cobra_t_proxima_tx( $p ) {
	echo '<div class="proxima-tx">';
	echo '<p class="antetitulo">Próxima transmisión</p>';
	echo '<h3>' . esc_html( $p['titulo'] ) . '</h3>';
	if ( $p['ts'] ) {
		echo '<p class="proxima-fecha">' . esc_html( ucfirst( wp_date( 'l j \d\e F · H:i \h\r\s', $p['ts'] ) ) ) . '</p>';
	} else {
		echo '<p class="proxima-fecha">Fecha por anunciar</p>';
	}
	if ( $p['texto'] ) {
		echo '<p class="texto-secundario">' . esc_html( $p['texto'] ) . '</p>';
	}
	if ( $p['url'] ) {
		echo '<a class="btn btn-texto" href="' . esc_url( $p['url'] ) . '">' . ( ! empty( $p['id'] ) ? 'Ver la transmisión' : 'Ver el evento' ) . '</a>';
	}
	echo '</div>';
}

/** Imagen de una transmisión: la destacada, la miniatura de su video o el afiche del evento. */
function cobra_t_imagen_tx( $tx ) {
	if ( has_post_thumbnail( $tx ) ) {
		return get_the_post_thumbnail( $tx, 'large', array( 'alt' => '', 'loading' => 'lazy' ) );
	}
	$yt = function_exists( 'cobra_tx_repeticion' ) ? cobra_tx_repeticion( $tx ) : '';
	if ( $yt ) {
		return '<img src="' . esc_url( 'https://i.ytimg.com/vi/' . $yt . '/hqdefault.jpg' ) . '" alt="" loading="lazy" width="480" height="360">';
	}
	$ev = (int) cobra_campo( $tx, 'evento' );
	if ( $ev && has_post_thumbnail( $ev ) ) {
		return get_the_post_thumbnail( $ev, 'large', array( 'alt' => '', 'loading' => 'lazy' ) );
	}
	return '<img class="tx-sin-foto" src="' . esc_url( cobra_t_img( 'simbolo-rojo.png' ) ) . '" alt="">';
}

/** Sello de estado de una transmisión. */
function cobra_t_estado_tx( $estado ) {
	if ( 'vivo' === $estado ) {
		echo '<span class="punto-vivo">En vivo</span>';
		return;
	}
	echo '<span class="estado ' . ( 'proxima' === $estado ? 'estado-confirmado' : 'estado-finalizado' ) . '">' . ( 'proxima' === $estado ? 'Próxima' : 'Finalizada' ) . '</span>';
}

/** Tarjeta de una transmisión (listados). */
function cobra_t_tarjeta_tx( $tx ) {
	$estado = cobra_tx_estado( $tx->ID );
	$ts     = cobra_tx_ts( $tx->ID );
	$rep    = 'finalizada' === $estado && cobra_tx_repeticion( $tx->ID );
	echo '<a class="tarjeta-tx" href="' . esc_url( get_permalink( $tx ) ) . '">';
	echo '<span class="video-foto">' . cobra_t_imagen_tx( $tx->ID ) . ( $rep || 'vivo' === $estado ? '<span class="video-play" aria-hidden="true"></span>' : '' ) . '</span>'; // phpcs:ignore
	echo '<span class="tarjeta-tx-cuerpo">';
	cobra_t_estado_tx( $estado );
	echo '<span class="video-titulo">' . esc_html( get_the_title( $tx ) ) . '</span>';
	echo '<span class="fecha">' . esc_html( $ts ? ucfirst( wp_date( 'j \d\e F Y · H:i', $ts ) ) : 'Fecha por anunciar' ) . '</span>';
	echo '<span class="ver">' . ( $rep ? 'Ver repetición' : ( 'vivo' === $estado ? 'Ver en vivo' : 'Ver detalles' ) ) . '</span>';
	echo '</span></a>';
}
