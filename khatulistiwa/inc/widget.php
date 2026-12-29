<?php
defined( 'ABSPATH' ) || exit;

/** Artikel terbaru, terpopuler, atau dari satu kategori. */
class Kht_Widget_Artikel extends WP_Widget {
	public function __construct() {
		parent::__construct( 'kht_artikel', 'Khatulistiwa: Daftar Artikel', array( 'description' => 'Artikel terbaru, terpopuler, atau satu kategori.' ) );
	}

	private function lengkap( $i ) {
		return wp_parse_args( $i, array( 'title' => 'Terbaru', 'urut' => 'terbaru', 'kategori' => 0, 'jumlah' => 5, 'gambar' => true ) );
	}

	public function widget( $args, $i ) {
		$i = $this->lengkap( $i );
		$q = array( 'posts_per_page' => (int) $i['jumlah'], 'ignore_sticky_posts' => true, 'no_found_rows' => true );
		if ( $i['kategori'] ) {
			$q['cat'] = (int) $i['kategori'];
		}
		$populer = 'populer' === $i['urut'];
		$artikel = new WP_Query( $populer ? $q + array( 'meta_key' => '_kht_baca', 'orderby' => 'meta_value_num' ) : $q );
		if ( $populer && $artikel->post_count < 3 ) {
			// Belum cukup data pembaca: tampilkan yang terbaru tanpa mengaku populer.
			$artikel    = new WP_Query( $q );
			$populer    = false;
			$i['title'] = 'Terbaru';
		}
		if ( ! $artikel->have_posts() ) {
			return;
		}
		echo $args['before_widget'];
		if ( $i['title'] ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $i['title'], $i, $this->id_base ) ) . $args['after_title'];
		}
		echo $populer ? '<ol class="w-artikel peringkat">' : '<ul class="w-artikel">';
		while ( $artikel->have_posts() ) {
			$artikel->the_post();
			echo '<li>';
			if ( ! $populer && $i['gambar'] ) {
				kht_gambar( 'thumbnail', 'w-gambar' );
			}
			echo '<div><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a><span class="meta">' . esc_html( kht_tanggal() ) . '</span></div></li>';
		}
		echo $populer ? '</ol>' : '</ul>';
		echo $args['after_widget'];
		wp_reset_postdata();
	}

	public function form( $i ) {
		$i = $this->lengkap( $i );
		$f = function ( $k ) {
			return 'id="' . esc_attr( $this->get_field_id( $k ) ) . '" name="' . esc_attr( $this->get_field_name( $k ) ) . '"';
		};
		$l = function ( $k, $t ) {
			return '<label for="' . esc_attr( $this->get_field_id( $k ) ) . '">' . esc_html( $t ) . '</label> ';
		};
		echo '<p>' . $l( 'title', 'Judul' ) . '<input class="widefat" ' . $f( 'title' ) . ' value="' . esc_attr( $i['title'] ) . '"></p>';
		echo '<p>' . $l( 'urut', 'Urutkan' ) . '<select ' . $f( 'urut' ) . '><option value="terbaru">Terbaru</option><option value="populer"' . selected( $i['urut'], 'populer', false ) . '>Terpopuler</option></select></p><p>' . $l( 'kategori', 'Kategori' );
		wp_dropdown_categories( array( 'show_option_all' => 'Semua', 'hide_empty' => 0, 'selected' => $i['kategori'], 'name' => $this->get_field_name( 'kategori' ), 'id' => $this->get_field_id( 'kategori' ) ) );
		echo '</p><p>' . $l( 'jumlah', 'Jumlah' ) . '<input type="number" min="1" max="12" ' . $f( 'jumlah' ) . ' value="' . esc_attr( $i['jumlah'] ) . '"></p>';
		echo '<p><input type="checkbox" value="1" ' . $f( 'gambar' ) . checked( $i['gambar'], true, false ) . '> ' . $l( 'gambar', 'Tampilkan gambar' ) . '</p>';
	}

	public function update( $b, $l ) {
		return array(
			'title'    => sanitize_text_field( $b['title'] ?? '' ),
			'urut'     => 'populer' === ( $b['urut'] ?? '' ) ? 'populer' : 'terbaru',
			'kategori' => absint( $b['kategori'] ?? 0 ),
			'jumlah'   => min( 12, max( 1, (int) ( $b['jumlah'] ?? 5 ) ) ),
			'gambar'   => ! empty( $b['gambar'] ),
		);
	}
}

/** Profil singkat penulis atau instansi, dengan tautan media sosial. */
class Kht_Widget_Profil extends WP_Widget {
	public function __construct() {
		parent::__construct( 'kht_profil', 'Khatulistiwa: Profil', array( 'description' => 'Foto, nama, keterangan, dan media sosial.' ) );
	}

	public function widget( $args, $i ) {
		$i = wp_parse_args( $i, array( 'foto' => '', 'nama' => '', 'teks' => '' ) );
		echo $args['before_widget'] . '<div class="w-profil">';
		if ( $i['foto'] ) {
			echo '<img src="' . esc_url( $i['foto'] ) . '" alt="" width="88" height="88" loading="lazy">';
		}
		if ( $i['nama'] ) {
			echo '<h2 class="w-nama">' . esc_html( $i['nama'] ) . '</h2>';
		}
		echo wpautop( esc_html( $i['teks'] ) );
		kht_sosial();
		echo '</div>' . $args['after_widget'];
	}

	public function form( $i ) {
		foreach ( array( 'foto' => 'Alamat gambar (URL dari Media)', 'nama' => 'Nama', 'teks' => 'Keterangan' ) as $k => $t ) {
			$id = esc_attr( $this->get_field_id( $k ) );
			$n  = esc_attr( $this->get_field_name( $k ) );
			$v  = $i[ $k ] ?? '';
			echo "<p><label for='$id'>" . esc_html( $t ) . '</label>';
			echo 'teks' === $k ? "<textarea class='widefat' rows='4' id='$id' name='$n'>" . esc_textarea( $v ) . '</textarea></p>' : "<input class='widefat' id='$id' name='$n' value='" . esc_attr( $v ) . "'></p>";
		}
	}

	public function update( $b, $l ) {
		return array(
			'foto' => esc_url_raw( $b['foto'] ?? '' ),
			'nama' => sanitize_text_field( $b['nama'] ?? '' ),
			'teks' => sanitize_textarea_field( $b['teks'] ?? '' ),
		);
	}
}

add_action(
	'widgets_init',
	function () {
		register_widget( 'Kht_Widget_Artikel' );
		register_widget( 'Kht_Widget_Profil' );
		$w = array(
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="w-judul">',
			'after_title'   => '</h2>',
		);
		register_sidebar( $w + array( 'id' => 'utama', 'name' => 'Sidebar utama', 'description' => 'Tampil di beranda, arsip, dan halaman.' ) );
		register_sidebar( $w + array( 'id' => 'artikel', 'name' => 'Sidebar artikel', 'description' => 'Tampil di artikel. Bila kosong, Sidebar utama dipakai.' ) );
		for ( $n = 1; $n <= 3; $n++ ) {
			register_sidebar( $w + array( 'id' => "kaki-$n", 'name' => "Footer kolom $n" ) );
		}
	}
);
