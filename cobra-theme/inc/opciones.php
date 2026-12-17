<?php
/**
 * Apariencia › Portada Cobra: textos e imágenes de la portada, banner superior.
 * Redes, WhatsApp y correo están en Cobra › Ajustes (plugin Cobra Core).
 */
defined( 'ABSPATH' ) || exit;

function cobra_t_opciones_campos() {
	return array(
		'Banner superior' => array(
			'banner_texto' => array( 'Texto del banner', 'text', '', 'Aparece sobre la cabecera en todo el sitio. Vacío = sin banner. Ej: Entradas a la venta para la próxima velada.' ),
			'banner_url'   => array( 'Enlace del banner', 'text', '', '' ),
		),
		'Hero' => array(
			'hero_l1'     => array( 'Línea 1', 'text', 'Boxeo que', '' ),
			'hero_l2'     => array( 'Línea 2', 'text', 'se vive.', '' ),
			'hero_l3'     => array( 'Línea 3 (roja)', 'text', 'Eventos que', '' ),
			'hero_l4'     => array( 'Línea 4 (roja)', 'text', 'dejan huella.', '' ),
			'hero_bajada' => array( 'Bajada', 'textarea', 'Cobra Producciones es una promotora de boxeo profesional y productora de eventos deportivos en Chile.', '' ),
			'hero_imagen' => array( 'Foto de fondo', 'imagen', '', 'Horizontal, mínimo 1920 px de ancho.' ),
			'hero_aviso'  => array( 'Texto del botón "próximo evento" cuando no hay fecha', 'text', 'Avísame cuando salgan las entradas', '' ),
		),
		'Nosotros (filosofía)' => array(
			'cita'    => array( 'Frase de marca', 'text', 'Donde el boxeo se transforma en *espectáculo, desarrollo y oportunidades.*', 'Lo que va entre *asteriscos* sale en rojo.' ),
			'intro'   => array( 'Texto', 'textarea', 'Cobra Producciones nace desde el boxeo y para el boxeo: desarrolla eventos profesionales, potencia nuevos talentos y genera oportunidades para boxeadores que buscan proyectar sus carreras dentro y fuera de Chile.', '' ),
			'valores' => array( 'Valores', 'textarea', "Coraje | Enfrentar desafíos y promover oportunidades competitivas.\nEstrategia | Planificación, criterio deportivo y producción profesional.\nAgresividad deportiva | Energía, intensidad y determinación dentro del marco del deporte.\nFortaleza mental | Preparación, disciplina, resiliencia y control emocional.\nCorazón incansable | Compromiso, perseverancia y pasión por el boxeo.", 'Uno por línea: Título | texto' ),
		),
		'Transmisiones' => array(
			'tx_titulo'       => array( 'Título', 'text', 'Cobra en vivo', 'Canales, en vivo y próxima transmisión: Cobra › Transmisiones.' ),
			'tx_bajada'       => array( 'Bajada', 'textarea', 'Las veladas de Cobra en vivo por Twitch, Kick y YouTube: la previa, los pesajes y la cartelera completa, estés donde estés.', '' ),
			'tx_marcas'       => array( 'Llamado a marcas: título', 'text', 'Tu marca en la transmisión', '' ),
			'tx_marcas_texto' => array( 'Llamado a marcas: texto', 'textarea', 'Placas, menciones en el relato, segmentos auspiciados e integración en la emisión en vivo.', '' ),
		),
		'Clínicas' => array(
			'cli_titulo' => array( 'Título', 'text', 'El rendimiento también se entrena', '' ),
			'cli_bajada' => array( 'Bajada', 'textarea', 'Clínicas de Psicología del Deporte aplicadas al boxeo y a los deportes de combate, para gimnasios, clubes, federaciones y organizaciones deportivas.', '' ),
			'cli_temas'  => array( 'Temáticas destacadas', 'textarea', "Ansiedad precompetitiva\nConcentración y foco\nControl emocional\nVisualización\nRutinas precompetitivas\nManejo de la derrota\nCorte de peso\nComunicación entrenador-deportista", 'Una por línea. La lista completa del formulario está en Clínicas › Temas.' ),
		),
		'Cristián Salas (página Nosotros)' => array(
			'cri_nombre' => array( 'Nombre', 'text', 'Cristián “La Cobra” Salas', '' ),
			'cri_roles'  => array( 'Roles', 'text', 'Exboxeador profesional, Psicólogo del deporte, Comentarista, Promotor', 'Separados por coma.' ),
			'cri_texto'  => array( 'Texto', 'textarea', 'Su experiencia dentro del ring, su comprensión de la mente del deportista y su visión del boxeo desde la competencia, la comunicación y la promoción respaldan el trabajo de Cobra Producciones.', '' ),
			'cri_foto'   => array( 'Retrato', 'imagen', '', 'Vertical (4:5).' ),
		),
		'Sponsors' => array(
			'spo_titulo'     => array( 'Título', 'text', 'Auspicia el boxeo con Cobra', '' ),
			'spo_bajada'     => array( 'Bajada', 'textarea', 'Tu marca junto a la disciplina, la superación y el esfuerzo, antes, durante y después de cada velada.', '' ),
			'spo_beneficios' => array( 'Beneficios', 'textarea', "Afiches y redes | Tu logo en la gráfica oficial y en la difusión del evento.\nRing y recinto | Presencia en esquineros, lona, backings y activaciones.\nTransmisiones | Placas, menciones e integración en la emisión.\nPor combate | Asocia tu marca a una pelea o segmento destacado.", 'Uno por línea: Título | texto' ),
		),
		'Contacto' => array(
			'con_titulo' => array( 'Título', 'text', 'Hablemos de boxeo', '' ),
			'con_bajada' => array( 'Bajada', 'textarea', 'Boxeadores, managers, medios, sponsors y organizaciones deportivas. Elige el motivo y te respondemos a la brevedad.', '' ),
		),
		'Pie de página' => array(
			'pie_frase' => array( 'Frase', 'text', 'Donde el boxeo se transforma en espectáculo, desarrollo y oportunidades.', '' ),
			'pie_linea' => array( 'Segunda línea', 'text', 'Fundada por Cristián “La Cobra” Salas.', '' ),
		),
	);
}

