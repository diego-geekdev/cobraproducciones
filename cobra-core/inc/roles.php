<?php
/**
 * Roles: Administrador (todo) y Editor de prensa (noticias, álbumes y medios).
 * El rol Editor de WordPress también puede gestionar eventos, combates, transmisiones y sponsors.
 */
defined( 'ABSPATH' ) || exit;

function cobra_caps_item() {
	return array(
		'edit_cobra_items', 'edit_others_cobra_items', 'edit_published_cobra_items', 'edit_private_cobra_items',
		'publish_cobra_items', 'read_private_cobra_items',
		'delete_cobra_items', 'delete_others_cobra_items', 'delete_published_cobra_items', 'delete_private_cobra_items',
	);
}

function cobra_roles_instalar() {
	foreach ( array( 'administrator', 'editor' ) as $rol ) {
		$r = get_role( $rol );
		if ( $r ) {
			foreach ( cobra_caps_item() as $c ) {
				$r->add_cap( $c );
			}
			$r->add_cap( 'cobra_ver_solicitudes' );
		}
	}

	if ( ! get_role( 'cobra_prensa' ) ) {
		add_role( 'cobra_prensa', 'Editor de prensa', array(
			'read'                   => true,
			'upload_files'           => true,
			'edit_posts'             => true,
			'edit_published_posts'   => true,
			'edit_others_posts'      => true,
			'publish_posts'          => true,
			'delete_posts'           => true,
			'delete_published_posts' => true,
			'manage_categories'      => true,
		) );
	}
}

// Solo quien gestiona solicitudes ve ese menú (además de la capacidad del tipo).
add_filter( 'map_meta_cap', function ( $caps, $cap, $user_id, $args ) {
	if ( in_array( $cap, array( 'edit_post', 'delete_post', 'read_post' ), true ) && ! empty( $args[0] ) ) {
		if ( 'cobra_solicitud' === get_post_type( $args[0] ) ) {
			$caps[] = 'cobra_ver_solicitudes';
		}
	}
	return $caps;
}, 10, 4 );
