<?php
defined( 'ABSPATH' ) || exit;

foreach ( array( 'pengaturan', 'warna', 'widget', 'tampilan', 'seo', 'pembaruan' ) as $f ) {
	require get_template_directory() . "/inc/$f.php";
}

add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 820;
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'custom-logo', array( 'width' => 400, 'height' => 120, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_image_size( 'kht-lebar', 1280, 720, true );
		add_image_size( 'kht-sedang', 720, 480, true );
		list( $u, $a ) = kht_warna_pilihan();
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => 'Utama', 'slug' => 'utama', 'color' => $u ),
				array( 'name' => 'Aksen', 'slug' => 'aksen', 'color' => $a ),
			)
		);
		register_nav_menus( array( 'utama' => 'Menu utama', 'kaki' => 'Menu footer' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = wp_get_theme( get_template() )->get( 'Version' );
		wp_enqueue_style( 'khatulistiwa', get_template_directory_uri() . '/style.css', array(), $v );
		wp_add_inline_style( 'khatulistiwa', kht_css_warna() . kht_css_bentuk() );
		wp_enqueue_script( 'khatulistiwa', get_template_directory_uri() . '/assets/tema.js', array(), $v, true );
		if ( is_single() && kht_opt( 'hitung' ) && ! is_user_logged_in() && ! is_preview() ) {
			wp_add_inline_script( 'khatulistiwa', 'window.khtBaca=' . wp_json_encode( rest_url( 'khatulistiwa/v1/baca/' . get_the_ID() ) ) . ';', 'before' );
		}
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/** Ukuran, lebar, sudut, dan huruf sesuai pengaturan. */
function kht_css_bentuk() {
	$huruf = array(
		'blog'     => array( "'Bricolage Grotesque',system-ui,sans-serif", "'Bricolage Grotesque',system-ui,sans-serif", "'Source Serif 4',Georgia,serif" ),
		'berita'   => array( "'Libre Franklin',system-ui,sans-serif", "'Libre Franklin',system-ui,sans-serif", "'Source Serif 4',Georgia,serif" ),
		'instansi' => array( "'Red Hat Display',system-ui,sans-serif", "'Red Hat Text',system-ui,sans-serif", "'Red Hat Text',system-ui,sans-serif" ),
		'sistem'   => array( 'system-ui,sans-serif', 'system-ui,sans-serif', 'system-ui,sans-serif' ),
	);
	$h     = 'otomatis' === kht_opt( 'huruf' ) ? kht_model() : kht_opt( 'huruf' );
	$sudut = array( 'siku' => '0px', 'halus' => '6px', 'bulat' => '18px' );
	return sprintf(
		':root{--h-judul:%s;--h-ui:%s;--h-baca:%s;--baca:%dpx;--lebar:%dpx;--sudut:%s;--sb:%dpx;--logo:%dpx}',
		$huruf[ $h ][0],
		$huruf[ $h ][1],
		$huruf[ $h ][2],
		kht_opt( 'ukuran' ),
		kht_opt( 'lebar' ),
		$sudut[ kht_opt( 'sudut' ) ],
		kht_opt( 'sb_lebar' ),
		kht_opt( 'tinggi_logo' )
	);
}

add_filter(
	'language_attributes',
	function ( $a ) {
		return is_admin() || 'otomatis' === kht_opt( 'mode' ) ? $a : $a . ' data-mode="' . esc_attr( kht_opt( 'mode' ) ) . '"';
	}
);

add_action(
	'wp_head',
	function () {
		// Dijalankan sebelum tampilan digambar agar halaman tidak berkedip.
		$s = "var d=document.documentElement;d.classList.add('js');";
		if ( kht_opt( 'tombol_mode' ) ) {
			$s .= "try{var m=localStorage.getItem('kht-mode');if(m==='gelap'||m==='terang')d.dataset.mode=m}catch(e){}";
		}
		echo '<script>' . $s . "</script>\n";
		echo '<meta name="theme-color" content="' . esc_attr( kht_warna_pilihan()[0] ) . '">' . "\n";
	},
	1
);

add_filter(
	'body_class',
	function ( $c ) {
		$c[] = 'model-' . kht_model();
		$c[] = 'kepala-' . kht_susunan_kepala();
		if ( kht_opt( 'lengket' ) ) {
			$c[] = 'kepala-lengket';
		}
		return $c;
	}
);

add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/** Penghitung pembaca: satu tambahan per kunjungan, tanpa menyimpan data pengunjung. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'khatulistiwa/v1',
			'/baca/(?P<id>\d+)',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => function ( $r ) {
					$id = (int) $r['id'];
					if ( ! kht_opt( 'hitung' ) || 'post' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
						return new WP_Error( 'kht_tidak_ada', 'Artikel tidak ditemukan.', array( 'status' => 404 ) );
					}
					update_post_meta( $id, '_kht_baca', (int) get_post_meta( $id, '_kht_baca', true ) + 1 );
					return array( 'ok' => true );
				},
			)
		);
	}
);
