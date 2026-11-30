<?php
/**
 * Ajustes del sitio: Cobra › Ajustes.
 * Formularios (correos, Turnstile) + datos de contacto, redes y WhatsApp que usa el tema.
 */
defined( 'ABSPATH' ) || exit;

function cobra_ajustes_campos() {
	return array(
		'Contacto y redes' => array(
			'whatsapp'       => array( 'WhatsApp', 'Número con código de país, sin espacios. Ej: 56912345678' ),
			'whatsapp_texto' => array( 'Mensaje inicial de WhatsApp', 'Ej: Hola Cobra, quiero información sobre…' ),
			'correo_publico' => array( 'Correo público', 'Se muestra en la sección Contacto.' ),
			'instagram'      => array( 'Instagram', 'Enlace completo.' ),
			'facebook'       => array( 'Facebook', '' ),
			'youtube'        => array( 'YouTube', '' ),
			'tiktok'         => array( 'TikTok', '' ),
		),
		'Formularios'      => array(
			'correo_destino'    => array( 'Correo que recibe los formularios', 'Por defecto, el correo del administrador.' ),
			'correo_clinica'    => array( 'Correo para solicitudes de clínica', 'Opcional. Si está vacío usa el de arriba.' ),
			'correo_sponsor'    => array( 'Correo para sponsors', 'Opcional.' ),
			'respuesta_auto'    => array( 'Respuesta automática', 'Opcional. Se envía a quien escribe. Usa {nombre}. Vacío = no se envía.', 'textarea' ),
			'turnstile_sitio'   => array( 'Turnstile: clave del sitio', 'Cloudflare Turnstile (anti-spam). Opcional.' ),
			'turnstile_secreto' => array( 'Turnstile: clave secreta', 'Se guarda y no se vuelve a mostrar.', 'secreto' ),
		),
	);
}

function cobra_ajuste( $clave, $defecto = '' ) {
	$o = get_option( 'cobra_ajustes', array() );
	return isset( $o[ $clave ] ) && '' !== $o[ $clave ] ? $o[ $clave ] : $defecto;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Cobra', 'Cobra', 'manage_options', 'cobra-ajustes', 'cobra_ajustes_pagina', 'dashicons-shield', 3 );
	add_submenu_page( 'cobra-ajustes', 'Ajustes de Cobra', 'Ajustes', 'manage_options', 'cobra-ajustes', 'cobra_ajustes_pagina' );
} );

add_action( 'admin_init', function () {
	register_setting( 'cobra_ajustes', 'cobra_ajustes', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$prev = get_option( 'cobra_ajustes', array() );
			$out  = array();
			foreach ( cobra_ajustes_campos() as $grupo ) {
				foreach ( $grupo as $k => $c ) {
					$v    = isset( $in[ $k ] ) ? $in[ $k ] : '';
					$tipo = isset( $c[2] ) ? $c[2] : 'text';
					if ( 'secreto' === $tipo ) {
						$v = '' === trim( $v ) ? ( $prev[ $k ] ?? '' ) : sanitize_text_field( $v );
						if ( ! empty( $in[ $k . '_borrar' ] ) ) {
							$v = '';
						}
					} elseif ( 'textarea' === $tipo ) {
						$v = sanitize_textarea_field( $v );
					} elseif ( in_array( $k, array( 'instagram', 'facebook', 'youtube', 'tiktok' ), true ) ) {
						$v = esc_url_raw( $v );
					} elseif ( 0 === strpos( $k, 'correo' ) ) {
						$v = sanitize_email( $v );
					} elseif ( 'whatsapp' === $k ) {
						$v = preg_replace( '/\D/', '', $v );
					} else {
						$v = sanitize_text_field( $v );
					}
					$out[ $k ] = $v;
				}
			}
			return $out;
		},
	) );
} );

function cobra_ajustes_pagina() {
	$o = get_option( 'cobra_ajustes', array() );
	echo '<div class="wrap"><h1>Ajustes de Cobra</h1>';
	echo '<p>El contenido del sitio se carga en <strong>Eventos</strong>, <strong>Boxeadores</strong>, <strong>Clínicas</strong>, <strong>Sponsors</strong>, <strong>Galería</strong> y <strong>Entradas</strong> (noticias). Los textos de la portada están en <strong>Apariencia › Portada Cobra</strong>.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'cobra_ajustes' );
	foreach ( cobra_ajustes_campos() as $grupo => $campos ) {
		echo '<h2>' . esc_html( $grupo ) . '</h2><table class="form-table" role="presentation"><tbody>';
		foreach ( $campos as $k => $c ) {
			$tipo = isset( $c[2] ) ? $c[2] : 'text';
			$n    = 'cobra_ajustes[' . $k . ']';
			echo '<tr><th scope="row"><label for="ca-' . esc_attr( $k ) . '">' . esc_html( $c[0] ) . '</label></th><td>';
			if ( 'textarea' === $tipo ) {
				echo '<textarea class="large-text" rows="4" id="ca-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '">' . esc_textarea( $o[ $k ] ?? '' ) . '</textarea>';
			} elseif ( 'secreto' === $tipo ) {
				$hay = ! empty( $o[ $k ] );
				echo '<input type="password" class="regular-text" autocomplete="new-password" id="ca-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '" value="" placeholder="' . ( $hay ? '•••••• guardada' : '' ) . '">';
				if ( $hay ) {
					echo ' <label><input type="checkbox" name="cobra_ajustes[' . esc_attr( $k ) . '_borrar]" value="1"> Borrar</label>';
				}
			} else {
				echo '<input type="text" class="regular-text" id="ca-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $o[ $k ] ?? '' ) . '">';
			}
			if ( $c[1] ) {
				echo '<p class="description">' . esc_html( $c[1] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	submit_button( 'Guardar ajustes' );
	echo '</form>';
	do_action( 'cobra_ajustes_despues' );
	echo '</div>';
}

/** Enlace de WhatsApp listo para usar. */
function cobra_whatsapp_url( $texto = '' ) {
	$n = cobra_ajuste( 'whatsapp' );
	if ( ! $n ) {
		return '';
	}
	$t = $texto ? $texto : cobra_ajuste( 'whatsapp_texto', 'Hola Cobra Producciones' );
	return 'https://wa.me/' . $n . '?text=' . rawurlencode( $t );
}
