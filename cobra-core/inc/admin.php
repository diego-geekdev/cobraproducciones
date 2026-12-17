<?php
/**
 * Columnas del panel, menú y avisos.
 */
defined( 'ABSPATH' ) || exit;

/* Eventos */
add_filter( 'manage_cobra_evento_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'cobra_fecha' => 'Fecha del evento', 'cobra_estado' => 'Estado', 'cobra_combates' => 'Combates' ) + $c;
} );
add_action( 'manage_cobra_evento_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_fecha' === $col ) {
		echo esc_html( cobra_fecha_evento( $id, true, false ) );
	} elseif ( 'cobra_estado' === $col ) {
		echo esc_html( cobra_estado_texto( cobra_estado_evento( $id ) ) ) . ( cobra_campo( $id, 'destacado' ) ? ' · <strong>Destacado</strong>' : '' );
	} elseif ( 'cobra_combates' === $col ) {
		echo (int) count( cobra_combates_evento( $id ) );
	}
}, 10, 2 );
add_filter( 'manage_edit-cobra_evento_sortable_columns', function ( $c ) {
	$c['cobra_fecha'] = 'cobra_fecha';
	return $c;
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'cobra_fecha' === $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_cobra_ts' );
		$q->set( 'orderby', 'meta_value_num' );
	}
} );

/* Transmisiones */
add_filter( 'manage_cobra_transmision_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'cobra_fecha' => 'Fecha', 'cobra_estado' => 'Estado', 'cobra_evento' => 'Evento' ) + $c;
} );
add_action( 'manage_cobra_transmision_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_fecha' === $col ) {
		$ts = cobra_tx_ts( $id );
		echo esc_html( $ts ? wp_date( 'j M Y, H:i', $ts ) : 'Por anunciar' );
	} elseif ( 'cobra_estado' === $col ) {
		$e = cobra_tx_estado( $id );
		echo 'vivo' === $e ? '<strong style="color:#e60613">● En vivo</strong>' : esc_html( 'proxima' === $e ? 'Próxima' : 'Finalizada' . ( cobra_tx_repeticion( $id ) ? ' · con repetición' : '' ) );
	} elseif ( 'cobra_evento' === $col ) {
		$ev = (int) cobra_campo( $id, 'evento' );
		echo $ev ? esc_html( get_the_title( $ev ) ) : '—';
	}
}, 10, 2 );
add_filter( 'manage_edit-cobra_transmision_sortable_columns', function ( $c ) {
	$c['cobra_fecha'] = 'cobra_fecha';
	return $c;
} );

/* Combates */
add_filter( 'manage_cobra_combate_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'cobra_evento' => 'Evento', 'cobra_tipo' => 'Tipo', 'cobra_resultado' => 'Resultado' ) + $c;
} );
add_action( 'manage_cobra_combate_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_evento' === $col ) {
		$e = (int) cobra_campo( $id, 'evento' );
		echo $e ? '<a href="' . esc_url( get_edit_post_link( $e ) ) . '">' . esc_html( get_the_title( $e ) ) . '</a>' : '—';
	} elseif ( 'cobra_tipo' === $col ) {
		echo esc_html( cobra_tipo_combate_texto( $id ) );
	} elseif ( 'cobra_resultado' === $col ) {
		$r = cobra_resultado_texto( $id );
		echo esc_html( $r ? $r : 'Pendiente' );
	}
}, 10, 2 );

/* Boxeadores */
add_filter( 'manage_cobra_boxeador_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'cobra_record' => 'Récord', 'cobra_foto' => 'Foto' ) + $c;
} );
add_action( 'manage_cobra_boxeador_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_record' === $col ) {
		$r = cobra_record( $id );
		echo esc_html( $r['texto'] );
	} elseif ( 'cobra_foto' === $col ) {
		echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, array( 48, 48 ) ) : '—';
	}
}, 10, 2 );

/* Sponsors */
add_filter( 'manage_cobra_sponsor_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'cobra_logo' => 'Logo' ) + $c;
} );
add_action( 'manage_cobra_sponsor_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_logo' === $col ) {
		echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, array( 90, 48 ) ) : '<em>Sin logo (se muestra el nombre)</em>';
	}
}, 10, 2 );

