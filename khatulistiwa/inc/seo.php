<?php
/**
 * SEO dasar: deskripsi, canonical, Open Graph, dan data terstruktur.
 * Tidak mengeluarkan apa pun bila plugin SEO aktif, agar tag tidak ganda.
 */
defined( 'ABSPATH' ) || exit;

function kht_seo_aktif() {
	$plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' ) || defined( 'SLIM_SEO_VER' ) || defined( 'SQ_VERSION' );
	return apply_filters( 'kht_seo_aktif', kht_opt( 'seo' ) && ! $plugin );
}

function kht_seo_deskripsi() {
	$t = '';
	if ( is_front_page() ) {
		$m = kht_model();
		$t = 'instansi' === $m ? kht_opt( 'inst_teks' ) : ( 'blog' === $m ? kht_opt( 'blog_teks' ) : '' );
		$t = $t ? $t : get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$p = get_queried_object();
		// Isi artikel berkata sandi tidak boleh bocor lewat deskripsi.
		if ( $p && ! post_password_required( $p ) ) {
			$t = $p->post_excerpt ? $p->post_excerpt : excerpt_remove_blocks( strip_shortcodes( $p->post_content ) );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$t = term_description();
	} elseif ( is_author() ) {
		$t = get_the_author_meta( 'description', get_queried_object_id() );
	}
	$t = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' ) ) );
	if ( mb_strlen( $t ) > 160 ) {
		$t = preg_replace( '/\s+\S*$/u', '', mb_substr( $t, 0, 158 ) ) . '…';
	}
	return $t;
}

function kht_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink( get_queried_object_id() );
	}
	if ( is_home() ) {
		return kht_url_berita();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$u = get_term_link( get_queried_object() );
		return is_wp_error( $u ) ? '' : $u;
	}
	return is_author() ? get_author_posts_url( get_queried_object_id() ) : '';
}

/** Gambar berbagi: gambar unggulan, foto utama instansi, lalu logo. */
function kht_seo_gambar() {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$g = wp_get_attachment_image_src( get_post_thumbnail_id( get_queried_object_id() ), 'kht-lebar' );
		if ( $g ) {
			return array( $g[0], $g[1], $g[2] );
		}
	}
	if ( is_front_page() && 'instansi' === kht_model() && kht_opt( 'inst_foto' ) ) {
		return array( kht_opt( 'inst_foto' ), 0, 0 );
	}
	$g = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
	return $g ? array( $g[0], $g[1], $g[2] ) : array();
}

function kht_seo_data( $url, $des, $gambar ) {
	$beranda = home_url( '/' );
	$org     = array( '@type' => 'Organization', '@id' => $beranda . '#organisasi', 'name' => get_bloginfo( 'name' ), 'url' => $beranda );
	$logo    = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	if ( $logo ) {
		$org['logo'] = $logo;
	}
	foreach ( array( 'telepon' => 'telephone', 'surel' => 'email', 'alamat' => 'address' ) as $k => $s ) {
		if ( kht_opt( $k ) ) {
			$org[ $s ] = kht_opt( $k );
		}
	}
	$sosial = array_values( array_filter( array_map( 'kht_opt', array( 'instagram', 'youtube', 'facebook', 'tiktok', 'x' ) ) ) );
	if ( $sosial ) {
		$org['sameAs'] = $sosial;
	}
	$g = array(
		$org,
		array( '@type' => 'WebSite', '@id' => $beranda . '#situs', 'url' => $beranda, 'name' => get_bloginfo( 'name' ), 'inLanguage' => get_bloginfo( 'language' ), 'publisher' => array( '@id' => $org['@id'] ) ),
	);
	if ( is_singular( 'post' ) ) {
		$p = get_queried_object();
		$a = array(
			'@type'            => 'berita' === kht_opt( 'model' ) ? 'NewsArticle' : 'BlogPosting',
			'headline'         => html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES, 'UTF-8' ),
			'mainEntityOfPage' => $url,
			'datePublished'    => get_the_date( 'c', $p ),
			'dateModified'     => get_the_modified_date( 'c', $p ),
			'author'           => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $p->post_author ), 'url' => get_author_posts_url( $p->post_author ) ),
			'publisher'        => array( '@id' => $org['@id'] ),
		);
		if ( $des ) {
			$a['description'] = $des;
		}
		if ( $gambar && has_post_thumbnail( $p ) ) {
			$a['image'] = $gambar[0];
		}
		$g[] = $a;
	}
	if ( is_singular() && ! is_front_page() ) {
		$r = kht_remah_data();
		$l = array();
		foreach ( $r as $i => $x ) {
			$l[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $x[0], 'item' => $x[1] );
		}
		$l[] = array( '@type' => 'ListItem', 'position' => count( $l ) + 1, 'name' => html_entity_decode( wp_strip_all_tags( get_the_title( get_queried_object_id() ) ), ENT_QUOTES, 'UTF-8' ) );
		$g[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $l );
	}
	return array( '@context' => 'https://schema.org', '@graph' => $g );
}

add_action(
	'wp_head',
	function () {
		if ( ! kht_seo_aktif() || is_404() || is_search() ) {
			return;
		}
		$des    = is_paged() ? '' : kht_seo_deskripsi();
		$url    = is_paged() ? '' : kht_seo_url();
		$gambar = kht_seo_gambar();
		if ( $des ) {
			echo '<meta name="description" content="' . esc_attr( $des ) . '">' . "\n";
		}
		// Untuk artikel dan halaman, canonical sudah ditulis oleh WordPress.
		if ( $url && ! is_singular() ) {
			echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
		}
		$og = array(
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:locale'      => get_locale(),
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'       => is_singular() && ! is_front_page() ? single_post_title( '', false ) : wp_get_document_title(),
			'og:description' => $des,
			'og:url'         => $url,
		);
		if ( $gambar ) {
			$og['og:image'] = $gambar[0];
			if ( $gambar[1] ) {
				$og['og:image:width']  = $gambar[1];
				$og['og:image:height'] = $gambar[2];
			}
		}
		if ( is_singular( 'post' ) ) {
			$og['article:published_time'] = get_the_date( 'c', get_queried_object_id() );
			$og['article:modified_time']  = get_the_modified_date( 'c', get_queried_object_id() );
		}
		foreach ( array_filter( $og ) as $k => $v ) {
			echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
		}
		$besar = is_singular() && has_post_thumbnail( get_queried_object_id() );
		echo '<meta name="twitter:card" content="' . ( $besar ? 'summary_large_image' : 'summary' ) . '">' . "\n";
		// JSON_HEX_TAG mencegah judul artikel menutup tag script.
		echo '<script type="application/ld+json">' . wp_json_encode( kht_seo_data( $url, $des, $gambar ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);
