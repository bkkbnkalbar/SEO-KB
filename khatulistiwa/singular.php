<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$pos = is_single() && 'post' === get_post_type();
	if ( is_page_template( 'templates/lebar-penuh.php' ) ) {
		echo '<div class="lebar-penuh">';
		the_content();
		echo '</div>';
		continue;
	}
	?>
	<?php kht_buka_tata(); ?>
	<article <?php post_class( 'artikel' ); ?>>
		<header class="kepala-hal">
			<?php kht_remah(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( $pos && has_excerpt() ) : ?><p class="teras"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<?php if ( $pos ) : ?>
			<div class="meta meta-artikel">
				<?php if ( kht_opt( 'art_penulis' ) ) : ?><span>Oleh <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a></span><?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( kht_tanggal( null, false ) ); ?></time>
				<?php if ( kht_opt( 'art_waktu' ) ) : ?><span><?php echo (int) kht_menit_baca(); ?> menit membaca</span><?php endif; ?>
			</div>
			<?php endif; ?>
		</header>
		<?php if ( has_post_thumbnail() && kht_opt( 'art_gambar' ) ) : ?>
		<figure class="gambar-utama">
			<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php the_post_thumbnail_caption(); ?></figcaption><?php endif; ?>
		</figure>
		<?php endif; ?>
		<div class="isi">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php if ( $pos ) : ?>
			<?php the_tags( '<p class="tag"><span class="sr">Tag:</span> ', ' ', '</p>' ); ?>
			<?php if ( kht_opt( 'art_bagi' ) ) { kht_bagikan(); } ?>
			<?php if ( kht_opt( 'art_penulis' ) && get_the_author_meta( 'description' ) ) : ?>
			<div class="penulis"><?php echo get_avatar( get_the_author_meta( 'ID' ), 72, '', '' ); ?><div><b><?php the_author(); ?></b><p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p></div></div>
			<?php endif; ?>
			<?php the_post_navigation( array( 'prev_text' => '<small>Sebelumnya</small>%title', 'next_text' => '<small>Berikutnya</small>%title' ) ); ?>
		<?php endif; ?>
	</article>
	<?php
	if ( $pos && kht_opt( 'art_terkait' ) ) {
		$t = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'category__in' => wp_get_post_categories( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		if ( $t->have_posts() ) {
			echo '<section class="blok">';
			kht_judul_garis( 'Artikel terkait' );
			echo '<div class="kisi kisi-3">';
			while ( $t->have_posts() ) {
				$t->the_post();
				kht_artikel( 'tegak' );
			}
			echo '</div></section>';
			wp_reset_postdata();
		}
	}
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	kht_tutup_tata();
endwhile;
get_footer();
