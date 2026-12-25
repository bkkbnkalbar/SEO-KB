</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="grid footer-grid">
			<div>
				<?php if ( bkkbn_logo_lengkap() ) : ?>
				<div class="footer-logo"><img src="<?php echo esc_url( bkkbn_logo_lengkap() ); ?>" alt="Logo Kemendukbangga/BKKBN Kalimantan Barat"></div>
				<?php else : ?>
				<div class="footer-brand"><img src="<?php echo esc_url( bkkbn_logo_url() ); ?>" alt="" width="40" height="40"><span>Perwakilan BKKBN<br>Provinsi Kalimantan Barat</span></div>
				<?php endif; ?>
				<p><?php echo nl2br( esc_html( bkkbn_opt( 'alamat' ) ? bkkbn_opt( 'alamat' ) : bkkbn_petunjuk( 'Alamat kantor' ) ) ); ?></p>
			</div>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="Menu footer">
				<h2>Tautan</h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?>
			</nav>
			<?php endif; ?>
			<div>
				<h2>Layanan</h2>
				<ul>
					<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
						<?php if ( bkkbn_opt( "cepat_{$i}_judul" ) ) : ?>
						<li><a href="<?php echo esc_url( bkkbn_url( "cepat_{$i}_url" ) ); ?>"><?php echo esc_html( bkkbn_opt( "cepat_{$i}_judul" ) ); ?></a></li>
						<?php endif; ?>
					<?php endfor; ?>
				</ul>
			</div>
			<div>
				<h2>Kontak</h2>
				<ul>
					<?php if ( bkkbn_opt( 'telepon' ) ) : ?><li><?php echo esc_html( bkkbn_opt( 'telepon' ) ); ?></li><?php endif; ?>
					<?php if ( bkkbn_opt( 'email' ) ) : ?><li><?php echo esc_html( antispambot( bkkbn_opt( 'email' ) ) ); ?></li><?php endif; ?>
					<li><?php echo esc_html( bkkbn_opt( 'jam' ) ); ?></li>
					<?php foreach ( array( 'ig' => 'Instagram', 'yt' => 'YouTube', 'fb' => 'Facebook' ) as $k => $nama ) : ?>
						<?php if ( bkkbn_opt( "sosmed_$k" ) ) : ?><li><a href="<?php echo esc_url( bkkbn_opt( "sosmed_$k" ) ); ?>"><?php echo esc_html( $nama ); ?></a></li><?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<div class="hak-cipta">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Kemendukbangga/BKKBN Provinsi Kalimantan Barat</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
