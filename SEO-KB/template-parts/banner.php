<?php
/** Slider banner beranda; gambar diatur di Sesuaikan > Pengaturan Tema BKKBN. */
$banner = array();
for ( $i = 1; $i <= 5; $i++ ) {
	if ( bkkbn_opt( "banner_{$i}_foto" ) ) {
		$banner[] = array(
			'foto' => bkkbn_opt( "banner_{$i}_foto" ),
			'ket'  => bkkbn_opt( "banner_{$i}_ket" ),
			'url'  => bkkbn_opt( "banner_{$i}_url" ),
		);
	}
}
if ( ! $banner && ! current_user_can( 'edit_theme_options' ) ) {
	return;
}
?>
<section class="seksi-banner" aria-label="Banner informasi"><div class="wrap">
	<?php if ( ! $banner ) : ?>
		<div class="kosong">[Tambahkan gambar di Tampilan &gt; Sesuaikan &gt; Pengaturan Tema BKKBN &gt; Beranda: slider banner]</div>
	<?php else : ?>
		<div class="slider" aria-roledescription="carousel">
			<div class="slider-jalur">
				<?php foreach ( $banner as $n => $b ) : ?>
					<?php $alt = $b['ket'] ? $b['ket'] : 'Banner ' . ( $n + 1 ); ?>
					<div class="slide">
						<?php if ( $b['url'] ) : ?><a href="<?php echo esc_url( $b['url'] ); ?>"><?php endif; ?>
						<img src="<?php echo esc_url( $b['foto'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>"<?php echo $n ? ' loading="lazy"' : ''; ?>>
						<?php if ( $b['url'] ) : ?></a><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</div></section>
