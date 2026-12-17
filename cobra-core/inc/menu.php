<?php
/**
 * Menú del panel: todo el contenido de Cobra en un solo lugar (Cobra › …),
 * igual que en Fundación ACEN. Noticias (entradas) también vive aquí y se
 * quitan del panel lo que el sitio no usa (Entradas suelto y Comentarios).
 */
defined( 'ABSPATH' ) || exit;

/** Orden del submenú Cobra. Lo que no esté en la lista queda al final. */
function cobra_menu_orden() {
	return array(
		'cobra',
		'edit.php?post_type=cobra_evento',
		'edit.php?post_type=cobra_combate',
		'edit.php?post_type=cobra_transmision',
		'cobra-transmisiones',
		'edit.php?post_type=cobra_boxeador',
		'edit.php?post_type=cobra_clinica',
		'edit.php?post_type=cobra_sponsor',
		'edit.php',
		'edit.php?post_type=cobra_album',
		'edit.php?post_type=cobra_solicitud',
		'cobra-listas',
		'cobra-portada',
		'cobra-ajustes',
	);
}

/** Listas (taxonomías) que se editan desde Cobra › Listas. */
function cobra_menu_listas() {
	return array(
		'cobra_peso'         => array( 'Categorías de peso', 'Para los combates de cada cartelera.' ),
		'cobra_modalidad'    => array( 'Modalidades de clínica', 'Clínica grupal, taller, charla…' ),
		'cobra_tema'         => array( 'Temas de clínica', 'Aparecen en el formulario de solicitud.' ),
		'cobra_tipo_sponsor' => array( 'Tipos de sponsor', 'Principal, oficial, colaborador…' ),
		'cobra_tipo_album'   => array( 'Categorías de la galería', 'Veladas, pesajes, entrenamientos…' ),
		'category'           => array( 'Categorías de noticias', 'Eventos, prensa, clínicas…' ),
	);
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Cobra', 'Cobra', 'edit_posts', 'cobra', 'cobra_panel_pagina', 'dashicons-shield', 3 );
	add_submenu_page( 'cobra', 'Panel de Cobra', 'Inicio', 'edit_posts', 'cobra', 'cobra_panel_pagina' );
}, 9 );

add_action( 'admin_menu', function () {
	add_submenu_page( 'cobra', 'Canales y en vivo', 'Canales y en vivo', 'edit_cobra_items', 'cobra-transmisiones', 'cobra_tx_pagina' );
	add_submenu_page( 'cobra', 'Noticias', 'Noticias', 'edit_posts', 'edit.php' );
	add_submenu_page( 'cobra', 'Listas y categorías', 'Listas', 'edit_posts', 'cobra-listas', 'cobra_listas_pagina' );
	add_submenu_page( 'cobra', 'Ajustes de Cobra', 'Ajustes', 'manage_options', 'cobra-ajustes', 'cobra_ajustes_pagina' );

	// Lo que ahora vive dentro de Cobra o el sitio no usa.
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'edit-comments.php' );
}, 11 );

// Orden del submenú y burbuja de solicitudes nuevas.
add_action( 'admin_menu', function () {
	global $submenu, $menu;
	if ( empty( $submenu['cobra'] ) ) {
		return;
	}
	$orden = array_flip( cobra_menu_orden() );
	usort( $submenu['cobra'], function ( $a, $b ) use ( $orden ) {
		$pa = isset( $orden[ $a[2] ] ) ? $orden[ $a[2] ] : 999;
		$pb = isset( $orden[ $b[2] ] ) ? $orden[ $b[2] ] : 999;
		return $pa - $pb;
	} );

	if ( function_exists( 'cobra_tx_en_vivo' ) && cobra_tx_en_vivo() ) {
		foreach ( $submenu['cobra'] as $i => $item ) {
			if ( 'edit.php?post_type=cobra_transmision' === $item[2] ) {
				$submenu['cobra'][ $i ][0] .= ' <span class="awaiting-mod" style="background:#e60613">En vivo</span>'; // phpcs:ignore
			}
		}
	}

	$n = cobra_solicitudes_nuevas();
	if ( $n ) {
		$burbuja = ' <span class="awaiting-mod">' . (int) $n . '</span>';
		foreach ( $submenu['cobra'] as $i => $item ) {
			if ( 'edit.php?post_type=cobra_solicitud' === $item[2] ) {
				$submenu['cobra'][ $i ][0] .= $burbuja; // phpcs:ignore
			}
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'cobra' === $item[2] ) {
				$menu[ $i ][0] .= $burbuja; // phpcs:ignore
			}
		}
	}
}, 999 );

