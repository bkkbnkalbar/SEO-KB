<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="judul-halaman"><div class="wrap">
		<?php if ( 'post' === get_post_type() ) { bkkbn_meta(); } ?>
		<h1><?php the_title(); ?></h1>
	</div></div>
	<div class="wrap konten">
		<article <?php post_class( is_page_template( 'halaman-lebar.php' ) ? 'artikel lebar' : 'artikel' ); ?>>
			<?php if ( is_single() && has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?>
			<div class="isi-artikel">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php if ( is_single() ) { the_tags( '<p>Tag: ', ', ', '</p>' ); } ?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php
endwhile;
get_footer();
