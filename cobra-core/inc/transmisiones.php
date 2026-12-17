<?php
/**
 * Transmisiones.
 * - Cobra › Transmisiones: una ficha por transmisión (fecha, evento, plataformas,
 *   programa, relato, repetición), con su propia página /transmisiones/nombre/.
 * - Cobra › Canales y en vivo: canales de Twitch, Kick, YouTube y Facebook,
 *   interruptor "En vivo" y marcas que presentan.
 * El tema lo muestra en /transmisiones/, en cada ficha, en la portada y en la cabecera.
 */
defined( 'ABSPATH' ) || exit;

function cobra_tx_campos() {
	return array(
		'En vivo ahora' => array(
			'en_vivo'       => array( 'Estamos en vivo', 'checkbox', 'Muestra el aviso EN VIVO en todo el sitio y el reproductor en la portada y en Transmisiones. Apágalo al terminar.' ),
			'vivo_titulo'   => array( 'Título de la transmisión', 'text', 'Ej: Final Super 4 · en vivo desde La Cúpula' ),
			'plataforma'    => array( 'Reproductor principal', 'select', 'El que se ve primero. Si hay más canales, el público puede cambiar.', array( 'twitch' => 'Twitch', 'kick' => 'Kick', 'youtube' => 'YouTube' ) ),
			'youtube_video' => array( 'Enlace del en vivo de YouTube', 'url', 'Opcional. Pega el enlace del directo de hoy para mostrar exactamente ese video.' ),
			'auto'          => array( 'Encender solo según la fecha', 'checkbox', 'Para cada transmisión (y cada evento marcado "Se transmite en vivo"), el aviso se enciende 30 minutos antes de su hora y se apaga 5 horas después.' ),
		),
		'Canales' => array(
			'twitch'     => array( 'Twitch', 'canal', 'Nombre del canal o enlace. Ej: cobraproducciones' ),
			'kick'       => array( 'Kick', 'canal', 'Nombre del canal o enlace.' ),
			'youtube'    => array( 'YouTube (enlace del canal)', 'url', 'Ej: https://www.youtube.com/@cobraproducciones' ),
			'youtube_id' => array( 'YouTube: ID del canal', 'text', 'Opcional. Empieza con "UC". Permite mostrar el directo del canal sin pegar el enlace cada vez.' ),
			'facebook'   => array( 'Facebook (página para los en vivo)', 'url', '' ),
		),
		'Marcas' => array(
			'presenta' => array( 'Presentado por', 'sponsors', 'Marcas que acompañan las transmisiones. Cada transmisión puede tener las suyas.' ),
		),
	);
}

function cobra_tx( $clave, $defecto = '' ) {
	$o = get_option( 'cobra_tx', array() );
	return isset( $o[ $clave ] ) && '' !== $o[ $clave ] && array() !== $o[ $clave ] ? $o[ $clave ] : $defecto;
}

/** Deja solo el nombre del canal aunque peguen el enlace completo o el @. */
function cobra_tx_usuario( $v ) {
	$v = trim( (string) $v );
	if ( false !== strpos( $v, '/' ) ) {
		$partes = array_values( array_filter( explode( '/', wp_parse_url( $v, PHP_URL_PATH ) ?: $v ) ) );
		$v      = $partes ? end( $partes ) : '';
	}
	return preg_replace( '/[^A-Za-z0-9_\-]/', '', ltrim( $v, '@' ) );
}

