<?php
/**
 * Contenido inicial: carga en un clic los eventos, combates, boxeadores, sponsors,
 * noticias y fotos del prototipo v4, para presentar el sitio y luego editarlos.
 * Todo lo creado queda marcado con _cobra_demo y se puede enviar a la papelera.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'cobra_ajustes_despues', function () {
	$hay = get_posts( array( 'post_type' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_cobra_demo', 'post_status' => 'any' ) );
	echo '<hr><h2>Contenido inicial</h2>';
	if ( isset( $_GET['cobra_demo'] ) ) { // phpcs:ignore
		echo '<div class="notice notice-success inline"><p>' . ( 'cargado' === $_GET['cobra_demo'] ? 'Contenido inicial cargado. Revísalo en Eventos, Boxeadores y Galería.' : 'Contenido inicial enviado a la papelera.' ) . '</p></div>'; // phpcs:ignore
	}
	echo '<p>Carga los eventos, boxeadores, sponsors, noticias y fotos del prototipo para partir con el sitio armado. Después se editan o reemplazan normalmente.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin-right:12px">';
	wp_nonce_field( 'cobra_demo' );
	echo '<input type="hidden" name="action" value="cobra_demo_cargar">';
	submit_button( $hay ? 'Volver a cargar lo que falte' : 'Cargar contenido inicial', 'secondary', 'submit', false );
	echo '</form>';
	if ( $hay ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block" onsubmit="return confirm(\'¿Enviar a la papelera todo el contenido inicial? Lo que hayas creado tú no se toca.\')">';
		wp_nonce_field( 'cobra_demo' );
		echo '<input type="hidden" name="action" value="cobra_demo_quitar">';
		submit_button( 'Enviar contenido inicial a la papelera', 'delete', 'submit', false );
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

/** Crea un post si no existe uno igual (mismo tipo y título). */
function cobra_demo_post( $tipo, $titulo, $args = array(), $meta = array(), $imagen = 0 ) {
	$existe = get_posts( array( 'post_type' => $tipo, 'title' => $titulo, 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'any' ) );
	if ( $existe ) {
		return (int) $existe[0];
	}
	$id = wp_insert_post( array_merge( array( 'post_type' => $tipo, 'post_title' => $titulo, 'post_status' => 'publish' ), $args ) );
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_cobra_demo', 1 );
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
	return $id;
}

