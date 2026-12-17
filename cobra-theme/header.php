<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only saltar" href="#contenido">Saltar al contenido</a>
<?php
if ( cobra_t_en_vivo() && ! is_page( 'transmisiones' ) && ! ( is_singular( 'cobra_transmision' ) && 'vivo' === cobra_tx_estado( get_queried_object_id() ) ) ) :
	?>
	<a class="barra-vivo" href="<?php echo esc_url( cobra_tx_url_vivo() ); ?>"><span class="punto-vivo">En vivo</span> <span class="barra-vivo-titulo"><?php echo esc_html( cobra_tx_titulo() ); ?></span> <strong>Ver ahora →</strong></a>
<?php endif; ?>
<?php
$banner = cobra_opcion( 'banner_texto' );
if ( $banner ) :
	$burl = cobra_opcion( 'banner_url' );
	?>
	<div class="aviso-prototipo aviso-sitio"><?php echo $burl ? '<a href="' . esc_url( $burl ) . '">' . esc_html( $banner ) . '</a>' : esc_html( $banner ); ?></div>
<?php endif; ?>

<header class="cabecera">
	<div class="contenedor">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>, inicio"><?php cobra_t_logo(); ?></a>
		<button class="nav-toggle" aria-expanded="false" aria-controls="nav-principal">Menú</button>
		<nav class="nav" id="nav-principal" aria-label="Principal"><?php cobra_t_menu(); ?></nav>
	</div>
</header>
<main id="contenido">
