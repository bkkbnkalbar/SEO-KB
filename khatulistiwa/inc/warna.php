<?php
/** Gaya warna. Semua turunan dihitung agar teks tetap terbaca (kontras minimal 4,5:1). */
defined( 'ABSPATH' ) || exit;

function kht_palet() {
	return array(
		'khatulistiwa' => array( 'Khatulistiwa', '#1d71b8', '#e0aa2f' ),
		'kapuas'       => array( 'Kapuas', '#0b5c7a', '#f0a63a' ),
		'rimba'        => array( 'Rimba', '#1f6b45', '#e3a11b' ),
		'enggang'      => array( 'Enggang', '#b3361e', '#f2b035' ),
		'songket'      => array( 'Songket', '#7d1d3f', '#d3a23a' ),
		'telaga'       => array( 'Telaga', '#0f766e', '#f0745a' ),
		'senja'        => array( 'Senja', '#5b3a8c', '#f4936a' ),
		'arang'        => array( 'Arang', '#2b3440', '#dd5a4b' ),
	);
}

function kht_rgb( $hex ) {
	return array_map( 'hexdec', str_split( ltrim( $hex, '#' ), 2 ) );
}

/** Campur warna $a dengan $b sebanyak $t (0..1). */
function kht_campur( $a, $b, $t ) {
	$a = kht_rgb( $a );
	$b = kht_rgb( $b );
	$h = '#';
	foreach ( $a as $i => $v ) {
		$h .= sprintf( '%02x', (int) round( $v + ( $b[ $i ] - $v ) * $t ) );
	}
	return $h;
}

function kht_terang( $hex ) {
	$l = array_map(
		function ( $v ) {
			$v /= 255;
			return $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		},
		kht_rgb( $hex )
	);
	return 0.2126 * $l[0] + 0.7152 * $l[1] + 0.0722 * $l[2];
}

function kht_kontras( $a, $b ) {
	$x = kht_terang( $a );
	$y = kht_terang( $b );
	return ( max( $x, $y ) + 0.05 ) / ( min( $x, $y ) + 0.05 );
}

/** Geser warna ke arah hitam/putih sampai cukup kontras terhadap latar. */
function kht_terbaca( $warna, $latar, $arah, $min = 4.6 ) {
	for ( $t = 0; $t <= 1; $t += 0.04 ) {
		$c = kht_campur( $warna, $arah, $t );
		if ( kht_kontras( $c, $latar ) >= $min ) {
			return $c;
		}
	}
	return $arah;
}

function kht_di_atas( $latar ) {
	return kht_kontras( '#ffffff', $latar ) >= 4.5 ? '#ffffff' : '#10151b';
}

function kht_warna_pilihan() {
	$p = kht_palet();
	$k = kht_opt( 'palet' );
	if ( 'kustom' === $k ) {
		return array( kht_opt( 'warna_utama' ), kht_opt( 'warna_aksen' ) );
	}
	$k = isset( $p[ $k ] ) ? $k : 'khatulistiwa';
	return array( $p[ $k ][1], $p[ $k ][2] );
}

function kht_token( $utama, $aksen, $gelap ) {
	if ( $gelap ) {
		$latar  = kht_campur( '#0f1318', $utama, .10 );
		$latar2 = kht_campur( '#151a21', $utama, .20 );
		$tinta  = '#eff2f5';
		$arah   = '#ffffff';
	} else {
		$latar  = '#ffffff';
		$latar2 = kht_campur( '#ffffff', $utama, .06 );
		$tinta  = kht_campur( '#0d1217', $utama, .16 );
		$arah   = '#000000';
	}
	$pekat = kht_campur( $utama, '#070b10', .68 );
	return array(
		'alas-logo'   => $gelap ? '#ffffff' : 'transparent',
		'jarak-logo'  => $gelap ? '4px 8px' : '0',
		'latar'       => $latar,
		'latar-2'     => $latar2,
		'tinta'       => $tinta,
		'redup'       => kht_terbaca( kht_campur( $latar, $tinta, .62 ), $latar2, $arah ),
		'garis'       => kht_campur( $latar, $tinta, .16 ),
		'garis-tegas' => kht_campur( $latar, $tinta, .55 ),
		'utama'       => $utama,
		'di-utama'    => kht_di_atas( $utama ),
		'tautan'      => kht_terbaca( $utama, $latar2, $arah ),
		'aksen'       => $aksen,
		'di-aksen'    => kht_di_atas( $aksen ),
		'pekat'       => $pekat,
		'di-pekat'    => '#ffffff',
		'pekat-redup' => kht_terbaca( kht_campur( $pekat, '#ffffff', .62 ), $pekat, '#ffffff' ),
		'pekat-garis' => kht_campur( $pekat, '#ffffff', .2 ),
	);
}

function kht_css_warna() {
	list( $u, $a ) = kht_warna_pilihan();
	$tulis = function ( $t ) {
		$s = '';
		foreach ( $t as $k => $v ) {
			$s .= "--$k:$v;";
		}
		return $s;
	};
	$gelap = $tulis( kht_token( $u, $a, true ) ) . 'color-scheme:dark;';
	$css   = ':root{' . $tulis( kht_token( $u, $a, false ) ) . 'color-scheme:light;}';
	$css  .= ':root[data-mode=gelap]{' . $gelap . '}';
	if ( 'otomatis' === kht_opt( 'mode' ) ) {
		$css .= '@media (prefers-color-scheme:dark){:root:not([data-mode=terang]){' . $gelap . '}}';
	}
	return $css;
}
