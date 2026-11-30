<?php
/** Noticias (listado) y cualquier archivo sin plantilla propia. */
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_home() && get_option( 'page_for_posts' ) ) {
	$titulo = get_the_title( get_option( 'page_for_posts' ) );
} elseif ( is_search() ) {
	$titulo = 'Resultados para «' . get_search_query() . '»';
} elseif ( is_archive() ) {
	$titulo = wp_strip_all_tags( get_the_archive_title() );
} else {
	$titulo = 'Noticias y prensa';
}
$cats = get_categories( array( 'hide_empty' => true ) );
?>
<section class="cabeza-ficha">
	<div class="contenedor">
		<nav class="migas" aria-label="Migas de pan"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> / <?php echo esc_html( $titulo ); ?></nav>
		<h1><?php echo esc_html( $titulo ); ?></h1>
		<?php if ( ( is_home() || is_category() ) && count( $cats ) > 1 ) : ?>
			<div class="filtros">
				<?php $blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ); ?>
				<a href="<?php echo esc_url( $blog ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Todas</a>
				<?php foreach ( $cats as $c ) : ?>
					<a href="<?php echo esc_url( get_category_link( $c ) ); ?>"<?php echo is_category( $c->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<section class="seccion">
	<div class="contenedor">
		<?php if ( have_posts() ) : ?>
			<div class="grilla-noticias">
				<?php
				while ( have_posts() ) {
					the_post();
					cobra_t_noticia( get_post() );
				}
				?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => 'Anterior', 'next_text' => 'Siguiente' ) ); ?>
		<?php else : ?>
			<p class="texto-secundario">No hay publicaciones todavía.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
