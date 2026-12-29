<?php
defined( 'ABSPATH' ) || exit;
$foto = kht_opt( 'inst_foto' );
$teks = kht_opt( 'inst_teks' ) ? kht_opt( 'inst_teks' ) : get_bloginfo( 'description' );
?>
<section class="panggung">
	<div class="panggung-teks">
		<h1><?php echo esc_html( kht_opt( 'inst_judul' ) ? kht_opt( 'inst_judul' ) : get_bloginfo( 'name' ) ); ?></h1>
		<?php if ( $teks ) : ?><p><?php echo esc_html( $teks ); ?></p><?php endif; ?>
		<div class="tombol-baris">
			<?php foreach ( array( 1, 2 ) as $n ) : ?>
				<?php if ( kht_opt( "inst_t$n" ) && kht_opt( "inst_u$n" ) ) : ?>
				<a class="tombol <?php echo 1 === $n ? 'tombol-aksen' : 'tombol-garis'; ?>" href="<?php echo esc_url( kht_opt( "inst_u$n" ) ); ?>"><?php echo esc_html( kht_opt( "inst_t$n" ) ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="panggung-gambar">
		<?php if ( $foto ) : ?><img src="<?php echo esc_url( $foto ); ?>" alt="" fetchpriority="high"><?php else : ?><?php echo kht_cakrawala( 5 ); ?><?php endif; ?>
	</div>
</section>

<?php
$angka = array();
for ( $n = 1; $n <= 4; $n++ ) {
	if ( '' !== kht_opt( "angka_$n" ) ) {
		$angka[] = array( kht_opt( "angka_$n" ), kht_opt( "angka_{$n}_ket" ) );
	}
}
$umum = kht_opt( 'inst_umum' ) ? get_posts( array( 'category' => kht_opt( 'inst_umum' ), 'numberposts' => 5 ) ) : array();
?>
<section class="wrap seksi" id="layanan">
	<?php kht_judul_garis( 'Layanan' ); ?>
	<ul class="layanan">
		<?php for ( $n = 1; $n <= 8; $n++ ) : ?>
			<?php
			if ( ! kht_opt( "lay_{$n}_judul" ) ) {
				continue;
			}
			$isi = '<b>' . esc_html( kht_opt( "lay_{$n}_judul" ) ) . '</b><span>' . esc_html( kht_opt( "lay_{$n}_ket" ) ) . '</span>';
			$url = kht_opt( "lay_{$n}_url" );
			echo '<li>' . ( $url ? '<a href="' . esc_url( $url ) . '">' . $isi . kht_ikon( 'maju' ) . '</a>' : '<div>' . $isi . '</div>' ) . '</li>';
			?>
		<?php endfor; ?>
	</ul>
	<?php
	if ( ! kht_opt( 'lay_1_url' ) ) {
		kht_petunjuk( 'Nama layanan masih contoh dan belum bertautan.', 'layanan' );
	}
	?>
</section>

<?php if ( kht_opt( 'pim_nama' ) || kht_opt( 'pim_teks' ) ) : ?>
<section class="pimpinan"><div class="wrap">
	<?php if ( kht_opt( 'pim_foto' ) ) : ?><img src="<?php echo esc_url( kht_opt( 'pim_foto' ) ); ?>" alt="<?php echo esc_attr( trim( 'Foto ' . kht_opt( 'pim_nama' ) ) ); ?>" loading="lazy"><?php endif; ?>
	<div>
		<blockquote><?php echo wpautop( esc_html( kht_opt( 'pim_teks' ) ) ); ?></blockquote>
		<p class="pim-nama"><b><?php echo esc_html( kht_opt( 'pim_nama' ) ); ?></b><br><?php echo esc_html( kht_opt( 'pim_jabatan' ) ); ?></p>
	</div>
</div></section>
<?php else : ?>
	<div class="wrap"><?php kht_petunjuk( 'Sambutan pimpinan belum diisi.', 'pimpin' ); ?></div>
<?php endif; ?>

<?php if ( $angka ) : ?>
<dl class="wrap angka">
	<?php foreach ( $angka as $a ) : ?><div><dt><?php echo esc_html( $a[1] ); ?></dt><dd><?php echo esc_html( $a[0] ); ?></dd></div><?php endforeach; ?>
</dl>
<?php endif; ?>

<?php
kht_buka_tata();
kht_isi_halaman();
if ( $umum ) {
	echo '<section class="blok">';
	kht_judul_garis( 'Pengumuman', get_category_link( kht_opt( 'inst_umum' ) ) );
	echo '<ul class="umum">';
	foreach ( $umum as $p ) {
		echo '<li><time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( kht_tanggal( $p, false ) ) . '</time><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	echo '</ul></section>';
}
$q = new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'category__not_in' => array_filter( array( kht_opt( 'inst_umum' ) ) ) ) );
if ( $q->have_posts() ) {
	echo '<section class="blok">';
	kht_judul_garis( 'Berita', kht_url_berita() );
	echo '<div class="kisi">';
	while ( $q->have_posts() ) {
		$q->the_post();
		kht_artikel( 'tegak' );
	}
	wp_reset_postdata();
	echo '</div></section>';
}
kht_tutup_tata();