function cobra_opcion( $clave ) {
	static $o = null;
	if ( null === $o ) {
		$o = get_option( 'cobra_portada', array() );
	}
	if ( isset( $o[ $clave ] ) && '' !== $o[ $clave ] ) {
		return $o[ $clave ];
	}
	foreach ( cobra_t_opciones_campos() as $g ) {
		if ( isset( $g[ $clave ] ) ) {
			return $g[ $clave ][2];
		}
	}
	return '';
}

/** "Título | texto" por línea → array de pares. */
function cobra_opcion_pares( $clave ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\n/', (string) cobra_opcion( $clave ) ) as $l ) {
		$p = array_map( 'trim', explode( '|', $l, 2 ) );
		if ( '' !== $p[0] ) {
			$out[] = array( $p[0], isset( $p[1] ) ? $p[1] : '' );
		}
	}
	return $out;
}

function cobra_opcion_lineas( $clave ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) cobra_opcion( $clave ) ) ) ) );
}

// Con el plugin activo vive en Cobra › Portada; sin él, en Apariencia.
add_action( 'admin_menu', function () {
	if ( function_exists( 'cobra_menu_orden' ) ) {
		add_submenu_page( 'cobra', 'Textos del sitio', 'Textos del sitio', 'edit_theme_options', 'cobra-portada', 'cobra_t_opciones_pagina' );
	} else {
		add_theme_page( 'Portada Cobra', 'Portada Cobra', 'edit_theme_options', 'cobra-portada', 'cobra_t_opciones_pagina' );
	}
}, 11 );

add_action( 'admin_init', function () {
	register_setting( 'cobra_portada', 'cobra_portada', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( cobra_t_opciones_campos() as $g ) {
				foreach ( $g as $k => $c ) {
					$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
					if ( 'textarea' === $c[1] ) {
						$v = sanitize_textarea_field( $v );
					} elseif ( 'imagen' === $c[1] ) {
						$v = absint( $v );
					} elseif ( substr( $k, -4 ) === '_url' ) {
						$v = esc_url_raw( $v );
					} else {
						$v = sanitize_text_field( $v );
					}
					// Si es igual al texto por defecto no se guarda: así futuras mejoras del tema se ven.
					$out[ $k ] = ( (string) $v === (string) $c[2] ) ? '' : $v;
				}
			}
			return $out;
		},
	) );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( isset( $_GET['page'] ) && 'cobra-portada' === $_GET['page'] ) { // phpcs:ignore
		wp_enqueue_media();
	}
} );

function cobra_t_opciones_pagina() {
	echo '<div class="wrap"><h1>Textos del sitio</h1><p>Textos de la portada y de las páginas Nosotros, Clínicas, Sponsors y Contacto. Lo que dejes vacío vuelve al texto original del diseño.</p><form method="post" action="options.php">';
	settings_fields( 'cobra_portada' );
	foreach ( cobra_t_opciones_campos() as $grupo => $campos ) {
		echo '<h2>' . esc_html( $grupo ) . '</h2><table class="form-table" role="presentation"><tbody>';
		foreach ( $campos as $k => $c ) {
			$v = cobra_opcion( $k );
			$n = 'cobra_portada[' . $k . ']';
			echo '<tr><th scope="row"><label for="cp-' . esc_attr( $k ) . '">' . esc_html( $c[0] ) . '</label></th><td>';
			if ( 'textarea' === $c[1] ) {
				echo '<textarea class="large-text" rows="' . ( substr_count( $v, "\n" ) > 2 ? 6 : 3 ) . '" id="cp-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '">' . esc_textarea( $v ) . '</textarea>';
			} elseif ( 'imagen' === $c[1] ) {
				$url = $v ? wp_get_attachment_image_url( (int) $v, 'medium' ) : '';
				echo '<div class="cobra-img"><input type="hidden" id="cp-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
				echo '<img src="' . esc_url( $url ) . '" alt="" style="max-width:240px;display:' . ( $url ? 'block' : 'none' ) . ';margin-bottom:8px">';
				echo '<button type="button" class="button cobra-img-elegir">Elegir imagen</button> <button type="button" class="button-link cobra-img-quitar">Quitar</button></div>';
			} else {
				echo '<input type="text" class="regular-text" id="cp-' . esc_attr( $k ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
			}
			if ( $c[3] ) {
				echo '<p class="description">' . esc_html( $c[3] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	submit_button( 'Guardar portada' );
	echo '</form></div>';
	?>
	<script>
	jQuery(function ($) {
		$('.cobra-img').each(function () {
			var c = $(this), inp = c.find('input'), img = c.find('img'), m;
			c.find('.cobra-img-elegir').on('click', function () {
				if (!m) {
					m = wp.media({ title: 'Elegir imagen', library: { type: 'image' }, multiple: false });
					m.on('select', function () {
						var a = m.state().get('selection').first().toJSON();
						inp.val(a.id);
						img.attr('src', (a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url)).show();
					});
				}
				m.open();
			});
			c.find('.cobra-img-quitar').on('click', function () { inp.val(''); img.hide(); });
		});
	});
	</script>
	<?php
}
