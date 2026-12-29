<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="kaki"><div class="wrap">
	<div class="kaki-kisi">
		<div class="kaki-tentang">
			<strong class="kaki-nama"><?php bloginfo( 'name' ); ?></strong>
			<?php echo wpautop( esc_html( kht_opt( 'kaki_teks' ) ? kht_opt( 'kaki_teks' ) : get_bloginfo( 'description' ) ) ); ?>
			<?php kht_sosial(); ?>
		</div>
		<?php if ( kht_opt( 'alamat' ) || kht_opt( 'telepon' ) || kht_opt( 'surel' ) || kht_opt( 'jam' ) ) : ?>
		<address>
			<h2>Kontak</h2>
			<?php if ( kht_opt( 'alamat' ) ) : ?><p><?php echo nl2br( esc_html( kht_opt( 'alamat' ) ) ); ?></p><?php endif; ?>
			<ul>
				<?php if ( kht_opt( 'telepon' ) ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', kht_opt( 'telepon' ) ) ); ?>"><?php echo esc_html( kht_opt( 'telepon' ) ); ?></a></li><?php endif; ?>
				<?php if ( kht_opt( 'surel' ) ) : ?><li><a href="mailto:<?php echo antispambot( esc_attr( kht_opt( 'surel' ) ) ); ?>"><?php echo antispambot( esc_html( kht_opt( 'surel' ) ) ); ?></a></li><?php endif; ?>
				<?php if ( kht_opt( 'jam' ) ) : ?><li><?php echo esc_html( kht_opt( 'jam' ) ); ?></li><?php endif; ?>
			</ul>
		</address>
		<?php endif; ?>
		<?php if ( has_nav_menu( 'kaki' ) ) : ?>
		<nav aria-label="Menu footer"><h2>Tautan</h2><?php wp_nav_menu( array( 'theme_location' => 'kaki', 'container' => false, 'depth' => 1 ) ); ?></nav>
		<?php endif; ?>
		<?php for ( $n = 1; $n <= 3; $n++ ) : ?>
			<?php if ( is_active_sidebar( "kaki-$n" ) ) : ?><div><?php dynamic_sidebar( "kaki-$n" ); ?></div><?php endif; ?>
		<?php endfor; ?>
	</div>
	<p class="hak-cipta">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ( kht_opt( 'hak_cipta' ) ? kht_opt( 'hak_cipta' ) : get_bloginfo( 'name' ) ) ); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
