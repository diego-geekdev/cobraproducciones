<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<p class="fundada">Error 404</p>
		<h1>Esta página<br><span style="color:var(--rojo)">no está en el ring.</span></h1>
		<p class="texto-secundario" style="margin-top:20px;font-size:19px">Puede que el enlace haya cambiado. Vuelve al inicio o revisa los próximos eventos.</p>
		<div class="botones" style="margin-top:28px">
			<a class="btn btn-rojo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir al inicio</a>
			<a class="btn btn-borde" href="<?php echo esc_url( home_url( '/#eventos' ) ); ?>">Ver eventos</a>
		</div>
	</div>
</section>
<?php
get_footer();
