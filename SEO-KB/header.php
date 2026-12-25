<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#konten">Langsung ke konten</a>

<div class="topbar">
	<div class="wrap">
		<div>
			<?php if ( bkkbn_opt( 'telepon' ) ) : ?><span><?php echo esc_html( bkkbn_opt( 'telepon' ) ); ?></span><?php endif; ?>
			<?php if ( bkkbn_opt( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( antispambot( bkkbn_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( bkkbn_opt( 'email' ) ) ); ?></a><?php endif; ?>
			<span class="jam"><?php echo esc_html( bkkbn_opt( 'jam' ) ); ?></span>
		</div>
		<div>
			<?php if ( bkkbn_opt( 'url_lapor' ) ) : ?><a href="<?php echo esc_url( bkkbn_opt( 'url_lapor' ) ); ?>"><b>SP4N-LAPOR!</b></a><?php endif; ?>
			<?php if ( bkkbn_opt( 'url_pusat' ) ) : ?><a href="<?php echo esc_url( bkkbn_opt( 'url_pusat' ) ); ?>">Kemendukbangga Pusat</a><?php endif; ?>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( bkkbn_logo_lengkap() ) : ?>
			<img class="logo-lengkap" src="<?php echo esc_url( bkkbn_logo_lengkap() ); ?>" alt="Kementerian Kependudukan dan Pembangunan Keluarga/BKKBN Perwakilan BKKBN Provinsi Kalimantan Barat">
			<?php else : ?>
			<img src="<?php echo esc_url( bkkbn_logo_url() ); ?>" alt="Logo" width="52" height="52">
			<span><small>KEMENDUKBANGGA / BKKBN</small><strong>Provinsi Kalimantan Barat</strong></span>
			<?php endif; ?>
		</a>
		<button type="button" class="menu-toggle" aria-controls="menu-utama" aria-expanded="false">☰ Menu</button>
		<nav id="menu-utama" class="main-nav" aria-label="Menu utama">
			<?php
			if ( has_nav_menu( 'utama' ) ) {
				wp_nav_menu( array( 'theme_location' => 'utama', 'container' => false, 'depth' => 3 ) );
			} else {
				echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li></ul>';
			}
			?>
		</nav>
	</div>
</header>
<main id="konten">
