<?php defined( 'ABSPATH' ) || exit; ?>
</main>

<footer class="pie">
	<div class="contenedor">
		<div>
			<?php cobra_t_logo(); ?>
			<p><?php echo esc_html( cobra_opcion( 'pie_frase' ) ); ?></p>
			<p><?php echo esc_html( cobra_opcion( 'pie_linea' ) ); ?></p>
		</div>
		<div>
			<h3>Sitio</h3>
			<?php
			if ( has_nav_menu( 'pie' ) ) {
				wp_nav_menu( array( 'theme_location' => 'pie', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				foreach ( array( 'eventos' => 'Eventos', 'transmisiones' => 'Transmisiones', 'clinicas' => 'Clínicas', 'sponsors' => 'Sponsors', 'noticias' => 'Noticias', 'galeria' => 'Galería', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto' ) as $a => $t ) {
					echo '<li><a href="' . esc_url( cobra_t_url( $a ) ) . '">' . esc_html( $t ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</div>
		<div>
			<h3>Redes</h3>
			<ul>
				<?php foreach ( cobra_t_redes() as $t => $u ) : ?>
					<li><a href="<?php echo esc_url( $u ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $t ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="legal">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></span>
			<span>
				<?php
				if ( has_nav_menu( 'legal' ) ) {
					wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'depth' => 1, 'items_wrap' => '%3$s', 'menu_class' => '' ) );
				} elseif ( get_privacy_policy_url() ) {
					echo '<a href="' . esc_url( get_privacy_policy_url() ) . '">Política de privacidad</a>';
				}
				?>
				&nbsp; <a href="https://geekdev.cl" rel="noopener" target="_blank">Sitio por GeekDev</a>
			</span>
		</div>
	</div>
</footer>

<?php
$wa = cobra_t_whatsapp();
if ( $wa ) :
	?>
	<a class="whatsapp" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="Escribir a Cobra por WhatsApp">
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3C6.9 3 3 6.6 3 11.2c0 2.3 1 4.4 2.7 5.9L5 21l4.2-1.9c.9.3 1.8.4 2.8.4 5.1 0 9-3.6 9-8.2S17.1 3 12 3zm-4 9.4a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6zm4 0a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6zm4 0a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6z"/></svg>
	</a>
<?php endif; ?>

<div class="cta-movil">
	<?php if ( cobra_t_en_vivo() ) : ?>
		<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'transmisiones' ) ); ?>"><span class="punto-vivo punto-solo" aria-hidden="true"></span>Ver en vivo</a>
	<?php else : ?>
		<a class="btn btn-rojo" href="<?php echo esc_url( cobra_t_url( 'proximo' ) ); ?>">Próximo evento</a>
	<?php endif; ?>
	<a class="btn btn-borde" href="<?php echo esc_url( cobra_t_contacto_url() ); ?>">Contactar</a>
</div>

<?php cobra_t_visor(); ?>
<?php wp_footer(); ?>
</body>
</html>
