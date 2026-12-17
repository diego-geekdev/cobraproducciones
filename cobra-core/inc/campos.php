<?php
/**
 * Campos de cada tipo (meta boxes nativos, sin plugins externos).
 * Cada campo se guarda como meta "_cobra_<clave>". Se leen con cobra_campo( $id, 'clave' ).
 */
defined( 'ABSPATH' ) || exit;

function cobra_resultados() {
	return array(
		''            => 'Pendiente (aún no se pelea)',
		'gana_a'      => 'Gana esquina roja (A)',
		'gana_b'      => 'Gana esquina azul (B)',
		'empate'      => 'Empate',
		'sin_decision' => 'Sin decisión / No contest',
	);
}

function cobra_metodos() {
	return array( '', 'KO', 'KO técnico', 'Decisión unánime', 'Decisión dividida', 'Decisión mayoritaria', 'Descalificación', 'Abandono' );
}

function cobra_campos_definicion() {
	return apply_filters( 'cobra_campos', array(
		'cobra_evento'   => array(
			'titulo' => 'Datos del evento',
			'campos' => array(
				'fecha'        => array( 'Fecha y hora', 'datetime', 'Si está vacía, el evento se muestra como "Fecha por anunciar".' ),
				'lugar'        => array( 'Recinto', 'text', 'Ej: Teatro La Cúpula, Parque O\'Higgins' ),
				'ciudad'       => array( 'Ciudad', 'text', 'Ej: Santiago' ),
				'lugar_nota'   => array( 'Nota del lugar', 'text', 'Ej: 200 estacionamientos disponibles' ),
				'entradas'     => array( 'Dónde comprar entradas', 'text', 'Ej: Ticketmaster' ),
				'entradas_url' => array( 'Enlace de entradas', 'url', '' ),
				'transmite'    => array( 'Se transmite en vivo', 'checkbox', 'Muestra los canales de Cobra › Transmisiones en la ficha y lo anuncia como próxima transmisión.' ),
				'transmision_url' => array( 'Enlace especial de la transmisión', 'url', 'Opcional, por ejemplo un pago por evento. Vacío = los canales de Cobra.' ),
				'titulo_juego' => array( 'Título en juego', 'text', 'Ej: Campeón de Chile' ),
				'invitado'     => array( 'Invitado de honor', 'text', '' ),
				'homenaje'     => array( 'Homenaje', 'text', '' ),
				'estado'       => array( 'Estado', 'select', 'Automático: próximo o finalizado según la fecha.', array( '' => 'Automático', 'proximamente' => 'Próximamente', 'confirmado' => 'Confirmado', 'finalizado' => 'Finalizado', 'suspendido' => 'Suspendido' ) ),
				'destacado'    => array( 'Destacar en la portada', 'checkbox', 'Si ninguno está marcado, la portada muestra el próximo evento por fecha.' ),
				'sponsors'     => array( 'Sponsors del evento', 'posts', '', 'cobra_sponsor' ),
				'album'        => array( 'Álbum de fotos', 'post', '', 'cobra_album' ),
			),
		),
		'cobra_combate'  => array(
			'titulo' => 'Combate',
			'campos' => array(
				'evento'     => array( 'Evento', 'post', '', 'cobra_evento' ),
				'tipo'       => array( 'Tipo de pelea', 'select', '', array( 'estelar' => 'Pelea estelar', 'semifondo' => 'Semifondo', 'coestelar' => 'Coestelar', 'preliminar' => 'Preliminar', 'final' => 'Final', 'semifinal' => 'Semifinal', 'amateur' => 'Amateur' ) ),
				'titulo'     => array( 'Título en juego', 'text', 'Ej: Campeón de Chile' ),
				'rounds'     => array( 'Rounds pactados', 'number', '' ),
				'orden'      => array( 'Orden en la cartelera', 'number', '1 = pelea principal (se muestra primero).' ),
				'boxeador_a' => array( 'Esquina roja (A): boxeador Cobra', 'post', 'Elige un boxeador del sitio o escribe el nombre abajo.', 'cobra_boxeador' ),
				'nombre_a'   => array( 'Esquina roja (A): nombre', 'text', '' ),
				'record_a'   => array( 'Esquina roja (A): récord', 'text', 'Ej: 8-2-0' ),
				'boxeador_b' => array( 'Esquina azul (B): boxeador Cobra', 'post', '', 'cobra_boxeador' ),
				'nombre_b'   => array( 'Esquina azul (B): nombre', 'text', '' ),
				'record_b'   => array( 'Esquina azul (B): récord', 'text', '' ),
				'resultado'  => array( 'Resultado', 'select', '', cobra_resultados() ),
				'metodo'     => array( 'Método', 'select', '', array_combine( cobra_metodos(), array_merge( array( '—' ), array_slice( cobra_metodos(), 1 ) ) ) ),
				'round_fin'  => array( 'Round en que terminó', 'number', '' ),
			),
		),
		'cobra_boxeador' => array(
			'titulo' => 'Ficha del boxeador',
			'campos' => array(
				'apodo'     => array( 'Apodo', 'text', '' ),
				'pais'      => array( 'País', 'text', '' ),
				'ciudad'    => array( 'Ciudad', 'text', '' ),
				'guardia'   => array( 'Guardia', 'select', '', array( '' => '—', 'Diestro' => 'Diestro (ortodoxo)', 'Zurdo' => 'Zurdo (southpaw)', 'Ambidiestro' => 'Ambidiestro' ) ),
				'titulos'   => array( 'Títulos', 'textarea', 'Uno por línea.' ),
				'instagram' => array( 'Instagram (enlace)', 'url', '' ),
				'base_g'    => array( 'Récord previo: ganadas', 'number', 'Peleas fuera de Cobra. Se suman a los combates cargados en el sitio.' ),
				'base_p'    => array( 'Récord previo: perdidas', 'number', '' ),
				'base_e'    => array( 'Récord previo: empates', 'number', '' ),
				'base_ko'   => array( 'Récord previo: ganadas por KO', 'number', '' ),
				'album'     => array( 'Álbum de fotos', 'post', '', 'cobra_album' ),
				'orden'     => array( 'Orden en la portada', 'number', 'Menor número aparece primero.' ),
			),
		),
		'cobra_transmision' => array(
			'titulo' => 'Datos de la transmisión',
			'campos' => array(
				'fecha'       => array( 'Fecha y hora', 'datetime', 'Cuándo empieza la transmisión. Si está vacía: "Fecha por anunciar".' ),
				'evento'      => array( 'Evento que se transmite', 'post', 'Muestra su cartelera en la página de la transmisión.', 'cobra_evento' ),
				'plataformas' => array( 'Plataformas', 'checks', 'Dónde se verá. Los canales se configuran en Cobra › Canales y en vivo.', array( 'twitch' => 'Twitch', 'kick' => 'Kick', 'youtube' => 'YouTube', 'facebook' => 'Facebook' ) ),
				'youtube_url' => array( 'Video de YouTube', 'url', 'El enlace del directo o de la repetición. Se muestra en la página cuando termina.' ),
				'enlace'      => array( 'Enlace especial', 'url', 'Opcional, por ejemplo un pago por evento.' ),
				'relato'      => array( 'Relato', 'text', 'Quién narra. Ej: Cristián "La Cobra" Salas' ),
				'comentarios' => array( 'Comentarios', 'text', 'Quiénes comentan.' ),
				'programa'    => array( 'Programa', 'textarea', 'Una línea por bloque: hora | qué pasa. Ej: 19:00 | Previa y pesaje' ),
				'presenta'    => array( 'Presentado por', 'posts', 'Marcas de esta transmisión. Si no eliges, se usan las de Cobra › Canales y en vivo.', 'cobra_sponsor' ),
			),
		),
		'cobra_clinica'  => array(
			'titulo' => 'Datos de la clínica',
			'campos' => array(
				'para'     => array( 'Para quién', 'text', 'Ej: Para clubes, gimnasios y federaciones.' ),
				'duracion' => array( 'Duración', 'text', 'Ej: 2 horas' ),
			),
		),
		'cobra_sponsor'  => array(
			'titulo' => 'Datos del sponsor',
			'campos' => array(
				'url' => array( 'Sitio web o red social', 'url', 'El logo es la "Imagen destacada". Orden: campo "Orden" en Atributos.' ),
			),
		),
		'cobra_album'    => array(
			'titulo' => 'Fotos del álbum',
			'campos' => array(
				'fotos'  => array( 'Fotos', 'galeria', 'Elige o sube las fotos. Arrastra para ordenarlas.' ),
				'evento' => array( 'Evento relacionado', 'post', '', 'cobra_evento' ),
				'fecha'  => array( 'Fecha', 'date', '' ),
			),
		),
	) );
}

