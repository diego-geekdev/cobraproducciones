<?php
/** Sección Clínicas: modalidades, temáticas y formulario de solicitud. */
defined( 'ABSPATH' ) || exit;
$modalidades = cobra_t_activo() ? cobra_terminos( 'cobra_modalidad' ) : array();
?>
<section class="seccion seccion-blanca" id="clinicas" aria-labelledby="clinicas-titulo">
	<div class="contenedor clinicas-grid">
		<div>
			<h2 id="clinicas-titulo"><?php echo esc_html( cobra_opcion( 'cli_titulo' ) ); ?></h2>
			<p class="texto-secundario" style="margin-top:18px"><?php echo esc_html( cobra_opcion( 'cli_bajada' ) ); ?></p>
			<div class="botones" style="margin-top:28px">
				<a class="btn btn-rojo" href="#solicitar-clinica">Solicitar clínica</a>
			</div>
		</div>
		<div>
			<?php if ( $modalidades ) : ?>
				<div class="pestanas" role="tablist" aria-label="Modalidades">
					<?php foreach ( $modalidades as $i => $m ) : ?>
						<button role="tab" id="tab-c<?php echo (int) $i; ?>" aria-controls="panel-c<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"<?php echo $i ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $m->name ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $modalidades as $i => $m ) : ?>
					<div class="modalidad" role="tabpanel" id="panel-c<?php echo (int) $i; ?>" aria-labelledby="tab-c<?php echo (int) $i; ?>"<?php echo $i ? ' hidden' : ''; ?>>
						<h3><?php echo esc_html( $m->name ); ?></h3>
						<p><?php echo esc_html( $m->description ); ?></p>
						<?php $para = get_term_meta( $m->term_id, 'para', true ); ?>
						<?php if ( $para ) : ?><p class="para"><?php echo esc_html( $para ); ?></p><?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
			<?php $temas = cobra_opcion_lineas( 'cli_temas' ); ?>
			<?php if ( $temas ) : ?>
				<p class="temas-titulo">Algunas temáticas</p>
				<ul class="temas">
					<?php foreach ( $temas as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
	<div class="contenedor"><?php cobra_t_form_clinica(); ?></div>
</section>
