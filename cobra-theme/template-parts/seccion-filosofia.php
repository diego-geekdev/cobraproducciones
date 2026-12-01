<?php
/** Filosofía Cobra: frase de marca, texto y valores. */
defined( 'ABSPATH' ) || exit;
?>
<section class="seccion filosofia" id="cobra" aria-labelledby="cobra-titulo">
	<img class="marca-agua" src="<?php echo esc_url( cobra_t_img( 'simbolo-rojo.png' ) ); ?>" alt="">
	<div class="contenedor">
		<h2 id="cobra-titulo" class="sr-only">Filosofía Cobra</h2>
		<p class="cita-marca"><?php echo cobra_t_enfasis( cobra_opcion( 'cita' ) ); // phpcs:ignore ?></p>
		<p class="intro-cobra"><?php echo esc_html( cobra_opcion( 'intro' ) ); ?></p>
		<div class="valores">
			<?php foreach ( cobra_opcion_pares( 'valores' ) as $v ) : ?>
				<div class="valor"><h3><?php echo esc_html( $v[0] ); ?></h3><p><?php echo esc_html( $v[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
