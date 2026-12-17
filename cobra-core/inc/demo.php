<?php
/**
 * Contenido de Cobra: carga en un clic los eventos realizados, sponsors, noticias
 * y fotos reales (afiches oficiales y fotos de las veladas 2024-2025).
 * Todo lo creado queda marcado con _cobra_demo y se puede enviar a la papelera.
 * Volver a cargarlo actualiza solo lo que nadie ha editado desde entonces.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'cobra_ajustes_despues', function () {
	$hay = get_posts( array( 'post_type' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_cobra_demo', 'post_status' => 'any' ) );
	echo '<hr><h2>Contenido de Cobra</h2>';
	if ( isset( $_GET['cobra_demo'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success inline"><p>' . ( 'cargado' === $_GET['cobra_demo'] ? 'Contenido cargado. Revísalo en Eventos, Noticias y Galería.' : 'Contenido enviado a la papelera.' ) . '</p></div>'; // phpcs:ignore
	}
	echo '<p>Carga los eventos realizados (Los 4 Fantásticos, Gran Final, Super 4 y Final Super 4) con sus afiches, sponsors, noticias y fotos reales. Si ya estaba cargado, actualiza lo que nadie ha editado; lo que tú cambiaste no se toca.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin-right:12px">';
	wp_nonce_field( 'cobra_demo' );
	echo '<input type="hidden" name="action" value="cobra_demo_cargar">';
	submit_button( $hay ? 'Actualizar contenido de Cobra' : 'Cargar contenido de Cobra', 'secondary', 'submit', false );
	echo '</form>';
	if ( $hay ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block" onsubmit="return confirm(\'¿Enviar a la papelera todo el contenido cargado con este botón? Lo que hayas creado tú no se toca.\')">';
		wp_nonce_field( 'cobra_demo' );
		echo '<input type="hidden" name="action" value="cobra_demo_quitar">';
		submit_button( 'Enviar ese contenido a la papelera', 'delete', 'submit', false );
		echo '</form>';
	}
} );

add_action( 'admin_post_cobra_demo_cargar', function () {
	check_admin_referer( 'cobra_demo' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sin permiso.' );
	}
	cobra_demo_cargar();
	wp_safe_redirect( admin_url( 'admin.php?page=cobra-ajustes&cobra_demo=cargado' ) );
	exit;
} );

add_action( 'admin_post_cobra_demo_quitar', function () {
	check_admin_referer( 'cobra_demo' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sin permiso.' );
	}
	$ids = get_posts( array( 'post_type' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_cobra_demo', 'post_status' => 'any' ) );
	foreach ( $ids as $id ) {
		if ( 'attachment' !== get_post_type( $id ) ) {
			wp_trash_post( $id );
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=cobra-ajustes&cobra_demo=quitado' ) );
	exit;
} );

/** Sube una imagen de cobra-core/demo/ a la biblioteca (una sola vez). */
function cobra_demo_imagen( $archivo, $alt = '' ) {
	$mapa = get_option( 'cobra_demo_imagenes', array() );
	if ( ! empty( $mapa[ $archivo ] ) && get_post( $mapa[ $archivo ] ) ) {
		return (int) $mapa[ $archivo ];
	}
	$ruta = COBRA_CORE_DIR . 'demo/' . $archivo;
	if ( ! file_exists( $ruta ) ) {
		return 0;
	}
	$subida = wp_upload_bits( $archivo, null, file_get_contents( $ruta ) ); // phpcs:ignore
	if ( ! empty( $subida['error'] ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tipo = wp_check_filetype( $subida['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $tipo['type'],
		'post_title'     => $alt ? $alt : pathinfo( $archivo, PATHINFO_FILENAME ),
		'post_status'    => 'inherit',
	), $subida['file'] );
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $subida['file'] ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	update_post_meta( $id, '_cobra_demo', 1 );
	$mapa[ $archivo ] = $id;
	update_option( 'cobra_demo_imagenes', $mapa, false );
	return $id;
}

/**
 * Crea un post si no existe uno igual (mismo tipo y título). Si ya existe y lo
 * cargó este botón sin que nadie lo haya editado después, lo actualiza con los
 * datos nuevos. Lo que Cobra haya editado o creado a mano no se toca.
 */
function cobra_demo_post( $tipo, $titulo, $args = array(), $meta = array(), $imagen = 0 ) {
	$existe = get_posts( array( 'post_type' => $tipo, 'title' => $titulo, 'numberposts' => 1, 'fields' => 'ids', 'post_status' => array( 'publish', 'draft', 'future', 'pending', 'private' ) ) );
	if ( $existe ) {
		$id      = (int) $existe[0];
		$cargado = get_post_meta( $id, '_cobra_demo_cargado', true );
		if ( ! get_post_meta( $id, '_cobra_demo', true ) || ( $cargado && get_post_field( 'post_modified_gmt', $id ) !== $cargado ) ) {
			return $id;
		}
		wp_update_post( array_merge( array( 'ID' => $id ), $args ) );
	} else {
		$id = wp_insert_post( array_merge( array( 'post_type' => $tipo, 'post_title' => $titulo, 'post_status' => 'publish' ), $args ) );
		if ( ! $id || is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_cobra_demo', 1 );
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_cobra_' . $k, $v );
	}
	if ( 'cobra_evento' === $tipo ) {
		$ts = 9999999999;
		if ( ! empty( $meta['fecha'] ) ) {
			$dt = date_create( $meta['fecha'], wp_timezone() );
			$ts = $dt ? $dt->getTimestamp() : $ts;
		}
		update_post_meta( $id, '_cobra_ts', $ts );
	}
	if ( $imagen ) {
		set_post_thumbnail( $id, $imagen );
	}
	clean_post_cache( $id );
	update_post_meta( $id, '_cobra_demo_cargado', get_post_field( 'post_modified_gmt', $id ) );
	return $id;
}

function cobra_demo_cargar() {
	@set_time_limit( 300 ); // phpcs:ignore

	cobra_demo_limpiar_ejemplos();

	// Sponsors, tal como aparecen en los afiches de cada evento.
	$sponsors = array();
	$lista    = array( 'Olymphus', 'Pincheira Taller de Impresión', 'LUS Hecho en Chile', 'Transportes Pierattini', '100% Deportes', 'E. Muñoz Abogada', 'Kinedlife', 'Kai Sport', 'Crest', 'Novo Trade', 'Orangu Sport', 'RPM Chile', 'Agrosan', 'Smile' );
	foreach ( $lista as $i => $nombre ) {
		$sponsors[ $nombre ] = cobra_demo_post( 'cobra_sponsor', $nombre, array( 'menu_order' => $i ) );
	}
	$sp = function ( $nombres ) use ( $sponsors ) {
		return array_values( array_filter( array_map( function ( $n ) use ( $sponsors ) {
			return isset( $sponsors[ $n ] ) ? $sponsors[ $n ] : 0;
		}, $nombres ) ) );
	};

	// Álbumes con las fotos de las veladas.
	$velada = array();
	for ( $i = 1; $i <= 8; $i++ ) {
		$velada[] = cobra_demo_imagen( sprintf( '4f-velada-%02d.jpg', $i ), 'Los 4 Fantásticos, 31 de agosto de 2024, Club México' );
	}
	$final = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$final[] = cobra_demo_imagen( sprintf( '4f-final-%02d.jpg', $i ), 'Gran Final Los 4 Fantásticos, 16 de noviembre de 2024, Club México' );
	}
	$final[] = cobra_demo_imagen( 'galeria-5.jpg', 'Gran Final Los 4 Fantásticos, 16 de noviembre de 2024, Club México' );
	$final[] = cobra_demo_imagen( 'galeria-6.jpg', 'Gran Final Los 4 Fantásticos, 16 de noviembre de 2024, Club México' );

	$album_velada = cobra_demo_post( 'cobra_album', 'Los 4 Fantásticos · Primera velada', array(), array( 'fotos' => implode( ',', array_filter( $velada ) ), 'fecha' => '2024-08-31' ), $velada[3] );
	$album_final  = cobra_demo_post( 'cobra_album', 'Gran Final Los 4 Fantásticos', array(), array( 'fotos' => implode( ',', array_filter( $final ) ), 'fecha' => '2024-11-16' ), $final[3] );
	$t = get_term_by( 'name', 'Veladas', 'cobra_tipo_album' );
	if ( $t ) {
		wp_set_object_terms( $album_velada, array( $t->term_id ), 'cobra_tipo_album' );
		wp_set_object_terms( $album_final, array( $t->term_id ), 'cobra_tipo_album' );
	}

	$p = function ( $texto ) {
		$html = '';
		foreach ( (array) $texto as $parrafo ) {
			$html .= "<!-- wp:paragraph -->\n<p>" . $parrafo . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return trim( $html );
	};

	// Eventos (datos de los afiches oficiales).
	$ev_4f = cobra_demo_post( 'cobra_evento', 'Los 4 Fantásticos', array(
		'post_excerpt' => 'Campeonato de boxeo profesional · Actividad en beneficio de Martín Vargas',
		'post_content' => $p( array(
			'Cobra Producciones abrió el campeonato de boxeo profesional Los 4 Fantásticos en el Club México de Santiago, en una noche en beneficio de Martín Vargas.',
		) ),
	), array(
		'fecha'      => '2024-08-31T20:00',
		'lugar'      => 'Club México',
		'ciudad'     => 'Santiago',
		'lugar_nota' => 'Av. Manuel Rodríguez Norte 827, Santiago',
		'entradas'   => 'Passline',
		'homenaje'   => 'Martín Vargas',
		'sponsors'   => $sp( array( 'Transportes Pierattini', 'LUS Hecho en Chile', 'Pincheira Taller de Impresión', '100% Deportes', 'Olymphus' ) ),
		'album'      => $album_velada,
	), cobra_demo_imagen( 'afiche-4f.png', 'Afiche de Los 4 Fantásticos, 31 de agosto de 2024' ) );

	$ev_4f_final = cobra_demo_post( 'cobra_evento', 'Gran final Los 4 Fantásticos', array(
		'post_excerpt' => 'Gran final del campeonato · En beneficio de Martín Vargas · Preliminares Selección Chilena vs Selección Argentina',
		'post_content' => $p( array(
			'La gran final del campeonato de boxeo profesional Los 4 Fantásticos se disputó en el Club México, otra vez en beneficio de Martín Vargas.',
			'Las peleas preliminares enfrentaron a la Selección Chilena con la Selección Argentina.',
		) ),
	), array(
		'fecha'      => '2024-11-16T20:00',
		'lugar'      => 'Club México',
		'ciudad'     => 'Santiago',
		'lugar_nota' => 'Av. Manuel Rodríguez Norte 827, Santiago',
		'entradas'   => 'Passline',
		'homenaje'   => 'Martín Vargas',
		'sponsors'   => $sp( array( 'Olymphus', 'E. Muñoz Abogada', 'Pincheira Taller de Impresión', 'LUS Hecho en Chile' ) ),
		'album'      => $album_final,
	), cobra_demo_imagen( 'afiche-4f-final.png', 'Afiche de la Gran Final Los 4 Fantásticos, 16 de noviembre de 2024' ) );

	$ev_super4 = cobra_demo_post( 'cobra_evento', 'Super 4', array(
		'post_excerpt' => 'Campeonato de boxeo profesional · Invitado especial: Martín Vargas',
		'post_content' => $p( array(
			'Super 4 reunió a cuatro boxeadores en un campeonato de boxeo profesional en el Club México, con Martín Vargas como invitado especial.',
			'La pelea destacada enfrentó a J. L. Acevedo (Argentina) y A. Arcoverde (Chile).',
		) ),
	), array(
		'fecha'      => '2025-06-07T19:00',
		'lugar'      => 'Club México',
		'ciudad'     => 'Santiago',
		'lugar_nota' => 'Av. Manuel Rodríguez Norte 827, Santiago',
		'entradas'   => 'Passline',
		'invitado'   => 'Martín Vargas',
		'sponsors'   => $sp( array( 'Kinedlife', 'Kai Sport', 'Crest', 'Pincheira Taller de Impresión', 'Novo Trade', 'Orangu Sport', 'RPM Chile' ) ),
	), cobra_demo_imagen( 'afiche-super4.png', 'Afiche de Super 4, 7 de junio de 2025' ) );

	$ev_final_s4 = cobra_demo_post( 'cobra_evento', 'Final Super 4', array(
		'post_excerpt' => 'Título de Chile · Homenaje a Martín Vargas · Invitado de honor: Muhammad Ali Jr.',
		'post_content' => $p( array(
			"La Final Super 4 cerró el campeonato en el Teatro La Cúpula del Parque O'Higgins, con el título de Chile de la Federación Chilena de Boxeo en juego y un homenaje a Martín Vargas.",
			'Muhammad Ali Jr. acompañó la velada como invitado de honor.',
		) ),
	), array(
		'fecha'        => '2025-10-04T19:00',
		'lugar'        => "Teatro La Cúpula, Parque O'Higgins",
		'ciudad'       => 'Santiago',
		'lugar_nota'   => '200 estacionamientos disponibles',
		'entradas'     => 'Ticketmaster',
		'titulo_juego' => 'Título de Chile',
		'invitado'     => 'Muhammad Ali Jr.',
		'homenaje'     => 'Martín Vargas',
		'sponsors'     => $sp( array( 'Orangu Sport', 'Kai Sport', 'Agrosan', 'Pincheira Taller de Impresión', 'Novo Trade', 'RPM Chile', 'Smile', 'Kinedlife' ) ),
	), cobra_demo_imagen( 'afiche-final-super4.png', 'Afiche de la Final Super 4, 4 de octubre de 2025' ) );

	// Vincula cada álbum con su evento.
	update_post_meta( $album_velada, '_cobra_evento', $ev_4f );
	update_post_meta( $album_final, '_cobra_evento', $ev_4f_final );

	$prox = cobra_demo_post( 'cobra_evento', 'Próxima velada Cobra', array(
		'post_excerpt' => 'Boxeo profesional en Santiago. Fecha, recinto y cartelera por anunciar.',
	), array(
		'ciudad'    => 'Santiago',
		'lugar'     => 'Recinto por confirmar',
		'entradas'  => 'A la venta pronto',
		'estado'    => 'proximamente',
		'destacado' => '1',
		'transmite' => '1',
	) );

	// Combates confirmados en los afiches.
	cobra_demo_post( 'cobra_combate', 'J. L. Acevedo vs A. Arcoverde', array(), array( 'evento' => $ev_super4, 'tipo' => 'estelar', 'orden' => 1, 'nombre_a' => 'J. L. Acevedo', 'nombre_b' => 'A. Arcoverde' ) );
	cobra_demo_post( 'cobra_combate', 'Próxima velada · Pelea estelar', array(), array( 'evento' => $prox, 'tipo' => 'estelar', 'orden' => 1, 'nombre_a' => 'Por anunciar', 'nombre_b' => 'Por anunciar' ) );

	// Noticias: los anuncios de cada evento, con los datos de sus afiches.
	$cat = cobra_demo_categoria( 'Eventos' );
	$cli = cobra_demo_categoria( 'Clínicas' );
	$noticias = array(
		array(
			'Los 4 Fantásticos: boxeo profesional en beneficio de Martín Vargas',
			'El campeonato parte el sábado 31 de agosto en el Club México.',
			array(
				'Cobra Producciones presenta Los 4 Fantásticos, campeonato de boxeo profesional que se realizará el sábado 31 de agosto de 2024 a las 20:00 horas en el Club México (Av. Manuel Rodríguez Norte 827, Santiago).',
				'La actividad es en beneficio de Martín Vargas. Entradas a la venta en Passline.',
			),
			'2024-08-20 10:00:00', $cat, $velada[2],
		),
		array(
			'Gran Final de Los 4 Fantásticos: 16 de noviembre en el Club México',
			'La final del campeonato, con preliminares entre las selecciones de Chile y Argentina.',
			array(
				'El campeonato Los 4 Fantásticos llega a su gran final el sábado 16 de noviembre de 2024 a las 20:00 horas en el Club México, en una nueva actividad en beneficio de Martín Vargas.',
				'Las peleas preliminares enfrentan a la Selección Chilena y la Selección Argentina. Entradas en Passline.',
			),
			'2024-11-05 10:00:00', $cat, $final[0],
		),
		array(
			'Super 4: J. L. Acevedo y A. Arcoverde, el 7 de junio en el Club México',
			'Campeonato de boxeo profesional con Martín Vargas como invitado especial.',
			array(
				'Cobra Producciones presenta Super 4, campeonato de boxeo profesional el sábado 7 de junio de 2025 a las 19:00 horas en el Club México.',
				'La cartelera tiene a J. L. Acevedo (Argentina) frente a A. Arcoverde (Chile), y Martín Vargas como invitado especial. Entradas en Passline.',
			),
			'2025-05-28 10:00:00', $cat, cobra_demo_imagen( 'afiche-super4.png', 'Afiche de Super 4, 7 de junio de 2025' ),
		),
		array(
			'Final Super 4: título de Chile y homenaje a Martín Vargas en el Teatro La Cúpula',
			'El sábado 4 de octubre, con Muhammad Ali Jr. como invitado de honor.',
			array(
				"La Final Super 4 se disputa el sábado 4 de octubre de 2025 a las 19:00 horas en el Teatro La Cúpula del Parque O'Higgins, con el título de Chile en juego y un homenaje a Martín Vargas.",
				'Muhammad Ali Jr. será el invitado de honor. Entradas en Ticketmaster; el recinto tiene 200 estacionamientos disponibles.',
			),
			'2025-09-20 10:00:00', $cat, cobra_demo_imagen( 'afiche-final-super4.png', 'Afiche de la Final Super 4, 4 de octubre de 2025' ),
		),
		array(
			'El rendimiento también se entrena: clínicas para clubes y gimnasios',
			'Clínicas de Psicología del Deporte aplicadas al boxeo y a los deportes de combate.',
			array(
				'Cobra Producciones realiza clínicas de Psicología del Deporte aplicadas al boxeo y a los deportes de combate, en gimnasios, clubes, federaciones y organizaciones deportivas.',
				'Se trabajan temas como la preparación psicológica para competir, el manejo de la ansiedad, la concentración y la fortaleza mental. Los clubes interesados pueden solicitarla desde la página Clínicas.',
			),
			'2025-08-12 10:00:00', $cli, $velada[0],
		),
	);
	foreach ( $noticias as $n ) {
		cobra_demo_post( 'post', $n[0], array(
			'post_excerpt'  => $n[1],
			'post_content'  => $p( array_map( 'esc_html', $n[2] ) ),
			'post_date'     => $n[3],
			'post_category' => array_filter( array( (int) $n[4] ) ),
		), array(), $n[5] );
	}
}

/**
 * Lo que traía la versión de prototipo y no está confirmado en el material de Cobra:
 * se envía a la papelera (solo si lo cargó este botón).
 */
function cobra_demo_limpiar_ejemplos() {
	$viejos = array(
		'post'           => array( 'Final Super 4: así se vivió la noche en el Teatro La Cúpula', 'Muhammad Ali Jr., invitado de honor de la Final Super 4' ),
		'cobra_combate'  => array( 'Final Super 4 · Título de Campeón de Chile', 'Final Super 4 · Semifondo', 'Final Super 4 · Preliminar' ),
		'cobra_album'    => array( 'Los 4 Fantásticos' ),
		'cobra_sponsor'  => array( 'Everlast' ),
		'cobra_boxeador' => array( 'J. L. Acevedo', 'A. Arcoverde' ),
	);
	foreach ( $viejos as $tipo => $titulos ) {
		foreach ( $titulos as $titulo ) {
			$ids = get_posts( array( 'post_type' => $tipo, 'title' => $titulo, 'numberposts' => -1, 'fields' => 'ids', 'post_status' => 'any', 'meta_key' => '_cobra_demo' ) );
			foreach ( $ids as $id ) {
				wp_trash_post( $id );
			}
		}
	}
}

function cobra_demo_categoria( $nombre ) {
	$t = get_term_by( 'name', $nombre, 'category' );
	if ( $t ) {
		return (int) $t->term_id;
	}
	$t = wp_insert_term( $nombre, 'category' );
	return is_wp_error( $t ) ? 0 : (int) $t['term_id'];
}
