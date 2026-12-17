<?php
/**
 * Relaciones combate – evento – boxeador, récords automáticos y consultas que usa el tema.
 */
defined( 'ABSPATH' ) || exit;

/** Combates de un evento, ordenados por "orden" (1 = estelar). */
function cobra_combates_evento( $evento_id ) {
	$c = get_posts( array(
		'post_type'   => 'cobra_combate',
		'numberposts' => 50,
		'meta_key'    => '_cobra_evento',
		'meta_value'  => (int) $evento_id,
	) );
	usort( $c, function ( $a, $b ) {
		return (int) cobra_campo( $a->ID, 'orden', 99 ) - (int) cobra_campo( $b->ID, 'orden', 99 );
	} );
	return $c;
}

/** Combates de un boxeador (en cualquiera de las dos esquinas), del más reciente al más antiguo. */
function cobra_combates_boxeador( $boxeador_id ) {
	$c = get_posts( array(
		'post_type'   => 'cobra_combate',
		'numberposts' => 200,
		'meta_query'  => array(
			'relation' => 'OR',
			array( 'key' => '_cobra_boxeador_a', 'value' => (int) $boxeador_id ),
			array( 'key' => '_cobra_boxeador_b', 'value' => (int) $boxeador_id ),
		),
	) );
	usort( $c, function ( $a, $b ) {
		return cobra_combate_ts( $b->ID ) - cobra_combate_ts( $a->ID );
	} );
	return $c;
}

function cobra_combate_ts( $combate_id ) {
	$ev = (int) cobra_campo( $combate_id, 'evento' );
	return $ev ? (int) get_post_meta( $ev, '_cobra_ts', true ) : 0;
}

/** Datos de una esquina: nombre, récord, enlace y si es boxeador del sitio. */
function cobra_esquina( $combate_id, $lado ) {
	$bid = (int) cobra_campo( $combate_id, 'boxeador_' . $lado );
	if ( $bid && get_post( $bid ) && cobra_con_boxeadores() ) {
		$r = cobra_record( $bid );
		return array(
			'id'     => $bid,
			'nombre' => get_the_title( $bid ),
			'record' => $r['texto'],
			'url'    => get_permalink( $bid ),
		);
	}
	return array(
		'id'     => 0,
		'nombre' => cobra_campo( $combate_id, 'nombre_' . $lado, 'Por confirmar' ),
		'record' => cobra_campo( $combate_id, 'record_' . $lado, '—' ),
		'url'    => '',
	);
}

/** Resultado del combate visto desde un boxeador: 'g', 'p', 'e', 'nc' o '' (pendiente). */
function cobra_resultado_para( $combate_id, $boxeador_id ) {
	$res  = cobra_campo( $combate_id, 'resultado' );
	$lado = (int) cobra_campo( $combate_id, 'boxeador_a' ) === (int) $boxeador_id ? 'a' : 'b';
	switch ( $res ) {
		case 'gana_a':
			return 'a' === $lado ? 'g' : 'p';
		case 'gana_b':
			return 'b' === $lado ? 'g' : 'p';
		case 'empate':
			return 'e';
		case 'sin_decision':
			return 'nc';
	}
	return '';
}

/** Récord = récord previo + combates con resultado cargados en el sitio. */
function cobra_record( $boxeador_id ) {
	$cache = wp_cache_get( 'record_' . $boxeador_id, 'cobra' );
	if ( false !== $cache ) {
		return $cache;
	}
	$g  = (int) cobra_campo( $boxeador_id, 'base_g', 0 );
	$p  = (int) cobra_campo( $boxeador_id, 'base_p', 0 );
	$e  = (int) cobra_campo( $boxeador_id, 'base_e', 0 );
	$ko = (int) cobra_campo( $boxeador_id, 'base_ko', 0 );
	foreach ( cobra_combates_boxeador( $boxeador_id ) as $c ) {
		$r = cobra_resultado_para( $c->ID, $boxeador_id );
		if ( 'g' === $r ) {
			$g++;
			if ( in_array( cobra_campo( $c->ID, 'metodo' ), array( 'KO', 'KO técnico' ), true ) ) {
				$ko++;
			}
		} elseif ( 'p' === $r ) {
			$p++;
		} elseif ( 'e' === $r ) {
			$e++;
		}
	}
	$hay = ( $g + $p + $e ) > 0;
	$out = array(
		'g'     => $g,
		'p'     => $p,
		'e'     => $e,
		'ko'    => $ko,
		'hay'   => $hay,
		'texto' => $hay ? sprintf( '%d-%d-%d', $g, $p, $e ) : 'Récord por confirmar',
	);
	wp_cache_set( 'record_' . $boxeador_id, $out, 'cobra' );
	return $out;
}