/* Solicitudes */
add_filter( 'manage_cobra_solicitud_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Solicitud', 'cobra_tipo' => 'Tipo', 'cobra_correo' => 'Correo', 'cobra_estado' => 'Estado', 'date' => 'Recibida' );
} );
add_action( 'manage_cobra_solicitud_posts_custom_column', function ( $col, $id ) {
	if ( 'cobra_tipo' === $col ) {
		echo esc_html( cobra_tipos_solicitud()[ get_post_meta( $id, '_cobra_tipo', true ) ] ?? '—' );
	} elseif ( 'cobra_correo' === $col ) {
		$m = get_post_meta( $id, '_cobra_correo', true );
		echo $m ? '<a href="mailto:' . esc_attr( $m ) . '">' . esc_html( $m ) . '</a>' : '—';
	} elseif ( 'cobra_estado' === $col ) {
		echo get_post_meta( $id, '_cobra_atendida', true ) ? 'Atendida' : '<strong>Nueva</strong>';
	}
}, 10, 2 );

// Filtro por tipo en la lista de solicitudes.
add_action( 'restrict_manage_posts', function ( $tipo ) {
	if ( 'cobra_solicitud' !== $tipo ) {
		return;
	}
	$sel = isset( $_GET['cobra_tipo'] ) ? sanitize_key( $_GET['cobra_tipo'] ) : ''; // phpcs:ignore
	echo '<select name="cobra_tipo"><option value="">Todos los tipos</option>';
	foreach ( cobra_tipos_solicitud() as $k => $t ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $sel, $k, false ) . '>' . esc_html( $t ) . '</option>';
	}
	echo '</select>';
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'cobra_solicitud' === $q->get( 'post_type' ) && ! empty( $_GET['cobra_tipo'] ) ) { // phpcs:ignore
		$q->set( 'meta_key', '_cobra_tipo' );
		$q->set( 'meta_value', sanitize_key( $_GET['cobra_tipo'] ) ); // phpcs:ignore
	}
} );

// Detalle de la solicitud (solo lectura) + marcar como atendida.
add_action( 'add_meta_boxes_cobra_solicitud', function () {
	remove_meta_box( 'submitdiv', 'cobra_solicitud', 'side' );
	add_meta_box( 'cobra_detalle', 'Detalle', function ( $post ) {
		$campos = get_post_meta( $post->ID, '_cobra_datos', true );
		echo '<table class="widefat striped"><tbody>';
		foreach ( (array) $campos as $etq => $v ) {
			echo '<tr><th style="width:200px">' . esc_html( $etq ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}, 'cobra_solicitud', 'normal', 'high' );
	add_meta_box( 'cobra_atender', 'Estado', function ( $post ) {
		wp_nonce_field( 'cobra_atender', 'cobra_atender_nonce' );
		$m = get_post_meta( $post->ID, '_cobra_correo', true );
		echo '<p><label><input type="checkbox" name="cobra_atendida" value="1" ' . checked( get_post_meta( $post->ID, '_cobra_atendida', true ), '1', false ) . '> Atendida</label></p>';
		if ( $m ) {
			echo '<p><a class="button" href="mailto:' . esc_attr( $m ) . '">Responder por correo</a></p>';
		}
		echo '<p><button class="button button-primary" type="submit">Guardar</button></p>';
		echo '<p><a class="submitdelete" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">Mover a la papelera</a></p>';
	}, 'cobra_solicitud', 'side', 'high' );
} );
add_action( 'save_post_cobra_solicitud', function ( $id ) {
	if ( empty( $_POST['cobra_atender_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cobra_atender_nonce'] ), 'cobra_atender' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	update_post_meta( $id, '_cobra_atendida', empty( $_POST['cobra_atendida'] ) ? '' : '1' );
} );

// Orden de boxeadores y sponsors en la portada.
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'cobra_boxeador' ) ) {
		$q->set( 'orderby', 'title' );
		$q->set( 'order', 'ASC' );
		$q->set( 'posts_per_page', 48 );
	}
	if ( $q->is_post_type_archive( 'cobra_evento' ) ) {
		$q->set( 'meta_key', '_cobra_ts' );
		$q->set( 'orderby', 'meta_value_num' );
		$q->set( 'order', 'DESC' );
		$q->set( 'posts_per_page', 24 );
	}
} );
