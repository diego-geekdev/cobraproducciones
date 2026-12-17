<?php
/**
 * Tema Cobra · funciones.
 * El contenido (eventos, transmisiones, etc.) lo registra el plugin Cobra Core; el tema lo muestra.
 */
defined( 'ABSPATH' ) || exit;

define( 'COBRA_TEMA_VERSION', '1.3.0' );

require_once get_template_directory() . '/inc/opciones.php';
require_once get_template_directory() . '/inc/plantilla.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'cobra', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 400, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'principal' => 'Menú principal',
		'pie'       => 'Menú del pie',
		'legal'     => 'Enlaces legales (pie)',
	) );

	add_image_size( 'cobra-afiche', 800, 1000, true );
	add_image_size( 'cobra-retrato', 720, 900, true );
	add_image_size( 'cobra-foto', 900, 900, true );
	add_image_size( 'cobra-noticia', 900, 560, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	$u = get_template_directory_uri() . '/assets/';
	wp_enqueue_style( 'cobra-fuentes', 'https://fonts.googleapis.com/css2?family=Anton&family=Work+Sans:wght@400;500;600;700&display=swap', array(), null ); // phpcs:ignore
	wp_enqueue_style( 'cobra-estilos', $u . 'css/estilos.css', array(), COBRA_TEMA_VERSION );
	wp_enqueue_style( 'cobra-wp', $u . 'css/wp.css', array( 'cobra-estilos' ), COBRA_TEMA_VERSION );
	wp_enqueue_style( 'cobra-paginas', $u . 'css/paginas.css', array( 'cobra-wp' ), COBRA_TEMA_VERSION );
	wp_enqueue_script( 'cobra-sitio', $u . 'js/sitio.js', array(), COBRA_TEMA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular( 'post' ) && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_filter( 'wp_resource_hints', function ( $urls, $tipo ) {
	if ( 'preconnect' === $tipo ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

// Ícono del sitio por defecto (símbolo rojo) si no se configuró uno.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/simbolo-rojo.png' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#000000">' . "\n";
}, 2 );

add_filter( 'excerpt_length', function () {
	return 22;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

// Clase en <body> para estilos de páginas internas.
add_filter( 'body_class', function ( $c ) {
	if ( ! is_front_page() ) {
		$c[] = 'interna';
	}
	return $c;
} );

// Aviso en el panel si falta el plugin.
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'cobra_eventos' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-error"><p><strong>Tema Cobra:</strong> activa el plugin <em>Cobra Core</em> para cargar eventos, transmisiones, clínicas y formularios.</p></div>';
	}
} );

/**
 * Crea las páginas del sitio (Nosotros, Clínicas, Sponsors, Prensa, Noticias, Contacto)
 * y una portada estática, una sola vez. Si una página ya existe no se toca.
 */
function cobra_t_crear_paginas() {
	foreach ( cobra_t_paginas() as $slug => $p ) {
		$pag = get_page_by_path( $slug );
		if ( ! $pag ) {
			$id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_name'    => $slug,
				'post_content' => cobra_t_contenido_inicial( $slug ),
				'post_excerpt' => cobra_t_bajada_inicial( $slug ),
			) );
		} else {
			$id = $pag->ID;
		}
		if ( $id && ! is_wp_error( $id ) && $p[1] && ! get_post_meta( $id, '_wp_page_template', true ) ) {
			update_post_meta( $id, '_wp_page_template', $p[1] );
		}
		if ( 'noticias' === $slug && $id && ! is_wp_error( $id ) ) {
			$noticias = $id;
		}
	}

	// Portada estática: así "Noticias" puede tener su propia página.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		$inicio = get_page_by_path( 'inicio' );
		$id     = $inicio ? $inicio->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Inicio', 'post_name' => 'inicio' ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'page_on_front', $id );
			update_option( 'show_on_front', 'page' );
		}
	}
	if ( ! empty( $noticias ) && ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $noticias );
	}
	update_option( 'cobra_tema_paginas', COBRA_TEMA_VERSION );
}
add_action( 'after_switch_theme', 'cobra_t_crear_paginas' );
add_action( 'admin_init', function () {
	if ( get_option( 'cobra_tema_paginas' ) !== COBRA_TEMA_VERSION && current_user_can( 'edit_pages' ) ) {
		cobra_t_crear_paginas();
	}
} );

function cobra_t_bajada_inicial( $slug ) {
	$b = array(
		'nosotros' => 'Una promotora de boxeo profesional y productora de eventos deportivos, fundada por Cristián “La Cobra” Salas.',
		'clinicas' => 'Psicología del deporte aplicada al boxeo y a los deportes de combate.',
		'transmisiones' => 'Las veladas de Cobra en vivo por Twitch, Kick y YouTube.',
		'sponsors' => 'Tu marca junto a la disciplina, la superación y el esfuerzo, antes, durante y después de cada velada.',
		'prensa'   => 'Noticias, resultados, comunicados y fotos de cada velada.',
		'contacto' => 'Boxeadores, managers, medios, sponsors y organizaciones deportivas. Elige el motivo y te respondemos a la brevedad.',
	);
	return isset( $b[ $slug ] ) ? $b[ $slug ] : '';
}

function cobra_t_contenido_inicial( $slug ) {
	if ( 'nosotros' !== $slug ) {
		return '';
	}
	return "<!-- wp:heading -->\n<h2>Nuestra visión</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:paragraph -->\n<p>Desarrollar una plataforma de promoción de boxeo profesional capaz de generar eventos atractivos para el público, los medios, los boxeadores y las empresas.</p>\n<!-- /wp:paragraph -->\n\n"
		. "<!-- wp:heading -->\n<h2>Lo que hacemos</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:list -->\n<ul><li>Creamos eventos profesionales y combates competitivos.</li><li>Potenciamos nuevos talentos y trabajamos con boxeadores consolidados.</li><li>Facilitamos la internacionalización de boxeadores chilenos.</li><li>Creamos oportunidades comerciales para sponsors.</li><li>Vinculamos deporte, espectáculo y comunicación.</li><li>Incorporamos el trabajo multidisciplinario al desarrollo del boxeador.</li></ul>\n<!-- /wp:list -->";
}
