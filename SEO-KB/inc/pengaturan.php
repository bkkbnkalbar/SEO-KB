<?php
/**
 * Semua isian beranda, bisa diubah di Tampilan > Sesuaikan > Pengaturan Tema BKKBN.
 * Format: kunci => [ label, default, jenis ].
 */
defined( 'ABSPATH' ) || exit;

function bkkbn_bagian() {
	$b = array(
		'kontak' => array(
			'Kontak & tautan atas',
			array(
				'logo_berkas' => array( 'Nama berkas logo di wp-content/uploads (contoh: 2026/12/logo.png)', 'LOGO_KEMENDUKBANGGA_COLOUR.png', 'text' ),
				'telepon'   => array( 'Telepon', '', 'text' ),
				'email'     => array( 'Email resmi', '', 'email' ),
				'jam'       => array( 'Jam layanan', 'Senin–Jumat, 07.30–16.00 WIB', 'text' ),
				'alamat'    => array( 'Alamat kantor', '', 'textarea' ),
				'url_lapor' => array( 'Tautan SP4N-LAPOR!', 'https://www.lapor.go.id', 'url' ),
				'url_pusat' => array( 'Tautan Kemendukbangga Pusat', 'https://www.kemendukbangga.go.id', 'url' ),
				'sosmed_ig' => array( 'Instagram', '', 'url' ),
				'sosmed_yt' => array( 'YouTube', '', 'url' ),
				'sosmed_fb' => array( 'Facebook', '', 'url' ),
			),
		),
		'hero' => array(
			'Beranda: bagian utama',
			array(
				'hero_foto'  => array( 'Foto utama (disarankan 1920×900)', '', 'image' ),
				'hero_badge' => array( 'Label kecil', 'Selamat datang', 'text' ),
				'hero_judul' => array( 'Judul', 'Membangun keluarga berkualitas di Kalimantan Barat', 'text' ),
				'hero_teks'  => array( 'Keterangan', 'Informasi program, layanan, dan keterbukaan informasi publik Perwakilan Kemendukbangga/BKKBN Provinsi Kalimantan Barat.', 'textarea' ),
			),
		),
		'banner' => array(
			'Beranda: slider banner',
			array(),
		),
	);

	for ( $n = 1; $n <= 5; $n++ ) {
		$b['banner'][1][ "banner_{$n}_foto" ] = array( "Banner $n: gambar (disarankan 1200×400)", '', 'image' );
		$b['banner'][1][ "banner_{$n}_ket" ]  = array( "Banner $n: keterangan gambar (untuk pembaca layar)", '', 'text' );
		$b['banner'][1][ "banner_{$n}_url" ]  = array( "Banner $n: tautan saat diklik (opsional)", '', 'url' );
	}

	$kelompok = array(
		'cepat' => array(
			'Beranda: tautan cepat',
			array(
				array( 'Jadwal Zoom', 'Rapat & presensi daring' ),
				array( 'Rekaman Zoom', 'Arsip rapat terekam' ),
				array( 'Daftar Hadir', 'Rapat kantor' ),
				array( 'Permohonan Informasi', 'Layanan PPID' ),
				array( 'Pengaduan', 'SP4N-LAPOR!' ),
				array( 'FAQ', 'Pertanyaan umum' ),
			),
		),
		'program' => array(
			'Beranda: program prioritas',
			array(
				array( 'Percepatan Penurunan Stunting', '' ),
				array( 'Kampung Keluarga Berkualitas', '' ),
				array( 'Keluarga Berencana & Kesehatan Reproduksi', '' ),
				array( 'Ketahanan Keluarga & GenRe', '' ),
			),
		),
		'ppid' => array(
			'Beranda: kotak PPID',
			array(
				array( 'Informasi Berkala', 'Laporan, anggaran, kinerja' ),
				array( 'Informasi Serta-merta', 'Informasi yang wajib segera diumumkan' ),
				array( 'Informasi Setiap Saat', 'Tersedia untuk diakses publik' ),
				array( 'Daftar Informasi Publik', 'DIP & informasi dikecualikan' ),
				array( 'Standar Layanan', 'Maklumat, SOP, biaya' ),
				array( 'Survei Kepuasan', 'Nilai layanan kami' ),
			),
		),
	);
	foreach ( $kelompok as $id => $k ) {
		$isian = array();
		foreach ( $k[1] as $i => $item ) {
			$n = $i + 1;
			$isian[ "{$id}_{$n}_judul" ] = array( "Kotak $n: judul (kosongkan untuk sembunyikan)", $item[0], 'text' );
			$isian[ "{$id}_{$n}_ket" ]   = array( "Kotak $n: keterangan", $item[1], 'text' );
			$isian[ "{$id}_{$n}_url" ]   = array( "Kotak $n: tautan", '', 'url' );
		}
		$b[ $id ] = array( $k[0], $isian );
	}

	$b['lain'] = array(
		'Beranda: berita, PPID, Zona Integritas',
		array(
			'kat_pengumuman' => array( 'Slug kategori pengumuman', 'pengumuman', 'text' ),
			'url_permohonan' => array( 'Tautan Ajukan Permohonan', '', 'url' ),
			'url_keberatan'  => array( 'Tautan Ajukan Keberatan', '', 'url' ),
			'url_maklumat'   => array( 'Tautan Maklumat Pelayanan', '', 'url' ),
			'url_gratifikasi' => array( 'Tautan Laporkan Gratifikasi', '', 'url' ),
		),
	);
	return $b;
}

/** Ambil isian; default dipakai bila belum pernah disimpan. */
function bkkbn_opt( $kunci ) {
	static $default = null;
	if ( null === $default ) {
		$default = array();
		foreach ( bkkbn_bagian() as $bagian ) {
			foreach ( $bagian[1] as $k => $f ) {
				$default[ $k ] = $f[1];
			}
		}
	}
	return get_theme_mod( $kunci, isset( $default[ $kunci ] ) ? $default[ $kunci ] : '' );
}

/** Tautan untuk kotak yang belum diisi diarahkan ke '#'. */
function bkkbn_url( $kunci ) {
	$u = bkkbn_opt( $kunci );
	return $u ? $u : '#';
}

add_action(
	'customize_register',
	function ( $wp ) {
		$wp->add_panel( 'bkkbn', array( 'title' => 'Pengaturan Tema BKKBN', 'priority' => 30 ) );
		$bersih = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'email'    => 'sanitize_email',
			'url'      => 'esc_url_raw',
			'image'    => 'esc_url_raw',
		);
		foreach ( bkkbn_bagian() as $id => $bagian ) {
			$wp->add_section( "bkkbn_$id", array( 'title' => $bagian[0], 'panel' => 'bkkbn' ) );
			foreach ( $bagian[1] as $k => $f ) {
				$wp->add_setting( $k, array( 'default' => $f[1], 'sanitize_callback' => $bersih[ $f[2] ] ) );
				$atur = array( 'label' => $f[0], 'section' => "bkkbn_$id" );
				if ( 'image' === $f[2] ) {
					$wp->add_control( new WP_Customize_Image_Control( $wp, $k, $atur ) );
				} else {
					$wp->add_control( $k, $atur + array( 'type' => $f[2] ) );
				}
			}
		}
	}
);
