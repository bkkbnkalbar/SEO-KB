<?php
/**
 * Seluruh pengaturan tema: Tampilan > Sesuaikan > Pengaturan Khatulistiwa.
 * Format isian: kunci => [ label, bawaan, jenis, pilihan|keterangan ].
 */
defined( 'ABSPATH' ) || exit;

function kht_bagian() {
	static $b = null;
	if ( null !== $b ) {
		return $b;
	}
	$sisi = array( 'kanan' => 'Kanan', 'kiri' => 'Kiri', 'tanpa' => 'Tanpa sidebar' );
	$b    = array(
		'gaya'    => array(
			'1. Model & warna',
			array(
				'model'       => array( 'Model situs', 'blog', 'model', array( 'blog' => 'Blog sederhana', 'berita' => 'Portal berita', 'instansi' => 'Profil instansi' ) ),
				'palet'       => array( 'Gaya warna', 'khatulistiwa', 'palet' ),
				'warna_utama' => array( 'Warna utama (jika memilih Warna sendiri)', '#1d71b8', 'color' ),
				'warna_aksen' => array( 'Warna aksen (jika memilih Warna sendiri)', '#e0aa2f', 'color' ),
				'mode'        => array( 'Mode tampilan', 'terang', 'select', array( 'terang' => 'Terang', 'gelap' => 'Gelap', 'otomatis' => 'Ikuti perangkat pengunjung' ) ),
				'tombol_mode' => array( 'Tampilkan tombol terang/gelap', true, 'checkbox' ),
			),
		),
		'huruf'   => array(
			'2. Huruf & bentuk',
			array(
				'huruf'  => array( 'Pasangan huruf', 'otomatis', 'select', array( 'otomatis' => 'Otomatis sesuai model', 'blog' => 'Bricolage Grotesque + Source Serif', 'berita' => 'Libre Franklin + Source Serif', 'instansi' => 'Red Hat Display + Red Hat Text', 'sistem' => 'Huruf perangkat (paling ringan)' ) ),
				'ukuran' => array( 'Ukuran teks artikel (px)', 18, 'number', array( 'min' => 15, 'max' => 22, 'step' => 1 ) ),
				'lebar'  => array( 'Lebar situs (px)', 1240, 'number', array( 'min' => 960, 'max' => 1440, 'step' => 20 ) ),
				'sudut'  => array( 'Sudut gambar & tombol', 'halus', 'select', array( 'siku' => 'Siku', 'halus' => 'Halus', 'bulat' => 'Membulat' ) ),
			),
		),
		'kepala'  => array(
			'3. Header',
			array(
				'kepala'      => array( 'Susunan header', 'otomatis', 'select', array( 'otomatis' => 'Otomatis sesuai model', 'sebaris' => 'Logo dan menu sebaris', 'dua' => 'Menu berwarna di bawah logo', 'tengah' => 'Logo dan menu di tengah' ) ),
				'lengket'     => array( 'Header tetap terlihat saat digulir', true, 'checkbox' ),
				'tinggi_logo' => array( 'Tinggi logo (px)', 52, 'number', array( 'min' => 28, 'max' => 110, 'step' => 2 ) ),
				'nama_situs'  => array( 'Tampilkan nama situs di samping logo', true, 'checkbox' ),
				'cari'        => array( 'Tampilkan tombol pencarian', true, 'checkbox' ),
				'pita'        => array( 'Teks baris paling atas (kosongkan untuk sembunyikan)', '', 'text' ),
				'pita_tgl'    => array( 'Tampilkan tanggal hari ini di baris atas', false, 'checkbox' ),
				'ajak_teks'   => array( 'Tombol ajakan: teks', '', 'text' ),
				'ajak_url'    => array( 'Tombol ajakan: tautan', '', 'url' ),
			),
		),
		'sidebar' => array(
			'4. Sidebar',
			array(
				'sb_beranda' => array( 'Beranda', 'kanan', 'select', $sisi ),
				'sb_arsip'   => array( 'Arsip, kategori, dan pencarian', 'kanan', 'select', $sisi ),
				'sb_artikel' => array( 'Artikel', 'kanan', 'select', $sisi ),
				'sb_halaman' => array( 'Halaman', 'tanpa', 'select', $sisi ),
				'sb_lebar'   => array( 'Lebar sidebar (px)', 320, 'number', array( 'min' => 260, 'max' => 400, 'step' => 10 ) ),
				'sb_lengket' => array( 'Sidebar ikut turun saat digulir', true, 'checkbox' ),
			),
		),
		'artikel' => array(
			'5. Artikel & arsip',
			array(
				'arsip'       => array( 'Susunan arsip', 'daftar', 'select', array( 'daftar' => 'Daftar', 'kisi' => 'Kisi', 'ringkas' => 'Judul saja' ) ),
				'remah'       => array( 'Jejak navigasi (breadcrumb)', true, 'checkbox' ),
				'art_gambar'  => array( 'Gambar unggulan di artikel', true, 'checkbox' ),
				'art_penulis' => array( 'Nama & profil penulis', true, 'checkbox' ),
				'art_waktu'   => array( 'Lama membaca', true, 'checkbox' ),
				'art_isi'     => array( 'Daftar isi otomatis (3 subjudul atau lebih)', true, 'checkbox' ),
				'art_bagi'    => array( 'Tombol bagikan', true, 'checkbox' ),
				'art_terkait' => array( 'Artikel terkait', true, 'checkbox' ),
				'seo'         => array( 'Tag SEO bawaan (mati sendiri bila ada plugin SEO)', true, 'checkbox' ),
				'hitung'      => array( 'Hitung pembaca untuk daftar terpopuler', true, 'checkbox' ),
			),
		),
		'blog'    => array(
			'Beranda blog',
			array(
				'blog_judul' => array( 'Kalimat pembuka (kosong = slogan situs)', '', 'text' ),
				'blog_teks'  => array( 'Keterangan singkat', '', 'textarea' ),
			),
			'blog',
		),
		'berita'  => array(
			'Beranda berita',
			array(
				'terkini' => array( 'Baris "Terkini" dari kategori', 0, 'kategori' ),
				'blok_1'  => array( 'Blok kategori 1', 0, 'kategori' ),
				'blok_2'  => array( 'Blok kategori 2', 0, 'kategori' ),
				'blok_3'  => array( 'Blok kategori 3', 0, 'kategori' ),
				'blok_4'  => array( 'Blok kategori 4', 0, 'kategori' ),
			),
			'berita',
			'Bila keempat blok dikosongkan, kategori dengan artikel terbanyak dipakai otomatis.',
		),
		'inst'    => array(
			'Beranda instansi: utama',
			array(
				'inst_judul' => array( 'Judul (kosong = nama situs)', '', 'text' ),
				'inst_teks'  => array( 'Keterangan (kosong = slogan situs)', '', 'textarea' ),
				'inst_foto'  => array( 'Foto utama (disarankan 1400×1100)', '', 'image' ),
				'inst_t1'    => array( 'Tombol 1: teks', 'Lihat layanan', 'text' ),
				'inst_u1'    => array( 'Tombol 1: tautan', '#layanan', 'url' ),
				'inst_t2'    => array( 'Tombol 2: teks', '', 'text' ),
				'inst_u2'    => array( 'Tombol 2: tautan', '', 'url' ),
				'inst_umum'  => array( 'Kategori pengumuman', 0, 'kategori' ),
			),
			'instansi',
		),
		'layanan' => array( 'Beranda instansi: layanan', array(), 'instansi' ),
		'pimpin'  => array(
			'Beranda instansi: pimpinan & angka',
			array(
				'pim_foto'    => array( 'Foto pimpinan (disarankan 800×1000)', '', 'image' ),
				'pim_nama'    => array( 'Nama', '', 'text' ),
				'pim_jabatan' => array( 'Jabatan', '', 'text' ),
				'pim_teks'    => array( 'Sambutan', '', 'textarea' ),
			),
			'instansi',
			'Bagian pimpinan dan angka hanya tampil bila diisi.',
		),
		'kaki'    => array(
			'Kontak, media sosial & footer',
			array(
				'alamat'    => array( 'Alamat', '', 'textarea' ),
				'telepon'   => array( 'Telepon', '', 'text' ),
				'surel'     => array( 'Email', '', 'email' ),
				'jam'       => array( 'Jam layanan', '', 'text' ),
				'instagram' => array( 'Instagram', '', 'url' ),
				'youtube'   => array( 'YouTube', '', 'url' ),
				'facebook'  => array( 'Facebook', '', 'url' ),
				'tiktok'    => array( 'TikTok', '', 'url' ),
				'x'         => array( 'X', '', 'url' ),
				'kaki_teks' => array( 'Tentang situs (footer)', '', 'textarea' ),
				'hak_cipta' => array( 'Teks hak cipta (kosong = nama situs)', '', 'text' ),
			),
		),
	);

	$contoh = array(
		array( 'Permohonan informasi', 'Ajukan permintaan informasi publik' ),
		array( 'Pengaduan', 'Sampaikan keluhan dan saran' ),
		array( 'Agenda kegiatan', 'Jadwal rapat dan acara' ),
		array( 'Unduh dokumen', 'Peraturan, laporan, dan formulir' ),
	);
	for ( $n = 1; $n <= 8; $n++ ) {
		$c = $contoh[ $n - 1 ] ?? array( '', '' );
		$b['layanan'][1][ "lay_{$n}_judul" ] = array( "Layanan $n: nama (kosongkan untuk sembunyikan)", $c[0], 'text' );
		$b['layanan'][1][ "lay_{$n}_ket" ]   = array( "Layanan $n: keterangan", $c[1], 'text' );
		$b['layanan'][1][ "lay_{$n}_url" ]   = array( "Layanan $n: tautan", '', 'url' );
	}
	for ( $n = 1; $n <= 4; $n++ ) {
		$b['pimpin'][1][ "angka_{$n}" ]     = array( "Angka $n (contoh: 14)", '', 'text' );
		$b['pimpin'][1][ "angka_{$n}_ket" ] = array( "Angka $n: keterangan", '', 'text' );
	}
	return $b;
}

