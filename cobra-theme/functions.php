<?php
/**
 * Tema Cobra · funciones.
 * El contenido (eventos, boxeadores, etc.) lo registra el plugin Cobra Core; el tema lo muestra.
 */
defined( 'ABSPATH' ) || exit;

define( 'COBRA_TEMA_VERSION', '1.0.0' );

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
		echo '<div class="notice notice-error"><p><strong>Tema Cobra:</strong> activa el plugin <em>Cobra Core</em> para cargar eventos, boxeadores, clínicas y formularios.</p></div>';
	}
} );
