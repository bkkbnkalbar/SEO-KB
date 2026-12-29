<?php defined( 'ABSPATH' ) || exit; $id = wp_unique_id( 'cari-' ); ?>
<form role="search" method="get" class="cari" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $id ); ?>">Cari di situs ini</label>
	<div><input id="<?php echo esc_attr( $id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" required><button type="submit" class="tombol">Cari</button></div>
</form>
