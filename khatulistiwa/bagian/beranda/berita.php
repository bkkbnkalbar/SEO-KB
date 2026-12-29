<?php
defined( 'ABSPATH' ) || exit;
$q       = new WP_Query( array( 'posts_per_page' => 8, 'ignore_sticky_posts' => false, 'no_found_rows' => true ) );
$artikel = array_slice( $q->posts, 0, 8 );
$tulis   = function ( $daftar, $gaya, $h = 'h3', $utama = false ) {
	foreach ( $daftar as $p ) {
		$GLOBALS['post'] = $p;
		setup_postdata( $p );
		kht_artikel( $gaya, $h, $utama );
	}
	wp_reset_postdata();
};
$terkini = kht_opt( 'terkini' ) ? get_posts( array( 'category' => kht_opt( 'terkini' ), 'numberposts' => 1 ) ) : array();
?>
<h1 class="sr"><?php bloginfo( 'name' ); ?></h1>
<?php if ( $terkini ) : ?>
<div class="wrap terkini"><b>Terkini</b> <a href="<?php echo esc_url( get_permalink( $terkini[0] ) ); ?>"><?php echo esc_html( get_the_title( $terkini[0] ) ); ?></a></div>
<?php endif; ?>
<?php if ( $artikel ) : ?>
<section class="wrap muka" aria-label="Berita utama">
	<div class="muka-utama"><?php $tulis( array_slice( $artikel, 0, 1 ), 'besar', 'h2', true ); ?></div>
	<div class="muka-dua"><?php $tulis( array_slice( $artikel, 1, 2 ), 'tegak', 'h2' ); ?></div>
	<?php if ( count( $artikel ) > 3 ) : ?>
	<div class="muka-teks"><h2 class="w-judul">Terbaru</h2><?php $tulis( array_slice( $artikel, 3 ), 'teks' ); ?></div>
	<?php endif; ?>
</section>
<?php else : ?>
<p class="wrap">Belum ada berita. Tulis yang pertama dari menu Pos di dasbor.</p>
<?php endif; ?>
<?php
kht_buka_tata();
kht_isi_halaman();
$blok = array_filter( array( kht_opt( 'blok_1' ), kht_opt( 'blok_2' ), kht_opt( 'blok_3' ), kht_opt( 'blok_4' ) ) );
if ( ! $blok ) {
	$blok = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 4, 'fields' => 'ids' ) );
}
foreach ( $blok as $id ) {
	$kat    = get_category( $id );
	$daftar = $kat && ! is_wp_error( $kat ) ? get_posts( array( 'category' => $id, 'numberposts' => 5 ) ) : array();
	if ( ! $daftar ) {
		continue;
	}
	echo '<section class="blok">';
	kht_judul_garis( $kat->name, get_category_link( $kat ) );
	echo '<div class="blok-kisi"><div>';
	$tulis( array_slice( $daftar, 0, 1 ), 'besar' );
	echo '</div><div>';
	$tulis( array_slice( $daftar, 1 ), 'teks' );
	echo '</div></div></section>';
}
kht_tutup_tata();
