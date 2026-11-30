<?php
/** Una noticia. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	$blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#noticias' );
	?>
	<article>
		<section class="cabeza-ficha">
			<div class="contenedor">
				<?php cobra_t_migas( array( $blog => 'Noticias' ) ); ?>
				<div class="noticia-meta">
					<?php if ( $cats ) : ?><span class="categoria-noticia"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time>
				</div>
				<h1 class="titulo-nota"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="texto-secundario" style="margin-top:16px;font-size:19px"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
		</section>
		<section class="seccion" style="padding-top:clamp(32px,5vw,56px)">
			<div class="contenedor nota">
				<?php if ( has_post_thumbnail() ) : ?><figure class="nota-foto"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
				<div class="contenido-editor"><?php the_content(); ?></div>
				<div class="botones" style="margin-top:40px">
					<a class="btn btn-borde" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>" target="_blank" rel="noopener">Compartir por WhatsApp</a>
					<a class="btn btn-texto" href="<?php echo esc_url( $blog ); ?>">Más noticias</a>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