function cobra_demo_cargar() {
	@set_time_limit( 300 ); // phpcs:ignore

	// Sponsors.
	$sponsors = array();
	foreach ( array( 'Kinedlife', 'Orangu Sport', 'RPM Chile', 'Pincheira Taller de Impresión', 'Agrosan', 'Transportes Pierattini', 'Olymphus', 'Everlast', 'Crest', '100% Deportes', 'Smile' ) as $i => $s ) {
		$sponsors[ $s ] = cobra_demo_post( 'cobra_sponsor', $s, array( 'menu_order' => $i ) );
	}

	// Fotos.
	$fotos = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$fotos[ $i ] = cobra_demo_imagen( 'galeria-' . $i . '.jpg', $i <= 4 ? 'Velada Los 4 Fantásticos' : 'Gran final Los 4 Fantásticos' );
	}
	$album = cobra_demo_post( 'cobra_album', 'Los 4 Fantásticos', array(), array( 'fotos' => implode( ',', array_filter( $fotos ) ), 'fecha' => '2024-11-16' ), $fotos[1] );
	$t     = get_term_by( 'name', 'Veladas', 'cobra_tipo_album' );
	if ( $t ) {
		wp_set_object_terms( $album, array( $t->term_id ), 'cobra_tipo_album' );
	}

	// Boxeadores.
	$acevedo   = cobra_demo_post( 'cobra_boxeador', 'J. L. Acevedo', array( 'post_content' => '' ), array( 'pais' => 'Chile', 'orden' => 1, 'album' => $album ), cobra_demo_imagen( 'boxeador-1.jpg', 'J. L. Acevedo' ) );
	$arcoverde = cobra_demo_post( 'cobra_boxeador', 'A. Arcoverde', array(), array( 'orden' => 2 ) );

	// Eventos.
	$final = cobra_demo_post( 'cobra_evento', 'Final Super 4', array(
		'post_excerpt' => 'Homenaje a Martín Vargas · Título de Campeón de Chile de boxeo profesional',
		'post_content' => "<!-- wp:paragraph -->\n<p>La Final Super 4 cerró el campeonato con una noche de boxeo profesional en el Teatro La Cúpula del Parque O'Higgins, con el título de Campeón de Chile en juego y un homenaje a Martín Vargas.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Muhammad Ali Jr. acompañó la velada como invitado de honor.</p>\n<!-- /wp:paragraph -->",
	), array(
		'fecha'        => '2025-10-04T19:00',
		'lugar'        => "Teatro La Cúpula, Parque O'Higgins",
		'ciudad'       => 'Santiago',
		'lugar_nota'   => '200 estacionamientos disponibles',
		'entradas'     => 'Ticketmaster',
		'titulo_juego' => 'Campeón de Chile',
		'invitado'     => 'Muhammad Ali Jr.',
		'homenaje'     => 'Martín Vargas',
		'sponsors'     => array_values( array_filter( array( $sponsors['Kinedlife'], $sponsors['Agrosan'], $sponsors['RPM Chile'], $sponsors['Pincheira Taller de Impresión'], $sponsors['Orangu Sport'], $sponsors['Smile'] ) ) ),
		'album'        => $album,
	), cobra_demo_imagen( 'afiche-final-super4.png', 'Afiche de la Final Super 4 y homenaje a Martín Vargas' ) );

	$super4 = cobra_demo_post( 'cobra_evento', 'Super 4', array(), array(
		'fecha'  => '2025-06-07T20:00',
		'lugar'  => 'Club México',
		'ciudad' => 'Santiago',
	), cobra_demo_imagen( 'afiche-super4.png', 'Afiche de Super 4' ) );

	cobra_demo_post( 'cobra_evento', 'Gran final Los 4 Fantásticos', array(), array(
		'fecha'  => '2024-11-16T20:00',
		'lugar'  => 'Club México',
		'ciudad' => 'Santiago',
		'album'  => $album,
	), cobra_demo_imagen( 'afiche-4f-final.png', 'Afiche de la Gran Final Los 4 Fantásticos' ) );

	cobra_demo_post( 'cobra_evento', 'Los 4 Fantásticos', array(), array(
		'fecha'  => '2024-08-31T20:00',
		'lugar'  => 'Club México',
		'ciudad' => 'Santiago',
	), cobra_demo_imagen( 'afiche-4f.png', 'Afiche de Los 4 Fantásticos' ) );

	$prox = cobra_demo_post( 'cobra_evento', 'Próxima velada Cobra', array(
		'post_excerpt' => 'Boxeo profesional en Santiago. Fecha, recinto y cartelera por anunciar.',
	), array(
		'ciudad'    => 'Santiago',
		'lugar'     => 'Recinto por confirmar',
		'entradas'  => 'A la venta pronto',
		'estado'    => 'proximamente',
		'destacado' => '1',
	) );

	// Combates.
	cobra_demo_post( 'cobra_combate', 'J. L. Acevedo vs A. Arcoverde', array(), array( 'evento' => $super4, 'tipo' => 'estelar', 'orden' => 1, 'boxeador_a' => $acevedo, 'boxeador_b' => $arcoverde ) );
	cobra_demo_post( 'cobra_combate', 'Final Super 4 · Título de Campeón de Chile', array(), array( 'evento' => $final, 'tipo' => 'final', 'orden' => 1, 'titulo' => 'Campeón de Chile' ) );
	cobra_demo_post( 'cobra_combate', 'Final Super 4 · Semifondo', array(), array( 'evento' => $final, 'tipo' => 'semifondo', 'orden' => 2 ) );
	cobra_demo_post( 'cobra_combate', 'Final Super 4 · Preliminar', array(), array( 'evento' => $final, 'tipo' => 'preliminar', 'orden' => 3 ) );
	cobra_demo_post( 'cobra_combate', 'Próxima velada · Pelea estelar', array(), array( 'evento' => $prox, 'tipo' => 'estelar', 'orden' => 1, 'nombre_a' => 'Por anunciar', 'nombre_b' => 'Por anunciar' ) );

	// Noticias.
	$cat = cobra_demo_categoria( 'Eventos' );
	$pre = cobra_demo_categoria( 'Prensa' );
	$cli = cobra_demo_categoria( 'Clínicas' );
	$noticias = array(
		array( 'Final Super 4: así se vivió la noche en el Teatro La Cúpula', 'Título de Campeón de Chile en juego y homenaje a Martín Vargas.', '2025-10-05 10:00:00', $cat, 3 ),
		array( 'Muhammad Ali Jr., invitado de honor de la Final Super 4', 'El hijo de la leyenda acompañó la velada organizada por Cobra.', '2025-09-20 10:00:00', $pre, 5 ),
		array( 'El rendimiento también se entrena: clínicas para clubes y gimnasios', 'Cómo solicitar una clínica de Psicología del Deporte con Cobra.', '2025-08-12 10:00:00', $cli, 1 ),
	);
	foreach ( $noticias as $n ) {
		$id = cobra_demo_post( 'post', $n[0], array(
			'post_excerpt'  => $n[1],
			'post_content'  => "<!-- wp:paragraph -->\n<p>" . esc_html( $n[1] ) . " Texto de ejemplo: reemplázalo por la nota completa.</p>\n<!-- /wp:paragraph -->",
			'post_date'     => $n[2],
			'post_category' => array_filter( array( (int) $n[3] ) ),
		), array(), $fotos[ $n[4] ] );
		unset( $id );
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