/** Próximo combate pendiente del boxeador (evento futuro). */
function cobra_proximo_combate( $boxeador_id ) {
	$ahora = time();
	$prox  = null;
	foreach ( cobra_combates_boxeador( $boxeador_id ) as $c ) {
		$ts = cobra_combate_ts( $c->ID );
		if ( $ts >= $ahora && '' === cobra_campo( $c->ID, 'resultado' ) ) {
			if ( ! $prox || $ts < cobra_combate_ts( $prox->ID ) ) {
				$prox = $c;
			}
		}
	}
	return $prox;
}

/** Estado del evento: proximamente | confirmado | finalizado | suspendido. */
function cobra_estado_evento( $evento_id ) {
	$manual = cobra_campo( $evento_id, 'estado' );
	if ( $manual ) {
		return $manual;
	}
	$f = cobra_campo( $evento_id, 'fecha' );
	if ( ! $f ) {
		return 'proximamente';
	}
	$ts = (int) get_post_meta( $evento_id, '_cobra_ts', true );
	// Se considera finalizado 6 horas después de la hora de inicio.
	return ( $ts + 6 * HOUR_IN_SECONDS ) < time() ? 'finalizado' : 'confirmado';
}

function cobra_estado_texto( $estado ) {
	$t = array( 'proximamente' => 'Próximamente', 'confirmado' => 'Confirmado', 'finalizado' => 'Finalizado', 'suspendido' => 'Suspendido' );
	return isset( $t[ $estado ] ) ? $t[ $estado ] : 'Próximamente';
}

/** Eventos próximos (más cercano primero) o realizados (más reciente primero). */
function cobra_eventos( $cuales = 'proximos', $cantidad = -1 ) {
	$q   = get_posts( array(
		'post_type'   => 'cobra_evento',
		'numberposts' => -1,
		'meta_key'    => '_cobra_ts',
		'orderby'     => 'meta_value_num',
		'order'       => 'proximos' === $cuales ? 'ASC' : 'DESC',
	) );
	$out = array();
	foreach ( $q as $e ) {
		$fin = 'finalizado' === cobra_estado_evento( $e->ID );
		if ( ( 'proximos' === $cuales && ! $fin && 'suspendido' !== cobra_estado_evento( $e->ID ) ) || ( 'realizados' === $cuales && $fin ) ) {
			$out[] = $e;
		}
	}
	return $cantidad > 0 ? array_slice( $out, 0, $cantidad ) : $out;
}

/** Evento destacado para la portada: el marcado, o el próximo por fecha. */
function cobra_evento_destacado() {
	foreach ( cobra_eventos( 'proximos' ) as $e ) {
		if ( cobra_campo( $e->ID, 'destacado' ) ) {
			return $e;
		}
	}
	$p = cobra_eventos( 'proximos', 1 );
	return $p ? $p[0] : null;
}

/** Fecha legible: "Sábado 4 de octubre de 2025, 19:00". */
function cobra_fecha_evento( $evento_id, $con_hora = true, $con_dia = true ) {
	$f = cobra_campo( $evento_id, 'fecha' );
	if ( ! $f ) {
		return 'Fecha por anunciar';
	}
	$dt = date_create( $f, wp_timezone() );
	if ( ! $dt ) {
		return $f;
	}
	$formato = ( $con_dia ? 'l ' : '' ) . 'j \d\e F \d\e Y' . ( $con_hora ? ', H:i' : '' );
	$txt     = wp_date( $formato, $dt->getTimestamp() );
	return $con_dia ? ucfirst( $txt ) : $txt;
}

/** Fecha ISO 8601 con zona horaria, para cuenta regresiva y schema. */
function cobra_fecha_iso( $evento_id ) {
	$f = cobra_campo( $evento_id, 'fecha' );
	if ( ! $f ) {
		return '';
	}
	$dt = date_create( $f, wp_timezone() );
	return $dt ? $dt->format( 'c' ) : '';
}

function cobra_tipo_combate_texto( $combate_id ) {
	$t = array( 'estelar' => 'Pelea estelar', 'semifondo' => 'Semifondo', 'coestelar' => 'Coestelar', 'preliminar' => 'Preliminar', 'final' => 'Final', 'semifinal' => 'Semifinal', 'amateur' => 'Amateur' );
	$k = cobra_campo( $combate_id, 'tipo', 'preliminar' );
	return isset( $t[ $k ] ) ? $t[ $k ] : '';
}

