<?php
/** Sección Contacto: canales y formulario. */
defined( 'ABSPATH' ) || exit;
$wa     = cobra_t_whatsapp();
$correo = cobra_t_ajuste( 'correo_publico', 'contacto@cobraproducciones.cl' );
$redes  = cobra_t_redes();
?>
<?php $en_pagina = ! empty( $args['pagina'] ); ?>
<section class="seccion<?php echo $en_pagina ? '' : ' oscura'; ?>" id="formulario" aria-labelledby="contacto-titulo">
	<div class="contenedor contacto-grid">
		<div>
			<h2 id="contacto-titulo"<?php echo $en_pagina ? ' class="subtitulo-chico"' : ''; ?>><?php echo esc_html( $en_pagina ? 'Canales' : cobra_opcion( 'con_titulo' ) ); ?></h2>
			<?php if ( ! $en_pagina ) : ?>
				<p class="texto-secundario" style="margin-top:16px"><?php echo esc_html( cobra_opcion( 'con_bajada' ) ); ?></p>
			<?php endif; ?>
			<ul class="canales">
				<?php if ( $wa ) : ?>
					<li><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp <span>Respuesta más rápida</span></a></li>
				<?php endif; ?>
				<?php if ( ! empty( $redes['Instagram'] ) ) : ?>
					<li><a href="<?php echo esc_url( $redes['Instagram'] ); ?>" target="_blank" rel="noopener">Instagram <span>@<?php echo esc_html( trim( wp_parse_url( $redes['Instagram'], PHP_URL_PATH ), '/' ) ); ?></span></a></li>
				<?php endif; ?>
				<li><a href="mailto:<?php echo esc_attr( antispambot( $correo ) ); ?>">Correo <span><?php echo esc_html( antispambot( $correo ) ); ?></span></a></li>
			</ul>
		</div>
		<?php cobra_t_form_contacto(); ?>
	</div>
</section>
