<?php
/** Páginas institucionales (Cobra, Cristián, privacidad…). */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="cabeza-ficha">
		<div class="contenedor">
			<?php cobra_t_migas(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>
	</section>
	<section class="seccion" style="padding-top:clamp(32px,5vw,56px)">
		<div class="contenedor nota">
			<?php if ( has_post_thumbnail() ) : ?><figure class="nota-foto"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
			<div class="contenido-editor"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
