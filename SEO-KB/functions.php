<?php
defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/pengaturan.php';
require get_template_directory() . '/inc/pembaruan.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array( 'width' => 200, 'height' => 200, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => 'Biru', 'slug' => 'biru', 'color' => '#1d71b8' ),
				array( 'name' => 'Navy', 'slug' => 'navy', 'color' => '#0d2f4f' ),
				array( 'name' => 'Emas', 'slug' => 'emas', 'color' => '#c99a2e' ),
			)
		);
		register_nav_menus( array( 'utama' => 'Menu Utama', 'footer' => 'Menu Footer' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'bkkbn-font', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'bkkbn', get_stylesheet_uri(), array(), $v );
		if ( is_front_page() ) {
			wp_enqueue_script( 'bkkbn-slider', get_template_directory_uri() . '/assets/slider.js', array(), $v, true );
		}
		wp_enqueue_script( 'bkkbn-nav', get_template_directory_uri() . '/assets/nav.js', array(), $v, true );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.className+=' js';</script>\n";
	},
	1
);

/** Logo dari Sesuaikan > Identitas Situs; bila kosong pakai logo bawaan tema. */
function bkkbn_logo_url() {
	$id  = get_theme_mod( 'custom_logo' );
	$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	return $url ? $url : get_template_directory_uri() . '/assets/logo.png';
}

/**
 * Logo lengkap (lambang + tulisan) yang diunggah manual ke wp-content/uploads.
 * Mengembalikan '' bila berkasnya belum ada.
 */
function bkkbn_logo_lengkap() {
	$nama = ltrim( bkkbn_opt( 'logo_berkas' ), '/' );
	if ( ! $nama || false !== strpos( $nama, '..' ) ) {
		return '';
	}
	$up    = wp_get_upload_dir();
	$jalur = $up['basedir'] . '/' . $nama;
	if ( ! is_file( $jalur ) ) {
		return '';
	}
	// Versi berdasarkan waktu berkas, agar logo pengganti tidak tertahan cache.
	return $up['baseurl'] . '/' . str_replace( '%2F', '/', rawurlencode( $nama ) ) . '?v=' . filemtime( $jalur );
}

/** Gambar unggulan, atau logo samar bila artikel tak punya gambar. */
function bkkbn_thumb( $ukuran = 'medium_large' ) {
	echo '<span class="thumb">';
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $ukuran );
	} else {
		echo '<img class="thumb-logo" src="' . esc_url( bkkbn_logo_url() ) . '" alt="">';
	}
	echo '</span>';
}

function bkkbn_meta() {
	$kat = get_the_category();
	$teks = $kat ? $kat[0]->name . ' · ' : '';
	echo '<span class="meta">' . esc_html( $teks . get_the_date() ) . '</span>';
}

/** Petunjuk isian kosong, hanya terlihat oleh pengelola. */
function bkkbn_petunjuk( $teks ) {
	return current_user_can( 'edit_theme_options' ) ? '[' . $teks . ']' : '';
}
