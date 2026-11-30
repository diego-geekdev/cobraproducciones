<?php
/**
 * Formularios: contacto, clínica y sponsor.
 * POST a /wp-json/cobra/v1/enviar → se guarda como Solicitud y se avisa por correo.
 * Anti-spam: campo trampa, tiempo mínimo, límite por IP y Cloudflare Turnstile (si hay claves).
 */
defined( 'ABSPATH' ) || exit;

function cobra_tipos_solicitud() {
	return array( 'contacto' => 'Contacto', 'clinica' => 'Clínica', 'sponsor' => 'Sponsor' );
}

/** Campos permitidos por formulario: clave => array( etiqueta, obligatorio, tipo ). */
function cobra_campos_formulario( $tipo ) {
	$f = array(
		'contacto' => array(
			'nombre'       => array( 'Nombre', true, 'text' ),
			'organizacion' => array( 'Organización', false, 'text' ),
			'correo'       => array( 'Correo', true, 'email' ),
			'telefono'     => array( 'Teléfono', false, 'text' ),
			'motivo'       => array( 'Motivo', true, 'text' ),
			'mensaje'      => array( 'Mensaje', true, 'textarea' ),
		),
		'clinica'  => array(
			'nombre'        => array( 'Nombre', true, 'text' ),
			'organizacion'  => array( 'Organización', true, 'text' ),
			'cargo'         => array( 'Cargo', false, 'text' ),
			'ciudad'        => array( 'Ciudad', true, 'text' ),
			'correo'        => array( 'Correo', true, 'email' ),
			'telefono'      => array( 'Teléfono', false, 'text' ),
			'modalidad'     => array( 'Modalidad', false, 'text' ),
			'participantes' => array( 'Participantes', false, 'text' ),
			'tema'          => array( 'Tema', true, 'text' ),
			'fecha'         => array( 'Fecha tentativa', false, 'text' ),
			'mensaje'       => array( 'Mensaje', false, 'textarea' ),
		),
		'sponsor'  => array(
			'nombre'       => array( 'Nombre', true, 'text' ),
			'organizacion' => array( 'Empresa o marca', true, 'text' ),
			'correo'       => array( 'Correo', true, 'email' ),
			'telefono'     => array( 'Teléfono', false, 'text' ),
			'interes'      => array( 'Interés', false, 'text' ),
			'mensaje'      => array( 'Mensaje', false, 'textarea' ),
		),
	);
	return isset( $f[ $tipo ] ) ? $f[ $tipo ] : array();
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'cobra/v1', '/enviar', array(
		'methods'             => 'POST',
		'callback'            => 'cobra_form_recibir',
		'permission_callback' => '__return_true',
	) );
} );

function cobra_form_error( $msj, $codigo = 400 ) {
	return new WP_REST_Response( array( 'ok' => false, 'mensaje' => $msj ), $codigo );
}