function kht_isian() {
	static $semua = null;
	if ( null === $semua ) {
		$semua = array();
		foreach ( kht_bagian() as $s ) {
			$semua += $s[1];
		}
	}
	return $semua;
}

function kht_opt( $k ) {
	$f = kht_isian();
	return get_theme_mod( $k, $f[ $k ][1] ?? '' );
}

/** Model yang berlaku; halaman bertemplate beranda memakai modelnya sendiri. */
function kht_model() {
	foreach ( array( 'blog', 'berita', 'instansi' ) as $m ) {
		if ( is_page_template( "templates/beranda-$m.php" ) ) {
			return $m;
		}
	}
	return kht_opt( 'model' );
}

function kht_saring( $jenis, $pilihan, $bawaan ) {
	switch ( $jenis ) {
		case 'checkbox':
			return 'rest_sanitize_boolean';
		case 'number':
			return function ( $v ) use ( $pilihan ) {
				return min( $pilihan['max'], max( $pilihan['min'], (int) $v ) );
			};
		case 'kategori':
			return 'absint';
		case 'color':
			return function ( $v ) use ( $bawaan ) {
				$v = sanitize_hex_color( $v );
				if ( $v && 4 === strlen( $v ) ) {
					$v = '#' . $v[1] . $v[1] . $v[2] . $v[2] . $v[3] . $v[3];
				}
				return $v ? $v : $bawaan;
			};
		case 'palet':
			$pilihan = kht_palet() + array( 'kustom' => 1 );
			// Lanjut ke pemeriksaan daftar pilihan.
		case 'model':
		case 'select':
			return function ( $v ) use ( $pilihan, $bawaan ) {
				return isset( $pilihan[ $v ] ) ? $v : $bawaan;
			};
		case 'textarea':
			return 'sanitize_textarea_field';
		case 'email':
			return 'sanitize_email';
		case 'url':
		case 'image':
			return 'esc_url_raw';
	}
	return 'sanitize_text_field';
}

