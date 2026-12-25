<?php
get_header();

$ikon = array(
	'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
	'<rect x="2" y="6" width="14" height="12" rx="2"/><path d="M16 10l6-3v10l-6-3z"/>',
	'<path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"/>',
	'<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>',
	'<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
	'<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6V14M12 17.5v.01"/>',
);
$foto = bkkbn_opt( 'hero_foto' );
?>
<section class="hero<?php echo $foto ? ' ada-foto' : ''; ?>">
	<?php if ( $foto ) : ?><img src="<?php echo esc_url( $foto ); ?>" alt="" fetchpriority="high"><?php endif; ?>
	<div class="wrap"><div class="hero-isi">
		<?php if ( bkkbn_opt( 'hero_badge' ) ) : ?><span class="badge"><?php echo esc_html( bkkbn_opt( 'hero_badge' ) ); ?></span><?php endif; ?>
		<h1><?php echo esc_html( bkkbn_opt( 'hero_judul' ) ); ?></h1>
		<p><?php echo esc_html( bkkbn_opt( 'hero_teks' ) ); ?></p>
		<?php get_search_form(); ?>
	</div></div>
</section>

<nav class="wrap grid grid-cepat" aria-label="Tautan cepat">
	<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
		<?php if ( ! bkkbn_opt( "cepat_{$i}_judul" ) ) { continue; } ?>
		<a class="card" href="<?php echo esc_url( bkkbn_url( "cepat_{$i}_url" ) ); ?>">
			<svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $ikon[ $i - 1 ]; // Markup tetap dari tema. ?></svg>
			<b><?php echo esc_html( bkkbn_opt( "cepat_{$i}_judul" ) ); ?></b>
			<small><?php echo esc_html( bkkbn_opt( "cepat_{$i}_ket" ) ); ?></small>
		</a>
	<?php endfor; ?>
</nav>

<?php get_template_part( 'template-parts/banner' ); ?>

<?php
$pengumuman = get_category_by_slug( bkkbn_opt( 'kat_pengumuman' ) );
$berita     = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'category__not_in'    => $pengumuman ? array( $pengumuman->term_id ) : array(),
	)
);
$halaman_berita = get_option( 'page_for_posts' );
?>
<section class="seksi seksi-putih"><div class="wrap">
	<div class="kepala-seksi">
		<div><span class="label">Kabar terkini</span><h2>Berita &amp; Pengumuman</h2></div>
		<?php if ( $halaman_berita ) : ?><a href="<?php echo esc_url( get_permalink( $halaman_berita ) ); ?>">Semua berita →</a><?php endif; ?>
	</div>
	<div class="berita">
		<?php if ( $berita->have_posts() ) : $berita->the_post(); ?>
			<article class="card berita-utama">
				<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php bkkbn_thumb( 'large' ); ?></a>
				<div class="isi">
					<?php bkkbn_meta(); ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
				</div>
			</article>
		<?php else : ?>
			<p>Belum ada berita.</p>
		<?php endif; ?>
		<div class="berita-samping">
			<?php while ( $berita->have_posts() ) : $berita->the_post(); ?>
				<article class="card berita-kecil">
					<?php bkkbn_thumb( 'medium' ); ?>
					<div><?php bkkbn_meta(); ?><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
			<?php
			$info = $pengumuman ? get_posts( array( 'category' => $pengumuman->term_id, 'numberposts' => 4 ) ) : array();
			if ( $info ) :
				?>
				<div class="pengumuman">
					<b>Pengumuman</b>
					<?php foreach ( $info as $p ) : ?>
						<a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><span><?php echo esc_html( get_the_title( $p ) ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c', $p ) ); ?>"><?php echo esc_html( get_the_date( 'j M', $p ) ); ?></time></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div></section>

<section class="seksi"><div class="wrap">
	<div class="kepala-seksi"><div><span class="label">Program prioritas</span><h2>Program Bangga Kencana</h2></div></div>
	<div class="grid grid-4">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<?php if ( ! bkkbn_opt( "program_{$i}_judul" ) ) { continue; } ?>
			<a class="card" href="<?php echo esc_url( bkkbn_url( "program_{$i}_url" ) ); ?>">
				<span class="nomor" aria-hidden="true">0<?php echo (int) $i; ?></span>
				<b><?php echo esc_html( bkkbn_opt( "program_{$i}_judul" ) ); ?></b>
				<small><?php echo esc_html( bkkbn_opt( "program_{$i}_ket" ) ); ?></small>
			</a>
		<?php endfor; ?>
	</div>
</div></section>

<section class="seksi ppid"><div class="wrap">
	<div class="ppid-intro">
		<span class="label">Keterbukaan informasi publik</span>
		<h2>PPID Perwakilan BKKBN Kalimantan Barat</h2>
		<p>Layanan informasi publik sesuai UU No. 14 Tahun 2008. Ajukan permohonan informasi atau keberatan secara daring.</p>
		<div class="tombol">
			<a class="btn btn-emas" href="<?php echo esc_url( bkkbn_url( 'url_permohonan' ) ); ?>">Ajukan Permohonan</a>
			<a class="btn btn-putih" href="<?php echo esc_url( bkkbn_url( 'url_keberatan' ) ); ?>">Ajukan Keberatan</a>
		</div>
	</div>
	<div class="grid ppid-kotak">
		<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
			<?php if ( ! bkkbn_opt( "ppid_{$i}_judul" ) ) { continue; } ?>
			<a href="<?php echo esc_url( bkkbn_url( "ppid_{$i}_url" ) ); ?>"><b><?php echo esc_html( bkkbn_opt( "ppid_{$i}_judul" ) ); ?></b><small><?php echo esc_html( bkkbn_opt( "ppid_{$i}_ket" ) ); ?></small></a>
		<?php endfor; ?>
	</div>
</div></section>

<section class="seksi"><div class="wrap"><div class="card integritas">
	<div>
		<h2>Zona Integritas menuju WBK/WBBM</h2>
		<span>Komitmen pelayanan bersih dan melayani: maklumat pelayanan, pengendalian gratifikasi, dan kanal pengaduan.</span>
	</div>
	<div class="tombol">
		<a class="btn btn-garis" href="<?php echo esc_url( bkkbn_url( 'url_maklumat' ) ); ?>">Maklumat Pelayanan</a>
		<a class="btn btn-biru" href="<?php echo esc_url( bkkbn_url( 'url_gratifikasi' ) ); ?>">Laporkan Gratifikasi</a>
	</div>
</div></div></section>

<?php
get_footer();