/** Campos según lo que el sitio usa: sin boxeadores, los combates van solo con nombres. */
add_filter( 'cobra_campos', function ( $defs ) {
	if ( cobra_con_boxeadores() ) {
		return $defs;
	}
	unset( $defs['cobra_boxeador'], $defs['cobra_combate']['campos']['boxeador_a'], $defs['cobra_combate']['campos']['boxeador_b'] );
	return $defs;
} );

function cobra_campo( $id, $clave, $defecto = '' ) {
	$v = get_post_meta( $id, '_cobra_' . $clave, true );
	return ( '' === $v || null === $v || false === $v ) ? $defecto : $v;
}

add_action( 'add_meta_boxes', function () {
	foreach ( cobra_campos_definicion() as $tipo => $def ) {
		add_meta_box( 'cobra_campos', $def['titulo'], 'cobra_campos_render', $tipo, 'normal', 'high' );
	}
	add_meta_box( 'cobra_cartelera', 'Cartelera', 'cobra_caja_cartelera', 'cobra_evento', 'normal', 'default' );
	if ( cobra_con_boxeadores() ) {
		add_meta_box( 'cobra_record', 'Récord e historial', 'cobra_caja_record', 'cobra_boxeador', 'side', 'default' );
	}
} );

function cobra_campos_render( $post ) {
	$defs = cobra_campos_definicion();
	if ( empty( $defs[ $post->post_type ] ) ) {
		return;
	}
	wp_nonce_field( 'cobra_campos', 'cobra_campos_nonce' );
	echo '<table class="form-table cobra-campos" role="presentation"><tbody>';
	foreach ( $defs[ $post->post_type ]['campos'] as $clave => $c ) {
		$nombre = 'cobra[' . $clave . ']';
		$id     = 'cobra-' . $clave;
		$valor  = get_post_meta( $post->ID, '_cobra_' . $clave, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $c[0] ) . '</label></th><td>';
		switch ( $c[1] ) {
			case 'textarea':
				echo '<textarea class="large-text" rows="3" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( $valor ) . '</textarea>';
				break;
			case 'datetime':
				echo '<input type="datetime-local" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
				break;
			case 'date':
				echo '<input type="date" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
				break;
			case 'number':
				echo '<input type="number" class="small-text" min="0" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
				break;
			case 'checkbox':
				echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="1" ' . checked( $valor, '1', false ) . '> Sí</label>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">';
				foreach ( $c[3] as $k => $t ) {
					echo '<option value="' . esc_attr( $k ) . '" ' . selected( (string) $valor, (string) $k, false ) . '>' . esc_html( $t ) . '</option>';
				}
				echo '</select>';
				break;
			case 'post':
				$lista = get_posts( array( 'post_type' => $c[3], 'numberposts' => 300, 'post_status' => array( 'publish', 'draft', 'future' ), 'orderby' => 'title', 'order' => 'ASC' ) );
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '"><option value="">—</option>';
				foreach ( $lista as $p ) {
					echo '<option value="' . (int) $p->ID . '" ' . selected( (int) $valor, $p->ID, false ) . '>' . esc_html( get_the_title( $p ) ) . '</option>';
				}
				echo '</select>';
				break;
			case 'posts':
				$lista = get_posts( array( 'post_type' => $c[3], 'numberposts' => 300, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
				$sel   = array_map( 'intval', (array) $valor );
				echo '<div style="columns:2;max-width:520px">';
				foreach ( $lista as $p ) {
					echo '<label style="display:block"><input type="checkbox" name="' . esc_attr( $nombre ) . '[]" value="' . (int) $p->ID . '" ' . checked( in_array( $p->ID, $sel, true ), true, false ) . '> ' . esc_html( get_the_title( $p ) ) . '</label>';
				}
				echo $lista ? '' : '<em>Aún no hay sponsors cargados.</em>';
				echo '</div>';
				break;
			case 'checks':
				$sel = (array) $valor;
				foreach ( $c[3] as $k => $t ) {
					echo '<label style="margin-right:16px"><input type="checkbox" name="' . esc_attr( $nombre ) . '[]" value="' . esc_attr( $k ) . '" ' . checked( in_array( $k, $sel, true ), true, false ) . '> ' . esc_html( $t ) . '</label>';
				}
				break;
			case 'galeria':
				$ids = array_filter( array_map( 'intval', explode( ',', (string) $valor ) ) );
				echo '<div class="cobra-galeria" data-cobra-galeria>';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
				echo '<ul class="cobra-galeria-lista">';
				foreach ( $ids as $aid ) {
					echo '<li data-id="' . (int) $aid . '">' . wp_get_attachment_image( $aid, 'thumbnail' ) . '<button type="button" class="cobra-quitar" aria-label="Quitar">×</button></li>';
				}
				echo '</ul><button type="button" class="button cobra-elegir">Agregar fotos</button></div>';
				break;
			default:
				$tipo = 'url' === $c[1] ? 'url' : 'text';
				echo '<input type="' . $tipo . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
		}
		if ( ! empty( $c[2] ) ) {
			echo '<p class="description">' . esc_html( $c[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( empty( $_POST['cobra_campos_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cobra_campos_nonce'] ), 'cobra_campos' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$defs = cobra_campos_definicion();
	if ( empty( $defs[ $post->post_type ] ) ) {
		return;
	}
	$datos = isset( $_POST['cobra'] ) ? wp_unslash( (array) $_POST['cobra'] ) : array(); // phpcs:ignore
	foreach ( $defs[ $post->post_type ]['campos'] as $clave => $c ) {
		$v = isset( $datos[ $clave ] ) ? $datos[ $clave ] : '';
		switch ( $c[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'url':
				$v = esc_url_raw( $v );
				break;
			case 'number':
			case 'post':
				$v = '' === $v ? '' : absint( $v );
				break;
			case 'checkbox':
				$v = $v ? '1' : '';
				break;
			case 'posts':
				$v = array_values( array_filter( array_map( 'absint', (array) $v ) ) );
				break;
			case 'checks':
				$v = array_values( array_intersect( array_keys( $c[3] ), (array) $v ) );
				break;
			case 'galeria':
				$v = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $v ) ) ) );
				break;
			case 'select':
				$v = array_key_exists( $v, $c[3] ) ? $v : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v || array() === $v ) {
			delete_post_meta( $post_id, '_cobra_' . $clave );
		} else {
			update_post_meta( $post_id, '_cobra_' . $clave, $v );
		}
	}
	// Fecha como timestamp para ordenar y separar próximos/realizados.
	if ( in_array( $post->post_type, array( 'cobra_evento', 'cobra_transmision' ), true ) ) {
		$f = cobra_campo( $post_id, 'fecha' );
		if ( $f ) {
			$dt = date_create( $f, wp_timezone() );
			update_post_meta( $post_id, '_cobra_ts', $dt ? $dt->getTimestamp() : 0 );
		} else {
			update_post_meta( $post_id, '_cobra_ts', 9999999999 ); // sin fecha = próximo, al final.
		}
	}
	// Título automático del combate si se dejó vacío.
	if ( 'cobra_combate' === $post->post_type && '' === trim( $post->post_title ) ) {
		$a = cobra_esquina( $post_id, 'a' );
		$b = cobra_esquina( $post_id, 'b' );
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_title' => $a['nombre'] . ' vs ' . $b['nombre'] ), array( 'ID' => $post_id ) );
		clean_post_cache( $post_id );
	}
}, 10, 2 );

// Media modal para la galería de álbumes.
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'cobra_album' !== get_post_type() ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );
	wp_enqueue_script( 'cobra-admin', COBRA_CORE_URL . 'assets/admin.js', array( 'jquery', 'jquery-ui-sortable' ), COBRA_CORE_VERSION, true );
	wp_enqueue_style( 'cobra-admin', COBRA_CORE_URL . 'assets/admin.css', array(), COBRA_CORE_VERSION );
} );
