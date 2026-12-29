<?php
defined( 'ABSPATH' ) || exit;
// Halaman statis dengan template sendiri tetap memakai templatenya.
if ( is_page() && is_page_template() ) {
	include get_page_template();
	return;
}
if ( is_home() && is_paged() ) {
	require __DIR__ . '/index.php';
	return;
}
get_header();
get_template_part( 'bagian/beranda/' . kht_model() );
get_footer();
