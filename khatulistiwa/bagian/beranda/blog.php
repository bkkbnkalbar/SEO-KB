<?php
defined( 'ABSPATH' ) || exit;
$judul = kht_opt( 'blog_judul' ) ? kht_opt( 'blog_judul' ) : get_bloginfo( 'description' );
$q     = is_home() ? $GLOBALS['wp_query'] : new WP_Query( array( 'post_type' => 'post', 'no_found_rows' => true ) );
?>
<div class="wrap pembuka">
	<h1><?php echo esc_html( $judul ? $judul : get_bloginfo( 'name' ) ); ?></h1>
	<?php if ( kht_opt( 'blog_teks' ) ) : ?><p><?php echo esc_html( kht_opt( 'blog_teks' ) ); ?></p><?php endif; ?>
</div>
<?php
kht_buka_tata();
kht_isi_halaman();
$n = 0;
while ( $q->have_posts() ) {
	$q->the_post();
	kht_artikel( 0 === $n ? 'besar' : 'baris', 'h2', 0 === $n );
	$n++;
}
wp_reset_postdata();
if ( ! $n ) {
	echo '<p>Belum ada artikel. Tulis yang pertama dari menu Pos di dasbor.</p>';
}
if ( is_home() ) {
	the_posts_pagination( array( 'prev_text' => 'Lebih baru', 'next_text' => 'Lebih lama' ) );
} elseif ( kht_url_berita() ) {
	echo '<p><a class="tombol" href="' . esc_url( kht_url_berita() ) . '">Semua artikel</a></p>';
}
kht_tutup_tata();