function cobra_solicitudes_nuevas() {
	if ( ! current_user_can( 'cobra_ver_solicitudes' ) ) {
		return 0;
	}
	return count( get_posts( array(
		'post_type'   => 'cobra_solicitud',
		'numberposts' => 99,
		'fields'      => 'ids',
		'meta_query'  => array( array( 'key' => '_cobra_atendida', 'compare' => 'NOT EXISTS' ) ), // phpcs:ignore
	) ) );
}

// Que Noticias, las listas y "agregar" queden marcados dentro de Cobra.
add_filter( 'parent_file', function ( $parent ) {
	global $pagenow, $typenow, $taxnow, $submenu_file;
	$listas = array_keys( cobra_menu_listas() );
	if ( in_array( $pagenow, array( 'edit-tags.php', 'term.php' ), true ) && in_array( $taxnow, $listas, true ) ) {
		$submenu_file = 'cobra-listas'; // phpcs:ignore
		return 'cobra';
	}
	if ( in_array( $pagenow, array( 'edit.php', 'post-new.php', 'post.php' ), true ) ) {
		$tipo = $typenow ? $typenow : 'post';
		if ( 'post' === $tipo ) {
			$submenu_file = 'edit.php'; // phpcs:ignore
			return 'cobra';
		}
		if ( 0 === strpos( $tipo, 'cobra_' ) ) {
			$submenu_file = 'edit.php?post_type=' . $tipo; // phpcs:ignore
			return 'cobra';
		}
	}
	return $parent;
} );

// Las entradas se llaman "Noticias" en todo el panel.
add_action( 'init', function () {
	$o = get_post_type_object( 'post' );
	if ( ! $o ) {
		return;
	}
	$l = $o->labels;
	$l->name = $l->menu_name = $l->all_items = 'Noticias';
	$l->singular_name = $l->name_admin_bar = 'Noticia';
	$l->add_new = 'Agregar nueva';
	$l->add_new_item = 'Agregar noticia';
	$l->edit_item = 'Editar noticia';
	$l->new_item = 'Nueva noticia';
	$l->view_item = $l->view_items = 'Ver noticia';
	$l->search_items = 'Buscar noticias';
	$l->not_found = 'No hay noticias';
	$l->not_found_in_trash = 'No hay noticias en la papelera';
	$l->item_published = 'Noticia publicada.';
	$l->item_updated = 'Noticia actualizada.';
}, 20 );

// Sin comentarios: el sitio no los usa.
add_action( 'init', function () {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'post', 'trackbacks' );
	remove_post_type_support( 'page', 'comments' );
}, 100 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
}, 99 );
add_action( 'wp_dashboard_setup', function () {
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
} );

/* -------------------------------------------------------------------------
 * Cobra › Inicio: panel con lo importante y accesos directos.
 * ---------------------------------------------------------------------- */

function cobra_panel_accesos() {
	return array(
		array( 'cobra_evento', 'Eventos', 'Veladas, fechas, lugar, entradas y cartelera.', 'Agregar evento' ),
		array( 'cobra_combate', 'Combates', 'Cada pelea de la cartelera con su resultado.', 'Agregar combate' ),
		array( 'cobra_transmision', 'Transmisiones', 'Cada transmisión con su página: fecha, plataformas, programa y repetición.', 'Agregar transmisión' ),
		array( 'cobra_boxeador', 'Boxeadores', 'Perfiles, récord previo y redes.', 'Agregar boxeador' ),
		array( 'cobra_clinica', 'Clínicas', 'Clínicas realizadas y por realizar.', 'Agregar clínica' ),
		array( 'cobra_sponsor', 'Sponsors', 'Logos y enlaces de las marcas.', 'Agregar sponsor' ),
		array( 'post', 'Noticias', 'Resultados, pesajes, entrevistas y comunicados.', 'Agregar noticia' ),
		array( 'cobra_album', 'Galería', 'Álbumes de fotos por velada o actividad.', 'Agregar álbum' ),
	);
}

