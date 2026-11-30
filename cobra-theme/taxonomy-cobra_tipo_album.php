<?php
/** Galería: todos los álbumes. */
defined( 'ABSPATH' ) || exit;
get_header();
$tipos = get_terms( array( 'taxonomy' => 'cobra_tipo_album', 'hide_empty' => true ) );
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<nav class="migas" aria-label="Migas de pan"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> / Galería</nav>
		<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : 'Galería'; ?></h1>
		<?php if ( $tipos && ! is_wp_error( $tipos ) ) : ?>
			<div class="filtros">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'cobra_album' ) ); ?>"<?php echo is_tax() ? '' : ' aria-current="page"'; ?>>Todos</a>
				<?php foreach ( $tipos as $t ) : ?>
					<a href="<?php echo esc_url( get_term_link( $t ) ); ?>"<?php echo is_tax( 'cobra_tipo_album', $t->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<section class="seccion oscura">
	<div class="contenedor grilla-noticias">
		<?php
		while ( have_posts() ) :
			the_post();
			$fotos = cobra_t_fotos_album( get_the_ID() );
			$img   = has_post_thumbnail() ? get_post_thumbnail_id() : ( $fotos ? $fotos[0] : 0 );
			?>
			<a class="noticia" href="<?php the_permalink(); ?>">
				<div class="noticia-foto"><?php echo $img ? wp_get_attachment_image( $img, 'cobra-noticia', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; ?></div>
				<div class="noticia-meta"><span class="categoria-noticia"><?php echo (int) count( $fotos ); ?> fotos</span>
					<?php if ( cobra_campo( get_the_ID(), 'fecha' ) ) : ?><time><?php echo esc_html( wp_date( 'j M Y', strtotime( cobra_campo( get_the_ID(), 'fecha' ) ) ) ); ?></time><?php endif; ?></div>
				<h3><?php the_title(); ?></h3>
			</a>
		<?php endwhile; ?>
	</div>
	<div class="contenedor"><?php the_posts_pagination( array( 'prev_text' => 'Anterior', 'next_text' => 'Siguiente' ) ); ?></div>
</section>
<?php
get_footer();
