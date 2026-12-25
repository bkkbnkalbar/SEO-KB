<?php
get_header();
if ( is_search() ) {
	$judul = 'Hasil pencarian: ' . get_search_query();
} elseif ( is_archive() ) {
	$judul = wp_strip_all_tags( get_the_archive_title() );
} else {
	$halaman = get_option( 'page_for_posts' );
	$judul   = $halaman ? get_the_title( $halaman ) : 'Berita';
}
?>
<div class="judul-halaman"><div class="wrap"><h1><?php echo esc_html( $judul ); ?></h1></div></div>
<div class="wrap konten">
	<?php if ( have_posts() ) : ?>
		<div class="grid grid-3">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'card berita-utama' ); ?>>
					<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php bkkbn_thumb(); ?></a>
					<div class="isi">
						<?php bkkbn_meta(); ?>
						<h2 style="font-size:19px"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => '← Sebelumnya', 'next_text' => 'Berikutnya →' ) ); ?>
	<?php else : ?>
		<p>Tidak ada yang ditemukan. Coba kata kunci lain.</p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
