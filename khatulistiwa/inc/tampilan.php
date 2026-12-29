<?php
/** Fungsi bantu untuk template. */
defined( 'ABSPATH' ) || exit;

function kht_susunan_kepala() {
	$k = kht_opt( 'kepala' );
	if ( 'otomatis' !== $k ) {
		return $k;
	}
	return 'berita' === kht_model() ? 'dua' : 'sebaris';
}

function kht_ikon( $n ) {
	$i = array(
		'cari'     => '<circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/>',
		'tutup'    => '<path d="M5 5l14 14M19 5L5 19"/>',
		'mode'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 3.5a8.5 8.5 0 0 1 0 17z" fill="currentColor"/>',
		'menu'     => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'maju'     => '<path d="M9 5l7 7-7 7"/>',
	);
	return '<svg class="ikon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $i[ $n ] . '</svg>';
}

/** Gambar cakrawala untuk artikel tanpa foto; bentuknya tetap untuk tiap artikel. */
function kht_cakrawala( $benih ) {
	$x   = 90 + ( $benih * 67 ) % 220;
	$r   = 38 + ( $benih * 29 ) % 40;
	$y   = 140 + ( $benih * 13 ) % 36;
	$tan = array( 'var(--utama)', 'var(--pekat)', 'var(--utama)' );
	$s   = '<svg class="cakrawala" aria-hidden="true" viewBox="0 0 400 260" preserveAspectRatio="xMidYMid slice"><path fill="' . $tan[ $benih % 3 ] . '" d="M0 0h400v260H0z"/>';
	$s  .= sprintf( '<path fill="var(--aksen)" d="M%d %da%d %d 0 0 1 %d 0z"/>', $x - $r, $y, $r, $r, 2 * $r );
	$s  .= sprintf( '<path fill="#000" fill-opacity=".22" d="M0 %dh400v%dH0z"/>', $y, 260 - $y );
	for ( $n = 0; $n < 5; $n++ ) {
		$w  = $r * ( 1.7 - $n * .3 );
		$s .= sprintf( '<path fill="var(--aksen)" fill-opacity="%.2f" d="M%.1f %dh%.1fv3h-%.1fz"/>', .85 - $n * .15, $x - $w / 2, $y + 9 + $n * 12, $w, $w );
	}
	return $s . '</svg>';
}

function kht_gambar( $ukuran = 'kht-sedang', $kelas = '', $utama = false ) {
	echo '<span class="gambar ' . esc_attr( $kelas ) . '">';
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $ukuran, array( 'alt' => '' ) + ( $utama ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array() ) );
	} else {
		echo kht_cakrawala( get_the_ID() ); // SVG dari tema.
	}
	echo '</span>';
}

/** Tanggal Indonesia; artikel di bawah 24 jam ditulis "3 jam lalu". */
function kht_tanggal( $p = null, $relatif = true ) {
	$t     = get_post_timestamp( $p );
	$lalu  = time() - $t;
	$bulan = array( 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
	if ( $relatif && $lalu >= 0 && $lalu < DAY_IN_SECONDS ) {
		return $lalu < HOUR_IN_SECONDS ? max( 1, floor( $lalu / 60 ) ) . ' menit lalu' : floor( $lalu / HOUR_IN_SECONDS ) . ' jam lalu';
	}
	return wp_date( 'j', $t ) . ' ' . $bulan[ wp_date( 'n', $t ) - 1 ] . ' ' . wp_date( 'Y', $t );
}

function kht_hari_ini() {
	$hari  = array( 'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu' );
	$bulan = array( 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
	return $hari[ wp_date( 'w' ) ] . ', ' . wp_date( 'j' ) . ' ' . $bulan[ wp_date( 'n' ) - 1 ] . ' ' . wp_date( 'Y' );
}

function kht_meta( $kategori = true ) {
	$k = $kategori && 'post' === get_post_type() ? get_the_category() : array();
	echo '<span class="meta">';
	if ( $k ) {
		echo '<a class="kat" href="' . esc_url( get_category_link( $k[0] ) ) . '">' . esc_html( $k[0]->name ) . '</a> ';
	}
	echo '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( kht_tanggal() ) . '</time></span>';
}

/** Kartu artikel. $gaya: besar, tegak, baris, teks. */
function kht_artikel( $gaya, $h = 'h3', $utama = false ) {
	$ringkas = in_array( $gaya, array( 'besar', 'baris' ), true );
	echo '<article class="art art-' . esc_attr( $gaya ) . '">';
	if ( 'teks' !== $gaya ) {
		echo '<a class="art-gambar" href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">';
		kht_gambar( 'besar' === $gaya ? 'kht-lebar' : 'kht-sedang', '', $utama );
		echo '</a>';
	}
	echo '<div class="art-isi">';
	echo "<$h class='art-judul'><a href='" . esc_url( get_permalink() ) . "'>" . esc_html( get_the_title() ) . "</a></$h>";
	if ( $ringkas ) {
		echo '<p>' . esc_html( wp_trim_words( get_the_excerpt(), 'besar' === $gaya ? 32 : 22 ) ) . '</p>';
	}
	kht_meta( 'teks' !== $gaya );
	echo '</div></article>';
}

function kht_judul_garis( $teks, $url = '', $label = 'Lihat semua' ) {
	echo '<div class="judul-garis"><h2>' . esc_html( $teks ) . '</h2>';
	if ( $url ) {
		echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '<span class="sr"> ' . esc_html( $teks ) . '</span></a>';
	}
	echo '</div>';
}

function kht_url_berita() {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : '';
}

/** Posisi sidebar untuk halaman yang sedang dibuka. */
function kht_sisi() {
	if ( is_page_template( 'templates/tanpa-sidebar.php' ) || is_page_template( 'templates/lebar-penuh.php' ) ) {
		return 'tanpa';
	}
	if ( is_page_template( 'templates/dengan-sidebar.php' ) ) {
		$s = kht_opt( 'sb_halaman' );
		return 'tanpa' === $s ? 'kanan' : $s;
	}
	if ( is_front_page() && ! is_paged() || 0 === strpos( (string) get_page_template_slug(), 'templates/beranda-' ) && is_page() ) {
		return kht_opt( 'sb_beranda' );
	}
	if ( is_single() ) {
		return kht_opt( 'sb_artikel' );
	}
	return is_page() ? kht_opt( 'sb_halaman' ) : kht_opt( 'sb_arsip' );
}

function kht_buka_tata() {
	echo '<div class="wrap tata tata-' . esc_attr( kht_sisi() ) . '"><div class="tata-isi">';
}

function kht_tutup_tata() {
	echo '</div>';
	if ( 'tanpa' !== kht_sisi() ) {
		get_sidebar();
	}
	echo '</div>';
}

function kht_sosial() {
	$d = '';
	foreach ( array( 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'x' => 'X' ) as $k => $n ) {
		if ( kht_opt( $k ) ) {
			$d .= '<li><a href="' . esc_url( kht_opt( $k ) ) . '" rel="me">' . $n . '</a></li>';
		}
	}
	echo $d ? '<ul class="sosial">' . $d . '</ul>' : '';
}

function kht_remah_data() {
	$id = get_queried_object_id();
	$r  = array( array( 'Beranda', home_url( '/' ) ) );
	if ( is_single() && get_the_category( $id ) ) {
		$k   = get_the_category( $id )[0];
		$r[] = array( $k->name, get_category_link( $k ) );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $p ) {
			$r[] = array( get_the_title( $p ), get_permalink( $p ) );
		}
	}
	return $r;
}

function kht_remah() {
	if ( ! kht_opt( 'remah' ) || is_front_page() ) {
		return;
	}
	echo '<nav class="remah" aria-label="Jejak navigasi"><ol>';
	foreach ( kht_remah_data() as $x ) {
		echo '<li><a href="' . esc_url( $x[1] ) . '">' . esc_html( $x[0] ) . '</a></li>';
	}
	echo '</ol></nav>';
}

function kht_menit_baca() {
	$n = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) ) ) );
	return max( 1, (int) round( $n / 200 ) );
}