function cobra_panel_pagina() {
	$css = '
	.cobra-panel{max-width:1100px}
	.cobra-panel .cp-fila{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;margin:16px 0 28px}
	.cobra-panel .cp-caja{background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:16px 18px;display:flex;flex-direction:column;gap:6px}
	.cobra-panel .cp-caja h2,.cobra-panel .cp-caja h3{margin:0;font-size:15px}
	.cobra-panel .cp-caja p{margin:0;color:#50575e}
	.cobra-panel .cp-num{font-size:28px;font-weight:600;line-height:1.1;color:#1d2327}
	.cobra-panel .cp-acciones{margin-top:auto;padding-top:8px;display:flex;flex-direction:row;align-items:center;gap:8px;flex-wrap:wrap}
	.cobra-panel .cp-acciones .button{margin:0;width:auto;flex:0 0 auto}
	.cobra-panel .cp-destacada{border-left:4px solid #e60613}
	.cobra-panel .cp-alerta{border-left:4px solid #dba617}';
	echo '<style>' . $css . '</style>'; // phpcs:ignore
	echo '<div class="wrap cobra-panel"><h1>Cobra Producciones</h1>';
	echo '<p>Todo el contenido del sitio se administra desde este menú. Elige qué quieres actualizar.</p>';

	// Fila de lo urgente: próximo evento y solicitudes.
	echo '<div class="cp-fila">';
	if ( function_exists( 'cobra_evento_destacado' ) && current_user_can( 'edit_cobra_items' ) ) {
		$e = cobra_evento_destacado();
		echo '<div class="cp-caja cp-destacada"><h2>Próximo evento</h2>';
		if ( $e ) {
			echo '<p class="cp-num" style="font-size:20px">' . esc_html( get_the_title( $e ) ) . '</p>';
			echo '<p>' . esc_html( cobra_fecha_evento( $e->ID ) ) . ' · ' . esc_html( cobra_estado_texto( cobra_estado_evento( $e->ID ) ) ) . '</p>';
			$nc = count( cobra_combates_evento( $e->ID ) );
			echo '<p>' . ( 1 === $nc ? '1 combate' : (int) $nc . ' combates' ) . ' en la cartelera</p>';
			echo '<div class="cp-acciones"><a class="button button-primary" href="' . esc_url( get_edit_post_link( $e->ID ) ) . '">Editar evento</a><a class="button" href="' . esc_url( get_permalink( $e ) ) . '" target="_blank">Ver en el sitio</a></div>';
		} else {
			echo '<p>No hay un evento próximo publicado.</p><div class="cp-acciones"><a class="button button-primary" href="' . esc_url( admin_url( 'post-new.php?post_type=cobra_evento' ) ) . '">Agregar evento</a></div>';
		}
		echo '</div>';
	}
	if ( function_exists( 'cobra_tx_en_vivo' ) && current_user_can( 'edit_cobra_items' ) ) {
		$vivo   = cobra_tx_en_vivo();
		$manual = '1' === cobra_tx( 'en_vivo' );
		$prox   = cobra_tx_proxima();
		echo '<div class="cp-caja' . ( $vivo ? ' cp-destacada' : '' ) . '"><h2>Transmisión</h2>';
		echo '<p class="cp-num" style="font-size:20px;' . ( $vivo ? 'color:#e60613' : '' ) . '">' . ( $vivo ? '● En vivo' : 'Apagada' ) . '</p>';
		if ( $vivo && ! $manual ) {
			echo '<p>Encendida automáticamente por el evento en curso.</p>';
		} elseif ( $prox ) {
			echo '<p>Próxima: ' . esc_html( $prox['titulo'] ) . ( $prox['ts'] ? ' · ' . esc_html( wp_date( 'j M, H:i', $prox['ts'] ) ) : '' ) . '</p>';
		} else {
			echo '<p>' . ( cobra_tx_canales() ? 'Canales listos.' : 'Configura los canales de Twitch, Kick y YouTube.' ) . '</p>';
		}
		echo '<div class="cp-acciones"><a class="button' . ( $manual ? '' : ' button-primary' ) . '" href="' . esc_url( cobra_tx_url_interruptor() ) . '">' . ( $manual ? 'Apagar en vivo' : 'Encender en vivo' ) . '</a><a class="button" href="' . esc_url( admin_url( 'post-new.php?post_type=cobra_transmision' ) ) . '">Nueva transmisión</a><a class="button" href="' . esc_url( admin_url( 'admin.php?page=cobra-transmisiones' ) ) . '">Canales</a></div></div>';
	}
	if ( current_user_can( 'cobra_ver_solicitudes' ) ) {
		$n = cobra_solicitudes_nuevas();
		echo '<div class="cp-caja' . ( $n ? ' cp-alerta' : '' ) . '"><h2>Solicitudes</h2><p class="cp-num">' . (int) $n . '</p>';
		echo '<p>' . ( $n ? ( 1 === $n ? 'Mensaje nuevo sin atender.' : 'Mensajes nuevos sin atender.' ) : 'Todo al día.' ) . '</p>';
		echo '<div class="cp-acciones"><a class="button' . ( $n ? ' button-primary' : '' ) . '" href="' . esc_url( admin_url( 'edit.php?post_type=cobra_solicitud' ) ) . '">Ver solicitudes</a></div></div>';
	}
	echo '<div class="cp-caja"><h2>Sitio</h2><p>Revisa cómo se ve todo publicado.</p><div class="cp-acciones"><a class="button" href="' . esc_url( home_url( '/' ) ) . '" target="_blank">Ver el sitio</a>';
	if ( current_user_can( 'edit_theme_options' ) && menu_page_url( 'cobra-portada', false ) ) {
		echo '<a class="button" href="' . esc_url( menu_page_url( 'cobra-portada', false ) ) . '">Textos del sitio</a>';
	}
	echo '</div></div></div>';

	// Accesos a cada tipo de contenido.
	echo '<h2>Contenido</h2><div class="cp-fila">';
	foreach ( cobra_panel_accesos() as $a ) {
		$obj = get_post_type_object( $a[0] );
		if ( ! $obj || ! current_user_can( $obj->cap->edit_posts ) ) {
			continue;
		}
		$lista = 'post' === $a[0] ? admin_url( 'edit.php' ) : admin_url( 'edit.php?post_type=' . $a[0] );
		$nuevo = 'post' === $a[0] ? admin_url( 'post-new.php' ) : admin_url( 'post-new.php?post_type=' . $a[0] );
		$cant  = wp_count_posts( $a[0] );
		$pub   = isset( $cant->publish ) ? (int) $cant->publish : 0;
		echo '<div class="cp-caja"><h3>' . esc_html( $a[1] ) . ' <span style="color:#646970;font-weight:400">(' . $pub . ')</span></h3><p>' . esc_html( $a[2] ) . '</p><div class="cp-acciones">';
		if ( current_user_can( $obj->cap->create_posts ) ) {
			echo '<a class="button button-primary" href="' . esc_url( $nuevo ) . '">' . esc_html( $a[3] ) . '</a>';
		}
		echo '<a class="button" href="' . esc_url( $lista ) . '">Ver todos</a></div></div>';
	}
	echo '</div></div>';
}

/* -------------------------------------------------------------------------
 * Cobra › Listas: categorías y listas en una sola pantalla.
 * ---------------------------------------------------------------------- */

function cobra_listas_pagina() {
	echo '<div class="wrap"><h1>Listas y categorías</h1><p>Las opciones que aparecen en los formularios del panel y del sitio. Cámbialas aquí cuando necesites una nueva.</p>';
	echo '<table class="widefat striped" style="max-width:820px"><thead><tr><th>Lista</th><th>Para qué sirve</th><th>Elementos</th><th></th></tr></thead><tbody>';
	foreach ( cobra_menu_listas() as $tax => $info ) {
		$t = get_taxonomy( $tax );
		if ( ! $t || ! current_user_can( $t->cap->manage_terms ) ) {
			continue;
		}
		$n   = wp_count_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
		$url = 'category' === $tax ? admin_url( 'edit-tags.php?taxonomy=category' ) : admin_url( 'edit-tags.php?taxonomy=' . $tax . '&post_type=' . $t->object_type[0] );
		echo '<tr><td><strong>' . esc_html( $info[0] ) . '</strong></td><td>' . esc_html( $info[1] ) . '</td><td>' . (int) ( is_wp_error( $n ) ? 0 : $n ) . '</td><td><a class="button" href="' . esc_url( $url ) . '">Editar</a></td></tr>';
	}
	echo '</tbody></table></div>';
}
