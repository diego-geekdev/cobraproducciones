<?php
/**
 * Plugin Name: Cobra Core
 * Description: Contenido de Cobra Producciones: eventos, combates, boxeadores, clínicas, sponsors, álbumes y solicitudes. Récords automáticos, formularios y datos estructurados.
 * Version: 1.1.0
 * Author: GeekDev
 * Author URI: https://geekdev.cl
 * Text Domain: cobra-core
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'COBRA_CORE_VERSION', '1.1.0' );
define( 'COBRA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'COBRA_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once COBRA_CORE_DIR . 'inc/tipos.php';
require_once COBRA_CORE_DIR . 'inc/roles.php';
require_once COBRA_CORE_DIR . 'inc/campos.php';
require_once COBRA_CORE_DIR . 'inc/relaciones.php';
require_once COBRA_CORE_DIR . 'inc/admin.php';
require_once COBRA_CORE_DIR . 'inc/menu.php';
require_once COBRA_CORE_DIR . 'inc/formularios.php';
require_once COBRA_CORE_DIR . 'inc/ajustes.php';
require_once COBRA_CORE_DIR . 'inc/schema.php';
require_once COBRA_CORE_DIR . 'inc/demo.php';

register_activation_hook( __FILE__, 'cobra_core_activar' );
function cobra_core_activar() {
	cobra_registrar_tipos();
	cobra_registrar_taxonomias();
	cobra_roles_instalar();
	cobra_terminos_base();
	update_option( 'cobra_core_version', COBRA_CORE_VERSION );
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

// Si se actualiza por FTP (sin reactivar), re-aplica roles y términos una vez.
add_action( 'admin_init', function () {
	if ( get_option( 'cobra_core_version' ) !== COBRA_CORE_VERSION ) {
		cobra_roles_instalar();
		cobra_terminos_base();
		update_option( 'cobra_core_version', COBRA_CORE_VERSION );
		flush_rewrite_rules();
	}
} );