/** Beri id pada h2 agar bisa dirujuk daftar isi. */
function kht_daftar_isi( $html ) {
	$isi  = array();
	$html = preg_replace_callback(
		'/<h2\b([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$isi ) {
			$teks = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $teks ) {
				return $m[0];
			}
			if ( preg_match( '/\bid=["\']([^"\']+)["\']/', $m[1], $x ) ) {
				$isi[] = array( $x[1], $teks );
				return $m[0];
			}
			$id    = 'b' . ( count( $isi ) + 1 ) . '-' . sanitize_title( $teks );
			$isi[] = array( $id, $teks );
			return '<h2 id="' . esc_attr( $id ) . '"' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$html
	);
	if ( count( $isi ) < 3 ) {
		return $html;
	}
	$d = '<details class="daftar-isi"><summary>Isi artikel</summary><ol>';
	foreach ( $isi as $x ) {
		$d .= '<li><a href="#' . esc_attr( $x[0] ) . '">' . esc_html( $x[1] ) . '</a></li>';
	}
	return $d . '</ol></details>' . $html;
}
add_filter(
	'the_content',
	function ( $html ) {
		return is_single() && in_the_loop() && is_main_query() && kht_opt( 'art_isi' ) ? kht_daftar_isi( $html ) : $html;
	},
	20
);

function kht_bagikan() {
	$u = rawurlencode( get_permalink() );
	$j = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
	$t = array(
		'WhatsApp' => "https://wa.me/?text=$j%20$u",
		'Facebook' => "https://www.facebook.com/sharer/sharer.php?u=$u",
		'Telegram' => "https://t.me/share/url?url=$u&text=$j",
		'X'        => "https://twitter.com/intent/tweet?url=$u&text=$j",
	);
	echo '<div class="bagikan"><span>Bagikan</span>';
	foreach ( $t as $n => $l ) {
		echo '<a href="' . esc_url( $l ) . '" target="_blank" rel="noopener">' . esc_html( $n ) . '</a>';
	}
	echo '<button type="button" data-salin="' . esc_url( get_permalink() ) . '">Salin tautan</button></div>';
}

/** Petunjuk yang hanya terlihat oleh pengelola situs. */
function kht_petunjuk( $teks, $bagian ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		echo '<p class="petunjuk">' . esc_html( $teks ) . ' <a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=kht_' . $bagian ) ) . '">Atur sekarang</a> <small>(hanya terlihat oleh pengelola)</small></p>';
	}
}

/** Isi halaman statis yang dijadikan beranda tetap ditampilkan. */
function kht_isi_halaman() {
	if ( is_page() && '' !== trim( get_post_field( 'post_content', get_queried_object_id() ) ) ) {
		while ( have_posts() ) {
			the_post();
			echo '<div class="isi isi-beranda">';
			the_content();
			echo '</div>';
		}
	}
}
