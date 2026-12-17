<?php
/**
 * Tipos de contenido y taxonomías.
 * Eventos, combates, sponsors y solicitudes (y boxeadores, si se activan) usan la capacidad "cobra_item"
 * (solo Administrador y Editor). Noticias (entradas) y álbumes quedan para Editor de prensa.
 */
defined( 'ABSPATH' ) || exit;

function cobra_etiquetas( $singular, $plural, $femenino = false ) {
	$nuevo = $femenino ? 'Nueva' : 'Nuevo';
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'add_new'            => 'Agregar ' . strtolower( $nuevo ),
		'add_new_item'       => 'Agregar ' . strtolower( $singular ),
		'new_item'           => $nuevo . ' ' . strtolower( $singular ),
		'edit_item'          => 'Editar ' . strtolower( $singular ),
		'view_item'          => 'Ver ' . strtolower( $singular ),
		'all_items'          => $plural,
		'search_items'       => 'Buscar ' . strtolower( $plural ),
		'not_found'          => 'No hay ' . strtolower( $plural ),
		'not_found_in_trash' => 'No hay ' . strtolower( $plural ) . ' en la papelera',
		'menu_name'          => $plural,
	);
}

add_action( 'init', 'cobra_registrar_tipos', 5 );
function cobra_registrar_tipos() {
	$cap = array( 'capability_type' => array( 'cobra_item', 'cobra_items' ), 'map_meta_cap' => true );

	register_post_type( 'cobra_evento', array_merge( $cap, array(
		'labels'        => cobra_etiquetas( 'Evento', 'Eventos' ),
		'public'        => true,
		'has_archive'   => 'eventos',
		'rewrite'       => array( 'slug' => 'eventos', 'with_front' => false ),
		'show_in_menu'  => 'cobra',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'show_in_rest'  => true,
	) ) );

	register_post_type( 'cobra_combate', array_merge( $cap, array(
		'labels'             => cobra_etiquetas( 'Combate', 'Combates' ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => 'cobra',
		'publicly_queryable' => false,
		'supports'           => array( 'title' ),
	) ) );

	// Cada transmisión tiene su página: /transmisiones/nombre/. La página
	// "Transmisiones" (/transmisiones/) es la portada de la sección.
	register_post_type( 'cobra_transmision', array_merge( $cap, array(
		'labels'        => cobra_etiquetas( 'Transmisión', 'Transmisiones', true ),
		'public'        => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'transmisiones', 'with_front' => false ),
		'show_in_menu'  => 'cobra',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'show_in_rest'  => true,
	) ) );

	if ( cobra_con_boxeadores() ) {
		register_post_type( 'cobra_boxeador', array_merge( $cap, array(
			'labels'        => cobra_etiquetas( 'Boxeador', 'Boxeadores' ),
			'public'        => true,
			'has_archive'   => 'boxeadores',
			'rewrite'       => array( 'slug' => 'boxeadores', 'with_front' => false ),
			'show_in_menu'  => 'cobra',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'show_in_rest'  => true,
		) ) );
	}

	register_post_type( 'cobra_clinica', array_merge( $cap, array(
		'labels'        => cobra_etiquetas( 'Clínica', 'Clínicas', true ),
		'public'        => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'clinica', 'with_front' => false ),
		'show_in_menu'  => 'cobra',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'show_in_rest'  => true,
	) ) );

	register_post_type( 'cobra_sponsor', array_merge( $cap, array(
		'labels'             => cobra_etiquetas( 'Sponsor', 'Sponsors' ),
		'public'             => false,
		'show_ui'            => true,
		'publicly_queryable' => false,
		'show_in_menu'  => 'cobra',
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
	) ) );

	// Álbumes: capacidad de entradas, así el Editor de prensa puede cargarlos.
	register_post_type( 'cobra_album', array(
		'labels'        => cobra_etiquetas( 'Álbum', 'Galería' ),
		'public'        => true,
		'has_archive'   => 'galeria',
		'rewrite'       => array( 'slug' => 'galeria', 'with_front' => false ),
		'show_in_menu'  => 'cobra',
		'supports'      => array( 'title', 'thumbnail' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'cobra_solicitud', array_merge( $cap, array(
		'labels'             => cobra_etiquetas( 'Solicitud', 'Solicitudes', true ),
		'public'             => false,
		'show_ui'            => true,
		'publicly_queryable' => false,
		'exclude_from_search' => true,
		'show_in_menu'  => 'cobra',
		'supports'           => array( 'title' ),
		'capabilities'       => array( 'create_posts' => 'do_not_allow' ),
	) ) );
}

add_action( 'init', 'cobra_registrar_taxonomias', 6 );
function cobra_registrar_taxonomias() {
	$caps = array(
		'manage_terms' => 'edit_cobra_items',
		'edit_terms'   => 'edit_cobra_items',
		'delete_terms' => 'edit_cobra_items',
		'assign_terms' => 'edit_cobra_items',
	);
	$base = array( 'hierarchical' => true, 'show_admin_column' => true, 'show_in_rest' => true, 'capabilities' => $caps );

	register_taxonomy( 'cobra_peso', cobra_con_boxeadores() ? array( 'cobra_boxeador', 'cobra_combate' ) : array( 'cobra_combate' ), array_merge( $base, array(
		'labels'  => array( 'name' => 'Categorías de peso', 'singular_name' => 'Categoría de peso', 'add_new_item' => 'Agregar categoría' ),
		'public'  => false,
		'show_ui' => true,
	) ) );

	register_taxonomy( 'cobra_modalidad', array( 'cobra_clinica' ), array_merge( $base, array(
		'labels'  => array( 'name' => 'Modalidades', 'singular_name' => 'Modalidad', 'add_new_item' => 'Agregar modalidad' ),
		'public'  => false,
		'show_ui' => true,
	) ) );

	register_taxonomy( 'cobra_tema', array( 'cobra_clinica' ), array_merge( $base, array(
		'hierarchical' => false,
		'labels'       => array( 'name' => 'Temas de clínica', 'singular_name' => 'Tema', 'add_new_item' => 'Agregar tema' ),
		'public'       => false,
		'show_ui'      => true,
	) ) );

	register_taxonomy( 'cobra_tipo_sponsor', array( 'cobra_sponsor' ), array_merge( $base, array(
		'labels'  => array( 'name' => 'Tipos de sponsor', 'singular_name' => 'Tipo de sponsor', 'add_new_item' => 'Agregar tipo' ),
		'public'  => false,
		'show_ui' => true,
	) ) );

	register_taxonomy( 'cobra_tipo_album', array( 'cobra_album' ), array(
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'labels'            => array( 'name' => 'Categorías de álbum', 'singular_name' => 'Categoría de álbum', 'add_new_item' => 'Agregar categoría' ),
		'public'            => true,
		'rewrite'           => array( 'slug' => 'galeria/tipo', 'with_front' => false ),
	) );
}

/** Términos que el sitio necesita desde el primer día. */
function cobra_terminos_base() {
	$terminos = array(
		'cobra_peso'         => array( 'Mosca', 'Supermosca', 'Gallo', 'Supergallo', 'Pluma', 'Superpluma', 'Ligero', 'Superligero', 'Wélter', 'Superwélter', 'Mediano', 'Supermediano', 'Semipesado', 'Crucero', 'Pesado' ),
		'cobra_tipo_sponsor' => array( 'Principal', 'Oficial', 'Colaborador', 'Medio asociado' ),
		'cobra_tipo_album'   => array( 'Veladas', 'Pesajes', 'Entrenamientos', 'Clínicas' ),
		'cobra_tema'         => array( 'Preparación psicológica para la competencia', 'Ansiedad precompetitiva', 'Concentración y foco', 'Motivación', 'Confianza deportiva', 'Manejo de la presión', 'Visualización', 'Control emocional', 'Rutinas precompetitivas', 'Fortaleza mental', 'Manejo de la derrota', 'Recuperación psicológica', 'Corte de peso', 'Alimentación consciente y ansiedad por el peso', 'Comunicación entrenador-deportista' ),
	);
	foreach ( $terminos as $tax => $lista ) {
		foreach ( $lista as $orden => $nombre ) {
			if ( ! term_exists( $nombre, $tax ) ) {
				$t = wp_insert_term( $nombre, $tax );
				if ( ! is_wp_error( $t ) ) {
					update_term_meta( $t['term_id'], 'orden', $orden );
				}
			}
		}
	}

	$modalidades = array(
		array( 'Clínica grupal', 'Trabajo práctico con todo el equipo: herramientas de preparación mental aplicadas al entrenamiento y la competencia.', 'Para clubes, gimnasios, asociaciones y federaciones.' ),
		array( 'Taller', 'Sesiones enfocadas en una temática específica, como el manejo de la ansiedad precompetitiva o el corte de peso.', 'Para grupos de deportistas o entrenadores.' ),
		array( 'Charla', 'Una presentación para entender cómo la mente influye en el rendimiento y qué se puede trabajar.', 'Para deportistas, entrenadores, dirigentes o familias.' ),
		array( 'Sesión especial', 'Una actividad diseñada a medida según las necesidades de cada organización.', 'Para organizaciones con objetivos específicos.' ),
	);
	foreach ( $modalidades as $orden => $m ) {
		if ( ! term_exists( $m[0], 'cobra_modalidad' ) ) {
			$t = wp_insert_term( $m[0], 'cobra_modalidad', array( 'description' => $m[1] ) );
			if ( ! is_wp_error( $t ) ) {
				update_term_meta( $t['term_id'], 'para', $m[2] );
				update_term_meta( $t['term_id'], 'orden', $orden );
			}
		}
	}
}

/** Términos ordenados por el campo "orden". */
function cobra_terminos( $tax ) {
	$t = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
	if ( is_wp_error( $t ) ) {
		return array();
	}
	usort( $t, function ( $a, $b ) {
		$oa = get_term_meta( $a->term_id, 'orden', true );
		$ob = get_term_meta( $b->term_id, 'orden', true );
		$oa = '' === $oa ? 999 : (int) $oa;
		$ob = '' === $ob ? 999 : (int) $ob;
		return $oa === $ob ? strcasecmp( $a->name, $b->name ) : $oa - $ob;
	} );
	return $t;
}

// Sin perfiles de boxeadores: los enlaces antiguos a /boxeadores/ llevan a Eventos.
add_action( 'template_redirect', function () {
	if ( cobra_con_boxeadores() || ! is_404() ) {
		return;
	}
	$ruta = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $base && 0 === strpos( $ruta, $base . '/' ) ) {
		$ruta = substr( $ruta, strlen( $base ) + 1 );
	}
	if ( 'boxeadores' === $ruta || 0 === strpos( $ruta, 'boxeadores/' ) ) {
		wp_safe_redirect( get_post_type_archive_link( 'cobra_evento' ), 301 );
		exit;
	}
} );