add_action(
	'customize_register',
	function ( $wp ) {
		require_once __DIR__ . '/kontrol.php';
		$wp->add_panel( 'kht', array( 'title' => 'Pengaturan Khatulistiwa', 'priority' => 5, 'description' => 'Mulai dari model dan gaya warna, lalu lengkapi isi beranda.' ) );
		foreach ( kht_bagian() as $id => $s ) {
			$atur = array( 'title' => $s[0], 'panel' => 'kht', 'description' => $s[3] ?? '' );
			if ( ! empty( $s[2] ) ) {
				$model                   = $s[2];
				$atur['active_callback'] = function () use ( $model ) {
					return kht_model() === $model;
				};
			}
			$wp->add_section( "kht_$id", $atur );
			foreach ( $s[1] as $k => $f ) {
				$pil = $f[3] ?? array();
				$wp->add_setting( $k, array( 'default' => $f[1], 'sanitize_callback' => kht_saring( $f[2], $pil, $f[1] ) ) );
				$a = array( 'label' => $f[0], 'section' => "kht_$id" );
				if ( 'warna_utama' === $k || 'warna_aksen' === $k ) {
					$a['active_callback'] = function () {
						return 'kustom' === kht_opt( 'palet' );
					};
				}
				switch ( $f[2] ) {
					case 'image':
						$wp->add_control( new WP_Customize_Image_Control( $wp, $k, $a ) );
						break;
					case 'color':
						$wp->add_control( new WP_Customize_Color_Control( $wp, $k, $a ) );
						break;
					case 'model':
					case 'palet':
						$wp->add_control( new Kht_Kontrol_Gambar( $wp, $k, $a + array( 'jenis' => $f[2], 'choices' => $pil ) ) );
						break;
					case 'kategori':
						$kat = array( 0 => '— Tidak dipilih —' );
						foreach ( get_categories( array( 'hide_empty' => false ) ) as $c ) {
							$kat[ $c->term_id ] = $c->name;
						}
						$wp->add_control( $k, $a + array( 'type' => 'select', 'choices' => $kat ) );
						break;
					case 'number':
						$wp->add_control( $k, $a + array( 'type' => 'number', 'input_attrs' => $pil ) );
						break;
					case 'select':
						$wp->add_control( $k, $a + array( 'type' => 'select', 'choices' => $pil ) );
						break;
					default:
						$wp->add_control( $k, $a + array( 'type' => $f[2] ) );
				}
			}
		}
	}
);
