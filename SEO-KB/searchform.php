<?php $id = wp_unique_id( 'cari-' ); ?>
<form role="search" method="get" class="cari" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $id ); ?>" class="screen-reader-text">Cari informasi</label>
	<input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Cari berita, dokumen PPID, layanan…">
	<button type="submit" class="btn btn-emas">Cari</button>
</form>
