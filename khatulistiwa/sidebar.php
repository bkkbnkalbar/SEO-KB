<?php
defined( 'ABSPATH' ) || exit;
$area = is_single() && is_active_sidebar( 'artikel' ) ? 'artikel' : 'utama';
?>
<aside class="sidebar<?php echo kht_opt( 'sb_lengket' ) ? ' sidebar-lengket' : ''; ?>" aria-label="Sidebar"><div class="sidebar-dalam">
<?php
if ( is_active_sidebar( $area ) ) {
	dynamic_sidebar( $area );
} else {
	// Isi awal sampai pengelola mengatur widget sendiri.
	$w = array( 'before_widget' => '<section class="widget">', 'after_widget' => '</section>', 'before_title' => '<h2 class="w-judul">', 'after_title' => '</h2>' );
	the_widget( 'Kht_Widget_Artikel', array( 'title' => 'Terpopuler', 'urut' => 'populer', 'jumlah' => 5 ), $w );
	the_widget( 'WP_Widget_Categories', array( 'title' => 'Kategori', 'count' => 1 ), $w );
	the_widget( 'WP_Widget_Archives', array( 'title' => 'Arsip', 'dropdown' => 1 ), $w );
}
?>
</div></aside>