function cobra_form_recibir( WP_REST_Request $req ) {
	$tipo = sanitize_key( $req->get_param( 'tipo' ) );
	// Un contacto con motivo "Quiero ser sponsor" se archiva como sponsor.
	if ( 'contacto' === $tipo && 'Quiero ser sponsor' === $req->get_param( 'motivo' ) ) {
		$tipo_guardar = 'sponsor';
	} else {
		$tipo_guardar = $tipo;
	}
	$campos = cobra_campos_formulario( $tipo );
	if ( ! $campos ) {
		return cobra_form_error( 'Formulario no válido.' );
	}

	// Trampa: los humanos no ven ni llenan este campo.
	if ( '' !== (string) $req->get_param( 'web' ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}
	// Envíos en menos de 3 segundos desde que cargó la página: bot.
	$t0 = (int) $req->get_param( 't' );
	if ( $t0 && ( time() * 1000 - $t0 ) < 3000 ) {
		return cobra_form_error( 'Espera unos segundos e intenta de nuevo.' );
	}
	// Máximo 5 envíos por IP cada 10 minutos.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$clave = 'cobra_rl_' . md5( $ip );
	$n     = (int) get_transient( $clave );
	if ( $n >= 5 ) {
		return cobra_form_error( 'Recibimos varios mensajes desde tu conexión. Intenta en unos minutos o escríbenos por WhatsApp.', 429 );
	}
	// Cloudflare Turnstile.
	$secreto = cobra_ajuste( 'turnstile_secreto' );
	if ( $secreto && cobra_ajuste( 'turnstile_sitio' ) ) {
		$r = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
			'timeout' => 8,
			'body'    => array(
				'secret'   => $secreto,
				'response' => (string) $req->get_param( 'cf-turnstile-response' ),
				'remoteip' => $ip,
			),
		) );
		$ok = ! is_wp_error( $r ) && ! empty( json_decode( wp_remote_retrieve_body( $r ), true )['success'] );
		if ( ! $ok ) {
			return cobra_form_error( 'No pudimos verificar que no eres un robot. Recarga la página e intenta de nuevo.' );
		}
	}

	$datos = array();
	foreach ( $campos as $k => $c ) {
		$v = (string) $req->get_param( $k );
		$v = 'textarea' === $c[2] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
		$v = mb_substr( $v, 0, 'textarea' === $c[2] ? 5000 : 200 );
		if ( 'email' === $c[2] && $v && ! is_email( $v ) ) {
			return cobra_form_error( 'Revisa el correo: no parece válido.' );
		}
		if ( $c[1] && '' === $v ) {
			return cobra_form_error( 'Falta completar: ' . $c[0] . '.' );
		}
		if ( '' !== $v ) {
			$datos[ $k ] = $v;
		}
	}
	set_transient( $clave, $n + 1, 10 * MINUTE_IN_SECONDS );

	$nombres = cobra_tipos_solicitud();
	$titulo  = $nombres[ $tipo_guardar ] . ' · ' . $datos['nombre'] . ( ! empty( $datos['organizacion'] ) ? ' (' . $datos['organizacion'] . ')' : '' );
	$legible = array();
	foreach ( $datos as $k => $v ) {
		$legible[ $campos[ $k ][0] ] = $v;
	}
	$origen = esc_url_raw( (string) $req->get_header( 'referer' ) );
	if ( $origen ) {
		$legible['Enviado desde'] = $origen;
	}

	$id = wp_insert_post( array(
		'post_type'   => 'cobra_solicitud',
		'post_status' => 'publish',
		'post_title'  => $titulo,
	), true );
	if ( is_wp_error( $id ) ) {
		return cobra_form_error( 'No pudimos guardar tu mensaje. Intenta de nuevo o escríbenos por WhatsApp.', 500 );
	}
	update_post_meta( $id, '_cobra_tipo', $tipo_guardar );
	update_post_meta( $id, '_cobra_correo', $datos['correo'] );
	update_post_meta( $id, '_cobra_datos', $legible );

	// Aviso por correo a Cobra.
	$para = cobra_ajuste( 'correo_' . $tipo_guardar );
	if ( ! $para ) {
		$para = cobra_ajuste( 'correo_destino', get_option( 'admin_email' ) );
	}
	$cuerpo = '';
	foreach ( $legible as $k => $v ) {
		$cuerpo .= $k . ":\n" . $v . "\n\n";
	}
	$cuerpo .= 'Ver en el panel: ' . admin_url( 'post.php?post=' . $id . '&action=edit' );
	$cab = array( 'Reply-To: ' . $datos['nombre'] . ' <' . $datos['correo'] . '>' );
	wp_mail( $para, '[Sitio web] ' . $titulo, $cuerpo, $cab );

	// Respuesta automática opcional a quien escribió.
	$auto = trim( (string) cobra_ajuste( 'respuesta_auto' ) );
	if ( $auto ) {
		$msj = str_replace( '{nombre}', $datos['nombre'], $auto );
		wp_mail( $datos['correo'], 'Recibimos tu mensaje · Cobra Producciones', $msj );
	}

	do_action( 'cobra_solicitud_recibida', $id, $tipo_guardar, $datos );

	$gracias = array(
		'contacto' => 'Mensaje enviado. Te respondemos a la brevedad.',
		'clinica'  => 'Solicitud enviada. Te contactamos con una propuesta.',
		'sponsor'  => 'Gracias por tu interés. Te enviamos la información para auspiciar.',
	);
	return new WP_REST_Response( array( 'ok' => true, 'mensaje' => $gracias[ $tipo_guardar ] ), 200 );
}

/** Script de Turnstile solo si está configurado. */
add_action( 'wp_enqueue_scripts', function () {
	if ( cobra_ajuste( 'turnstile_sitio' ) && cobra_ajuste( 'turnstile_secreto' ) ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'defer' ) ); // phpcs:ignore
	}
} );

/** Marcado común que el tema imprime dentro de cada <form>: trampa, tipo, tiempo y Turnstile. */
function cobra_form_ocultos( $tipo ) {
	echo '<input type="hidden" name="tipo" value="' . esc_attr( $tipo ) . '">';
	echo '<input type="hidden" name="t" value="" data-cobra-t>';
	echo '<div class="cobra-trampa" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden"><label>No llenar<input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>';
	$sitio = cobra_ajuste( 'turnstile_sitio' );
	if ( $sitio && cobra_ajuste( 'turnstile_secreto' ) ) {
		echo '<div class="ancho"><div class="cf-turnstile" data-sitekey="' . esc_attr( $sitio ) . '" data-theme="auto" data-language="es"></div></div>';
	}
}

function cobra_form_endpoint() {
	return esc_url( rest_url( 'cobra/v1/enviar' ) );
}