function cobra_youtube_id( $url ) {
	if ( preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|live/|shorts/|v/))([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/* ---------- Ajustes ---------- */

add_action( 'admin_init', function () {
	register_setting( 'cobra_tx', 'cobra_tx', array(
		'type'              => 'array',
		'sanitize_callback' => 'cobra_tx_limpiar',
	) );
} );

// Editores (no solo administradores) pueden guardar esta página.
add_filter( 'option_page_capability_cobra_tx', function () {
	return 'edit_cobra_items';
} );

function cobra_tx_limpiar( $in ) {
	$in  = (array) $in;
	$out = array();
	foreach ( cobra_tx_campos() as $grupo ) {
		foreach ( $grupo as $k => $c ) {
			$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
			switch ( $c[1] ) {
				case 'checkbox':
					$v = $v ? '1' : '';
					break;
				case 'url':
					$v = esc_url_raw( trim( $v ) );
					break;
				case 'canal':
					$v = cobra_tx_usuario( $v );
					break;
				case 'textarea':
					$v = sanitize_textarea_field( $v );
					break;
				case 'select':
					$v = array_key_exists( $v, $c[3] ) ? $v : '';
					break;
				case 'sponsors':
					$v = array_values( array_filter( array_map( 'absint', (array) $v ) ) );
					break;
				default:
					$v = sanitize_text_field( $v );
			}
			$out[ $k ] = $v;
		}
	}
	return $out;
}

function cobra_tx_pagina() {
	$o = get_option( 'cobra_tx', array() );
	echo '<div class="wrap"><h1>Canales y en vivo</h1>';
	echo '<p>Configura los canales una vez. Cada transmisión se crea en <a href="' . esc_url( admin_url( 'edit.php?post_type=cobra_transmision' ) ) . '">Cobra › Transmisiones</a>. El día del evento, marca <strong>Estamos en vivo</strong> (o usa el botón del panel de inicio) y el sitio muestra el reproductor y el aviso EN VIVO.';
	$pag = get_page_by_path( 'transmisiones' );
	if ( $pag ) {
		echo ' <a href="' . esc_url( get_permalink( $pag ) ) . '" target="_blank">Ver la página Transmisiones</a>.';
	}
	echo '</p>';
	if ( cobra_tx_en_vivo() ) {
		echo '<div class="notice notice-error inline"><p><strong>● EN VIVO</strong> · El sitio está mostrando la transmisión.</p></div>';
	}
	echo '<form method="post" action="options.php">';
	settings_fields( 'cobra_tx' );
	foreach ( cobra_tx_campos() as $grupo => $campos ) {
		echo '<h2>' . esc_html( $grupo ) . '</h2><table class="form-table" role="presentation"><tbody>';
		foreach ( $campos as $k => $c ) {
			$n   = 'cobra_tx[' . $k . ']';
			$id  = 'ctx-' . $k;
			$val = isset( $o[ $k ] ) ? $o[ $k ] : '';
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $c[0] ) . '</label></th><td>';
			switch ( $c[1] ) {
				case 'checkbox':
					echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="1" ' . checked( $val, '1', false ) . '> Sí</label>';
					break;
				case 'textarea':
					echo '<textarea class="large-text" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '">' . esc_textarea( $val ) . '</textarea>';
					break;
				case 'datetime':
					echo '<input type="datetime-local" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $val ) . '">';
					break;
				case 'select':
					echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '">';
					foreach ( $c[3] as $kk => $t ) {
						echo '<option value="' . esc_attr( $kk ) . '" ' . selected( $val, $kk, false ) . '>' . esc_html( $t ) . '</option>';
					}
					echo '</select>';
					break;
				case 'sponsors':
					$lista = get_posts( array( 'post_type' => 'cobra_sponsor', 'numberposts' => 300, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
					$sel   = array_map( 'intval', (array) $val );
					echo '<div style="columns:2;max-width:520px">';
					foreach ( $lista as $p ) {
						echo '<label style="display:block"><input type="checkbox" name="' . esc_attr( $n ) . '[]" value="' . (int) $p->ID . '" ' . checked( in_array( $p->ID, $sel, true ), true, false ) . '> ' . esc_html( get_the_title( $p ) ) . '</label>';
					}
					echo $lista ? '' : '<em>Aún no hay sponsors cargados.</em>';
					echo '</div>';
					break;
				default:
					echo '<input type="' . ( 'url' === $c[1] ? 'url' : 'text' ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $val ) . '">';
			}
			if ( ! empty( $c[2] ) ) {
				echo '<p class="description">' . esc_html( $c[2] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	submit_button( 'Guardar transmisiones' );
	echo '</form></div>';
}

/* ---------- Botón rápido: encender / apagar el en vivo ---------- */

function cobra_tx_url_interruptor( $volver = '' ) {
	$url = add_query_arg( array( 'action' => 'cobra_tx_vivo' ), admin_url( 'admin-post.php' ) );
	if ( $volver ) {
		$url = add_query_arg( 'volver', rawurlencode( $volver ), $url );
	}
	return wp_nonce_url( $url, 'cobra_tx_vivo' );
}

add_action( 'admin_post_cobra_tx_vivo', function () {
	if ( ! current_user_can( 'edit_cobra_items' ) ) {
		wp_die( 'No tienes permiso para cambiar la transmisión.' );
	}
	check_admin_referer( 'cobra_tx_vivo' );
	$o            = get_option( 'cobra_tx', array() );
	$o['en_vivo'] = empty( $o['en_vivo'] ) ? '1' : '';
	update_option( 'cobra_tx', $o );
	$volver = isset( $_GET['volver'] ) ? esc_url_raw( wp_unslash( $_GET['volver'] ) ) : ''; // phpcs:ignore
	wp_safe_redirect( $volver ? $volver : admin_url( 'admin.php?page=cobra' ) );
	exit;
} );

// En la barra superior (también al ver el sitio): estado y botón.
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'edit_cobra_items' ) ) {
		return;
	}
	$manual = '1' === cobra_tx( 'en_vivo' );
	$actual = is_admin() ? admin_url( 'admin.php?page=cobra' ) : set_url_scheme( '//' . ( $_SERVER['HTTP_HOST'] ?? '' ) . ( $_SERVER['REQUEST_URI'] ?? '/' ) ); // phpcs:ignore
	$bar->add_node( array(
		'id'    => 'cobra-tx',
		'title' => $manual ? '● EN VIVO · Apagar' : 'Encender en vivo',
		'href'  => cobra_tx_url_interruptor( $actual ),
		'meta'  => array( 'title' => 'Transmisión de Cobra' ),
	) );
}, 80 );

add_action( 'wp_head', 'cobra_tx_estilo_barra' );
add_action( 'admin_head', 'cobra_tx_estilo_barra' );
function cobra_tx_estilo_barra() {
	if ( is_admin_bar_showing() && '1' === cobra_tx( 'en_vivo' ) ) {
		echo '<style>#wpadminbar #wp-admin-bar-cobra-tx>.ab-item{background:#e60613;color:#fff}</style>';
	}
}

/* ---------- Datos que usa el tema ---------- */

/** Canales configurados: clave => array( nombre, enlace ). */
function cobra_tx_canales() {
	$c = array();
	if ( cobra_tx( 'twitch' ) ) {
		$c['twitch'] = array( 'Twitch', 'https://www.twitch.tv/' . cobra_tx( 'twitch' ) );
	}
	if ( cobra_tx( 'kick' ) ) {
		$c['kick'] = array( 'Kick', 'https://kick.com/' . cobra_tx( 'kick' ) );
	}
	if ( cobra_tx( 'youtube' ) || cobra_tx( 'youtube_id' ) ) {
		$c['youtube'] = array( 'YouTube', cobra_tx( 'youtube' ) ? cobra_tx( 'youtube' ) : 'https://www.youtube.com/channel/' . cobra_tx( 'youtube_id' ) );
	}
	if ( cobra_tx( 'facebook' ) ) {
		$c['facebook'] = array( 'Facebook', cobra_tx( 'facebook' ) );
	}
	return $c;
}

/** Publicación (transmisión o evento que se transmite) cuya hora cae en la ventana del en vivo. */
function cobra_tx_en_ventana( $tipo ) {
	$ahora = time();
	$meta  = array(
		array( 'key' => '_cobra_ts', 'value' => array( $ahora - 5 * HOUR_IN_SECONDS, $ahora + 30 * MINUTE_IN_SECONDS ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' ),
	);
	if ( 'cobra_evento' === $tipo ) {
		$meta[] = array( 'key' => '_cobra_transmite', 'value' => '1' );
	}
	$q = get_posts( array(
		'post_type'   => $tipo,
		'numberposts' => 1,
		'meta_key'    => '_cobra_ts',
		'orderby'     => 'meta_value_num',
		'order'       => 'DESC',
		'meta_query'  => $meta,
	) );
	return $q ? $q[0] : null;
}

function cobra_tx_evento_en_curso() {
	return cobra_tx_en_ventana( 'cobra_evento' );
}

/** La transmisión de hoy: la que está en su ventana horaria (o null). */
function cobra_tx_actual() {
	static $t = false;
	if ( false === $t ) {
		$t = cobra_tx_en_ventana( 'cobra_transmision' );
	}
	return $t;
}

function cobra_tx_en_vivo() {
	if ( '1' === cobra_tx( 'en_vivo' ) ) {
		return true;
	}
	return '1' === cobra_tx( 'auto' ) && ( cobra_tx_actual() || cobra_tx_evento_en_curso() );
}

function cobra_tx_titulo() {
	if ( cobra_tx( 'vivo_titulo' ) ) {
		return cobra_tx( 'vivo_titulo' );
	}
	$t = cobra_tx_actual() ? cobra_tx_actual() : cobra_tx_evento_en_curso();
	return $t ? get_the_title( $t ) : 'Cobra Producciones en vivo';
}

/** A dónde lleva el aviso EN VIVO: la ficha de la transmisión de hoy o la página Transmisiones. */
function cobra_tx_url_vivo() {
	if ( cobra_tx_actual() ) {
		return get_permalink( cobra_tx_actual() );
	}
	$pag = get_page_by_path( 'transmisiones' );
	return $pag ? get_permalink( $pag ) : home_url( '/' );
}

/**
 * Reproductores disponibles: clave => array( nombre, url del iframe ).
 * El principal va primero. Twitch exige el dominio del sitio en "parent".
 * $tx: una transmisión, para usar su video de YouTube y sus plataformas.
 */
function cobra_tx_reproductores( $tx = 0 ) {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$r    = array();
	if ( cobra_tx( 'twitch' ) ) {
		$r['twitch'] = array( 'Twitch', 'https://player.twitch.tv/?channel=' . rawurlencode( cobra_tx( 'twitch' ) ) . '&parent=' . rawurlencode( $host ) . '&autoplay=true' );
	}
	if ( cobra_tx( 'kick' ) ) {
		$r['kick'] = array( 'Kick', 'https://player.kick.com/' . rawurlencode( cobra_tx( 'kick' ) ) );
	}
	$yt = $tx ? cobra_youtube_id( cobra_campo( $tx, 'youtube_url' ) ) : '';
	$yt = $yt ? $yt : cobra_youtube_id( cobra_tx( 'youtube_video' ) );
	if ( $yt ) {
		$r['youtube'] = array( 'YouTube', 'https://www.youtube-nocookie.com/embed/' . $yt . '?autoplay=1' );
	} elseif ( cobra_tx( 'youtube_id' ) ) {
		$r['youtube'] = array( 'YouTube', 'https://www.youtube.com/embed/live_stream?channel=' . rawurlencode( cobra_tx( 'youtube_id' ) ) . '&autoplay=1' );
	}
	if ( $tx ) {
		$elegidas = array_filter( (array) cobra_campo( $tx, 'plataformas', array() ) );
		if ( $elegidas && array_intersect_key( $r, array_flip( $elegidas ) ) ) {
			$r = array_intersect_key( $r, array_flip( $elegidas ) );
		}
	}
	$p = cobra_tx( 'plataforma', 'twitch' );
	if ( isset( $r[ $p ] ) ) {
		$r = array( $p => $r[ $p ] ) + $r;
	}
	return $r;
}

/** Canales de una transmisión: los que eligió, o todos si no eligió ninguno. */
function cobra_tx_canales_de( $tx ) {
	$c        = cobra_tx_canales();
	$elegidas = array_filter( (array) cobra_campo( $tx, 'plataformas', array() ) );
	return $elegidas ? array_intersect_key( $c, array_flip( $elegidas ) ) : $c;
}

/** Estado de una transmisión: vivo, proxima o finalizada. */
function cobra_tx_estado( $tx ) {
	$actual = cobra_tx_actual();
	if ( $actual && (int) $actual->ID === (int) $tx && cobra_tx_en_vivo() ) {
		return 'vivo';
	}
	$ts = (int) get_post_meta( $tx, '_cobra_ts', true );
	if ( ! $ts || 9999999999 === $ts || $ts > time() - 5 * HOUR_IN_SECONDS ) {
		return 'proxima';
	}
	return 'finalizada';
}

function cobra_tx_ts( $tx ) {
	$ts = (int) get_post_meta( $tx, '_cobra_ts', true );
	return 9999999999 === $ts ? 0 : $ts;
}

/** Transmisiones próximas (más cercana primero) o anteriores (más reciente primero). */
function cobra_tx_lista( $cuando = 'proximas', $n = 12 ) {
	$corte = time() - 5 * HOUR_IN_SECONDS;
	return get_posts( array(
		'post_type'   => 'cobra_transmision',
		'numberposts' => $n,
		'meta_key'    => '_cobra_ts',
		'orderby'     => 'meta_value_num',
		'order'       => 'proximas' === $cuando ? 'ASC' : 'DESC',
		'meta_query'  => array(
			array( 'key' => '_cobra_ts', 'value' => $corte, 'compare' => 'proximas' === $cuando ? '>' : '<=', 'type' => 'NUMERIC' ),
		),
	) );
}

/** Próxima transmisión: la ficha más cercana o, si no hay, el próximo evento que se transmite. */
function cobra_tx_proxima() {
	$t = cobra_tx_lista( 'proximas', 1 );
	if ( $t ) {
		return array(
			'id'     => $t[0]->ID,
			'titulo' => get_the_title( $t[0] ),
			'ts'     => cobra_tx_ts( $t[0]->ID ),
			'texto'  => has_excerpt( $t[0] ) ? get_the_excerpt( $t[0] ) : '',
			'url'    => get_permalink( $t[0] ),
		);
	}
	$q = get_posts( array(
		'post_type'   => 'cobra_evento',
		'numberposts' => 1,
		'meta_key'    => '_cobra_ts',
		'orderby'     => 'meta_value_num',
		'order'       => 'ASC',
		'meta_query'  => array(
			array( 'key' => '_cobra_transmite', 'value' => '1' ),
			array( 'key' => '_cobra_ts', 'value' => time() - 5 * HOUR_IN_SECONDS, 'compare' => '>', 'type' => 'NUMERIC' ),
		),
	) );
	if ( ! $q ) {
		return null;
	}
	$ts = (int) get_post_meta( $q[0]->ID, '_cobra_ts', true );
	return array(
		'id'     => 0,
		'titulo' => get_the_title( $q[0] ),
		'ts'     => 9999999999 === $ts ? 0 : $ts,
		'texto'  => has_excerpt( $q[0] ) ? get_the_excerpt( $q[0] ) : '',
		'url'    => get_permalink( $q[0] ),
	);
}

/** Transmisión ligada a un evento (para enlazarla desde la ficha del evento). */
function cobra_tx_de_evento( $evento ) {
	$q = get_posts( array(
		'post_type'   => 'cobra_transmision',
		'numberposts' => 1,
		'meta_key'    => '_cobra_evento',
		'meta_value'  => (int) $evento, // phpcs:ignore
	) );
	return $q ? $q[0] : null;
}

/** Programa: lista de array( hora, qué pasa ). */
function cobra_tx_programa( $tx ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) cobra_campo( $tx, 'programa' ) ) as $linea ) {
		$linea = trim( $linea );
		if ( '' === $linea ) {
			continue;
		}
		$p     = array_map( 'trim', explode( '|', $linea, 2 ) );
		$out[] = isset( $p[1] ) ? array( $p[0], $p[1] ) : array( '', $p[0] );
	}
	return $out;
}

/** Marcas que presentan: las de la transmisión o, si no tiene, las generales. */
function cobra_tx_presenta_ids( $tx = 0 ) {
	$ids = $tx ? array_filter( array_map( 'intval', (array) cobra_campo( $tx, 'presenta', array() ) ) ) : array();
	return $ids ? $ids : array_filter( array_map( 'intval', (array) cobra_tx( 'presenta', array() ) ) );
}

/** Repetición: id de YouTube de una transmisión terminada. */
function cobra_tx_repeticion( $tx ) {
	return cobra_youtube_id( cobra_campo( $tx, 'youtube_url' ) );
}
