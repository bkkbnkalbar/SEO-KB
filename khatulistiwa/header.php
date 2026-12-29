<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
$susunan = kht_susunan_kepala();
$menu    = function () {
	echo '<nav id="menu" class="navutama" aria-label="Menu utama"><div class="menu-dalam">';
	if ( has_nav_menu( 'utama' ) ) {
		wp_nav_menu( array( 'theme_location' => 'utama', 'container' => false, 'depth' => 3 ) );
	} else {
		echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>';
		wp_list_categories( array( 'title_li' => '', 'number' => 6, 'orderby' => 'count', 'order' => 'DESC', 'depth' => 1, 'show_option_none' => '' ) );
		echo '</ul>';
	}
	echo '</div></nav>';
};
?>
<a class="sr lompat" href="#konten">Langsung ke konten</a>
<?php if ( kht_opt( 'pita' ) || kht_opt( 'pita_tgl' ) ) : ?>
<div class="pita"><div class="wrap">
	<?php if ( kht_opt( 'pita_tgl' ) ) : ?><span><?php echo esc_html( kht_hari_ini() ); ?></span><?php endif; ?>
	<span><?php echo esc_html( kht_opt( 'pita' ) ); ?></span>
</div></div>
<?php endif; ?>
<header class="kepala"><div class="wrap kepala-baris">
	<div class="merek">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="merek-bawaan" tabindex="-1" aria-hidden="true"><svg viewBox="0 0 44 44"><path fill="var(--aksen)" d="M8 26a14 14 0 0 1 28 0z"/><path fill="currentColor" d="M0 26h44v3H0zM8 33h28v3H8zM15 40h14v3H15z"/></svg></a>
		<?php endif; ?>
		<?php if ( kht_opt( 'nama_situs' ) || ! has_custom_logo() ) : ?>
			<a class="merek-nama" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( 'sebaris' === $susunan ) { $menu(); } ?>
	<div class="alat">
		<?php if ( kht_opt( 'cari' ) ) : ?><button type="button" class="tombol-ikon" data-buka="cari" aria-label="Cari"><?php echo kht_ikon( 'cari' ); ?></button><?php endif; ?>
		<?php if ( kht_opt( 'tombol_mode' ) ) : ?><button type="button" class="tombol-ikon" data-mode-ganti aria-label="Ganti mode terang atau gelap"><?php echo kht_ikon( 'mode' ); ?></button><?php endif; ?>
		<?php if ( kht_opt( 'ajak_teks' ) && kht_opt( 'ajak_url' ) ) : ?><a class="tombol ajakan" href="<?php echo esc_url( kht_opt( 'ajak_url' ) ); ?>"><?php echo esc_html( kht_opt( 'ajak_teks' ) ); ?></a><?php endif; ?>
		<button type="button" class="tombol-ikon tombol-menu" aria-controls="menu" aria-expanded="false" aria-label="Menu"><?php echo kht_ikon( 'menu' ); ?></button>
	</div>
</div></header>
<?php if ( 'sebaris' !== $susunan ) { $menu(); } ?>
<?php if ( kht_opt( 'cari' ) ) : ?>
<dialog id="cari" class="dialog-cari" aria-label="Pencarian">
	<?php get_search_form(); ?>
	<form method="dialog"><button class="tombol-ikon" aria-label="Tutup pencarian"><?php echo kht_ikon( 'tutup' ); ?></button></form>
</dialog>
<?php endif; ?>
<main id="konten">