/** Texto del resultado: "Gana Acevedo · KO, round 3". */
function cobra_resultado_texto( $combate_id ) {
	$res = cobra_campo( $combate_id, 'resultado' );
	if ( ! $res ) {
		return '';
	}
	$m  = cobra_campo( $combate_id, 'metodo' );
	$r  = cobra_campo( $combate_id, 'round_fin' );
	$mx = trim( $m . ( $r ? ', round ' . $r : '' ), ', ' );
	if ( 'empate' === $res ) {
		return 'Empate' . ( $mx ? ' · ' . $mx : '' );
	}
	if ( 'sin_decision' === $res ) {
		return 'Sin decisión';
	}
	$e = cobra_esquina( $combate_id, 'gana_a' === $res ? 'a' : 'b' );
	return 'Gana ' . $e['nombre'] . ( $mx ? ' · ' . $mx : '' );
}

// Al guardar un combate se limpia la caché de récords de sus boxeadores.
add_action( 'save_post_cobra_combate', function () {
	if ( function_exists( 'wp_cache_flush_group' ) && wp_cache_supports( 'flush_group' ) ) {
		wp_cache_flush_group( 'cobra' );
	}
} );

/* ---------- Cajas informativas del editor ---------- */

function cobra_caja_cartelera( $post ) {
	$c = cobra_combates_evento( $post->ID );
	if ( ! $c ) {
		echo '<p>Este evento aún no tiene combates.</p>';
	} else {
		echo '<ol>';
		foreach ( $c as $x ) {
			$res = cobra_resultado_texto( $x->ID );
			echo '<li><a href="' . esc_url( get_edit_post_link( $x->ID ) ) . '">' . esc_html( get_the_title( $x ) ) . '</a> · ' . esc_html( cobra_tipo_combate_texto( $x->ID ) ) . ' · ' . esc_html( $res ? $res : 'Resultado pendiente' ) . '</li>';
		}
		echo '</ol>';
	}
	if ( $post->ID && 'auto-draft' !== $post->post_status ) {
		echo '<p><a class="button" href="' . esc_url( admin_url( 'post-new.php?post_type=cobra_combate&cobra_evento=' . $post->ID ) ) . '">Agregar combate a este evento</a></p>';
	}
}

function cobra_caja_record( $post ) {
	$r = cobra_record( $post->ID );
	printf( '<p style="font-size:20px;margin:0"><strong>%s</strong></p><p class="description">G-P-E · %d por KO. Se calcula con el récord previo más los combates con resultado.</p>', esc_html( $r['hay'] ? $r['texto'] : '0-0-0' ), (int) $r['ko'] );
	$n = count( cobra_combates_boxeador( $post->ID ) );
	printf( '<p>%d combates cargados en el sitio.</p>', (int) $n );
}

// Sin perfiles de boxeadores: si un combate antiguo apuntaba a uno, su nombre
// y récord pasan a los campos de texto (en el sitio y en el formulario).
add_filter( 'default_post_metadata', function ( $valor, $id, $clave ) {
	if ( cobra_con_boxeadores() || ! preg_match( '/^_cobra_(nombre|record)_([ab])$/', $clave, $m ) || 'cobra_combate' !== get_post_type( $id ) ) {
		return $valor;
	}
	$bid = (int) get_post_meta( $id, '_cobra_boxeador_' . $m[2], true );
	if ( ! $bid || ! get_post( $bid ) ) {
		return $valor;
	}
	if ( 'nombre' === $m[1] ) {
		return get_the_title( $bid );
	}
	$r = cobra_record( $bid );
	return $r['hay'] ? $r['texto'] : $valor;
}, 10, 3 );

// "Agregar combate a este evento" deja el evento preseleccionado.
add_filter( 'default_post_metadata', function ( $valor, $id, $clave ) {
	if ( '_cobra_evento' === $clave && 'cobra_combate' === get_post_type( $id ) && isset( $_GET['cobra_evento'] ) ) { // phpcs:ignore
		return absint( $_GET['cobra_evento'] ); // phpcs:ignore
	}
	return $valor;
}, 10, 3 );

// La caché de récords vive solo durante la petición (nunca queda desactualizada).
add_action( 'init', function () {
	wp_cache_add_non_persistent_groups( array( 'cobra' ) );
}, 1 );
