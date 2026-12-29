<?php
/** Pemilih bergambar untuk model situs dan gaya warna. */
defined( 'ABSPATH' ) || exit;

class Kht_Kontrol_Gambar extends WP_Customize_Control {
	public $type  = 'kht_gambar';
	public $jenis = 'model';

	private function sketsa( $m ) {
		$s = array(
			'blog'     => '<path d="M6 6h34v5H6zM6 18h52v18H6zM6 41h40v3H6zM6 49h40v3H6zM66 18h28v3H66zM66 25h28v3H66z"/>',
			'berita'   => '<path d="M6 4h30v5H6z"/><path d="M0 13h100v6H0z"/><path d="M6 24h42v20H6zM52 24h20v9H52zM52 36h20v8H52zM76 24h18v2H76zM76 30h18v2H76zM76 36h18v2H76zM6 49h42v3H6z"/>',
			'instansi' => '<path d="M6 4h26v5H6z"/><path d="M0 13h56v24H0z"/><path opacity=".45" d="M56 13h44v24H56z"/><path d="M6 43h40v2H6zM54 43h40v2H54zM6 50h40v2H6zM54 50h40v2H54z"/>',
		);
		return '<svg viewBox="0 0 100 56" aria-hidden="true" fill="currentColor">' . $s[ $m ] . '</svg>';
	}

	public function enqueue() {
		wp_register_style( 'kht-kontrol', false, array(), '1' );
		wp_enqueue_style( 'kht-kontrol' );
		wp_add_inline_style(
			'kht-kontrol',
			'.kht-pil{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:6px}.kht-pil.palet{grid-template-columns:repeat(2,1fr)}
			.kht-pil label{position:relative;display:block;background:#fff;border:1px solid #c3c4c7;border-radius:4px;padding:8px;cursor:pointer;font-size:12px;line-height:1.3}
			.kht-pil input{position:absolute;opacity:0}.kht-pil label:has(:checked){border-color:#2271b1;box-shadow:0 0 0 1px #2271b1}
			.kht-pil label:has(:focus-visible){outline:2px solid #2271b1;outline-offset:2px}
			.kht-pil svg{display:block;width:100%;color:#50575e;margin-bottom:6px}.kht-pil i{display:flex;height:26px;margin-bottom:6px;border-radius:2px;overflow:hidden}.kht-pil b{flex:1}.kht-pil b:first-child{flex:2.4}'
		);
	}

	public function render_content() {
		$nama = '_customize-radio-' . $this->id;
		echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
		echo '<div class="kht-pil ' . esc_attr( $this->jenis ) . '" role="radiogroup" aria-label="' . esc_attr( $this->label ) . '">';
		$pil = $this->choices;
		if ( 'palet' === $this->jenis ) {
			$pil = kht_palet() + array( 'kustom' => array( 'Warna sendiri', kht_opt( 'warna_utama' ), kht_opt( 'warna_aksen' ) ) );
		}
		foreach ( $pil as $v => $p ) {
			echo '<label><input type="radio" name="' . esc_attr( $nama ) . '" value="' . esc_attr( $v ) . '" ';
			$this->link();
			checked( $this->value(), $v );
			echo '>';
			if ( 'palet' === $this->jenis ) {
				echo '<i><b style="background:' . esc_attr( $p[1] ) . '"></b><b style="background:' . esc_attr( $p[2] ) . '"></b></i>' . esc_html( $p[0] );
			} else {
				echo $this->sketsa( $v ) . esc_html( $p ); // Sketsa SVG tetap dari tema.
			}
			echo '</label>';
		}
		echo '</div>';
	}
}
