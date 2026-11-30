<?php
/** Todos los boxeadores. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<nav class="migas" aria-label="Migas de pan"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> / Boxeadores</nav>
		<h1>Boxeadores Cobra</h1>
		<p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( cobra_opcion( 'box_bajada' ) ); ?></p>
	</div>
</section>
<section class="seccion oscura">
	<div class="contenedor">
		<div class="grilla-boxeadores">
			<?php
			while ( have_posts() ) {
				the_post();
				cobra_t_tarjeta_boxeador( get_post() );
			}
			?>
		</div>
		<?php if ( ! have_posts() ) : ?><p class="texto-secundario">Pronto presentamos a los boxeadores Cobra.</p><?php endif; ?>
		<?php the_posts_pagination( array( 'prev_text' => 'Anterior', 'next_text' => 'Siguiente' ) ); ?>
	</div>
</section>
<?php
get_footer();
