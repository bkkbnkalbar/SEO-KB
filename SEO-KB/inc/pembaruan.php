<?php
/**
 * Pembaruan tema dari GitHub Releases.
 * Rilis yang dipakai: tag "vX.Y.Z" dengan lampiran "SEO-KB.zip".
 */
defined( 'ABSPATH' ) || exit;

const BKKBN_REPO = 'bkkbnkalbar/SEO-KB';
const BKKBN_ZIP  = 'SEO-KB.zip';

function bkkbn_rilis_terbaru() {
	$simpan = get_site_transient( 'bkkbn_rilis' );
	if ( false !== $simpan ) {
		return $simpan;
	}
	$hasil = array();
	$res   = wp_remote_get(
		'https://api.github.com/repos/' . BKKBN_REPO . '/releases?per_page=10',
		array( 'timeout' => 10, 'headers' => array( 'Accept' => 'application/vnd.github+json' ) )
	);
	if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
		$awalan = 'https://github.com/' . BKKBN_REPO . '/releases/download/';
		foreach ( (array) json_decode( wp_remote_retrieve_body( $res ), true ) as $r ) {
			if ( ! empty( $r['draft'] ) || ! empty( $r['prerelease'] ) || ! preg_match( '/^v(\d+\.\d+\.\d+)$/', $r['tag_name'] ?? '', $m ) ) {
				continue;
			}
			if ( $hasil && ! version_compare( $m[1], $hasil['version'], '>' ) ) {
				continue;
			}
			foreach ( $r['assets'] ?? array() as $a ) {
				if ( BKKBN_ZIP === $a['name'] && 0 === stripos( $a['browser_download_url'], $awalan ) ) {
					$hasil = array( 'version' => $m[1], 'url' => $r['html_url'], 'package' => $a['browser_download_url'] );
				}
			}
		}
	}
	// Kegagalan juga disimpan sebentar agar batas permintaan GitHub tidak habis.
	set_site_transient( 'bkkbn_rilis', $hasil, $hasil ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $hasil;
}

add_filter(
	'update_themes_github.com',
	function ( $update, $data, $tema ) {
		if ( get_template() !== $tema && 'SEO-KB' !== $tema ) {
			return $update;
		}
		$rilis = bkkbn_rilis_terbaru();
		return $rilis ? $rilis + array( 'theme' => $tema, 'requires_php' => '7.4' ) : $update;
	},
	10,
	3
);

// Tombol "Periksa lagi" di Dasbor > Pembaruan mengabaikan simpanan sementara.
add_action(
	'load-update-core.php',
	function () {
		if ( isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ) ) {
			delete_site_transient( 'bkkbn_rilis' );
		}
	},
	1
);
