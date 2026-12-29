<?php
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_search() ) {
	$judul = 'Pencarian “' . get_search_query( false ) . '”';
} elseif ( is_category() || is_tag() || is_tax() ) {
	$judul = single_term_title( '', false );
} elseif ( is_author() ) {
	$judul = get_the_author_meta( 'display_name', get_queried_object_id() );
} elseif ( is_archive() ) {
	$judul = wp_strip_all_tags( get_the_archive_title() );
} else {
	$judul = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Semua artikel';
}
$gaya = kht_opt( 'arsip' );
?>
<div class="wrap kepala-hal">
	<?php kht_remah(); ?>
	<h1><?php echo esc_html( $judul ); ?></h1>
	<?php
	if ( is_search() ) {
		echo '<p>' . esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) ) . ' hasil ditemukan</p>';
	} elseif ( ! is_home() ) {
		the_archive_description( '<div class="ket">', '</div>' );
	}
	?>
</div>
<?php
kht_buka_tata();
if ( have_posts() ) {
	echo 'kisi' === $gaya ? '<div class="kisi">' : '<div>';
	while ( have_posts() ) {
		the_post();
		kht_artikel( array( 'kisi' => 'tegak', 'ringkas' => 'teks' )[ $gaya ] ?? 'baris', 'h2' );
	}
	echo '</div>';
	the_posts_pagination( array( 'prev_text' => 'Lebih baru', 'next_text' => 'Lebih lama' ) );
} else {
	echo '<p>Tidak ada artikel yang cocok. Coba kata lain atau yang lebih umum.</p>';
	get_search_form();
}
kht_tutup_tata();
get_footer();
