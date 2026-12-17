<?php
/**
 * Datos estructurados (JSON-LD): SportsOrganization en la portada y SportsEvent en cada evento
 * (con su transmisión en línea si la tiene). Google los usa para resultados enriquecidos.
 */
defined( 'ABSPATH' ) || exit;

function cobra_schema_organizacion() {
	$redes = array( cobra_ajuste( 'instagram' ), cobra_ajuste( 'facebook' ), cobra_ajuste( 'youtube' ), cobra_ajuste( 'tiktok' ) );
	if ( function_exists( 'cobra_tx_canales' ) ) {
		foreach ( cobra_tx_canales() as $c ) {
			$redes[] = $c[1];
		}
	}
	$redes = array_values( array_unique( array_filter( $redes ) ) );
	$o     = array(
		'@type' => 'SportsOrganization',
		'@id'   => home_url( '/#organizacion' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
		'sport' => 'Boxing',
	);
	$logo = get_theme_mod( 'custom_logo' );
	if ( $logo ) {
		$o['logo'] = wp_get_attachment_image_url( $logo, 'full' );
	}
	if ( $redes ) {
		$o['sameAs'] = $redes;
	}
	if ( cobra_ajuste( 'correo_publico' ) ) {
		$o['email'] = cobra_ajuste( 'correo_publico' );
	}
	return $o;
}

function cobra_schema_persona( $id ) {
	$p = array(
		'@type' => 'Person',
		'name'  => get_the_title( $id ),
		'url'   => get_permalink( $id ),
	);
	if ( has_post_thumbnail( $id ) ) {
		$p['image'] = get_the_post_thumbnail_url( $id, 'large' );
	}
	if ( cobra_campo( $id, 'apodo' ) ) {
		$p['alternateName'] = cobra_campo( $id, 'apodo' );
	}
	if ( cobra_campo( $id, 'pais' ) ) {
		$p['nationality'] = cobra_campo( $id, 'pais' );
	}
	return $p;
}

add_action( 'wp_head', function () {
	$datos = null;

	if ( is_front_page() ) {
		$datos = cobra_schema_organizacion();
	} elseif ( is_singular( 'cobra_evento' ) ) {
		$id    = get_queried_object_id();
		$datos = array(
			'@type'       => 'SportsEvent',
			'name'        => get_the_title( $id ),
			'url'         => get_permalink( $id ),
			'sport'       => 'Boxing',
			'eventStatus' => 'suspendido' === cobra_estado_evento( $id ) ? 'https://schema.org/EventCancelled' : 'https://schema.org/EventScheduled',
			'organizer'   => array( '@id' => home_url( '/#organizacion' ), '@type' => 'SportsOrganization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
		);
		if ( cobra_fecha_iso( $id ) ) {
			$datos['startDate'] = cobra_fecha_iso( $id );
		}
		if ( has_excerpt( $id ) ) {
			$datos['description'] = wp_strip_all_tags( get_the_excerpt( $id ) );
		}
		if ( has_post_thumbnail( $id ) ) {
			$datos['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		if ( cobra_campo( $id, 'lugar' ) ) {
			$datos['location'] = array(
				'@type'   => 'Place',
				'name'    => cobra_campo( $id, 'lugar' ),
				'address' => array( '@type' => 'PostalAddress', 'addressLocality' => cobra_campo( $id, 'ciudad', 'Santiago' ), 'addressCountry' => 'CL' ),
			);
		}
		if ( cobra_campo( $id, 'transmite' ) && function_exists( 'cobra_tx_canales' ) ) {
			$pag   = get_page_by_path( 'transmisiones' );
			$en_linea = array( '@type' => 'VirtualLocation', 'url' => cobra_campo( $id, 'transmision_url', $pag ? get_permalink( $pag ) : home_url( '/' ) ) );
			$datos['eventAttendanceMode'] = isset( $datos['location'] ) ? 'https://schema.org/MixedEventAttendanceMode' : 'https://schema.org/OnlineEventAttendanceMode';
			$datos['location'] = isset( $datos['location'] ) ? array( $datos['location'], $en_linea ) : $en_linea;
		}
		if ( cobra_campo( $id, 'entradas_url' ) ) {
			$datos['offers'] = array( '@type' => 'Offer', 'url' => cobra_campo( $id, 'entradas_url' ), 'availability' => 'https://schema.org/InStock' );
		}
		$rivales = array();
		foreach ( cobra_combates_evento( $id ) as $c ) {
			foreach ( array( 'a', 'b' ) as $l ) {
				$e = cobra_esquina( $c->ID, $l );
				if ( $e['id'] ) {
					$rivales[ $e['id'] ] = cobra_schema_persona( $e['id'] );
				} elseif ( 'Por confirmar' !== $e['nombre'] ) {
					$rivales[ $e['nombre'] ] = array( '@type' => 'Person', 'name' => $e['nombre'] );
				}
			}
		}
		if ( $rivales ) {
			$datos['competitor'] = array_values( $rivales );
		}
	} elseif ( is_singular( 'cobra_transmision' ) ) {
		$id    = get_queried_object_id();
		$datos = array(
			'@type'           => 'BroadcastEvent',
			'name'            => get_the_title( $id ),
			'url'             => get_permalink( $id ),
			'isLiveBroadcast' => true,
			'publishedBy'     => array( '@type' => 'SportsOrganization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
		);
		if ( cobra_tx_ts( $id ) ) {
			$datos['startDate'] = wp_date( 'c', cobra_tx_ts( $id ) );
		}
		if ( has_excerpt( $id ) ) {
			$datos['description'] = get_the_excerpt( $id );
		}
		if ( has_post_thumbnail( $id ) ) {
			$datos['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$ev = (int) cobra_campo( $id, 'evento' );
		if ( $ev && get_post( $ev ) ) {
			$datos['broadcastOfEvent'] = array( '@type' => 'SportsEvent', 'name' => get_the_title( $ev ), 'url' => get_permalink( $ev ) );
		}
	} elseif ( is_singular( 'cobra_boxeador' ) ) {
		$id    = get_queried_object_id();
		$datos = cobra_schema_persona( $id );
		$datos['jobTitle'] = 'Boxeador profesional';
		$datos['affiliation'] = array( '@type' => 'SportsOrganization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) );
		if ( has_excerpt( $id ) || get_post_field( 'post_content', $id ) ) {
			$datos['description'] = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $id ) ), 40 );
		}
	}

	if ( $datos ) {
		$datos = array( '@context' => 'https://schema.org' ) + $datos;
		echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $datos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 20 );
