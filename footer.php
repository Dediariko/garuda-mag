<?php
/**
 * Footer tema: hitam, 4 kolom tautan (Perusahaan / Garuda Website /
 * Garuda SEO / Source), logo kecil + tagline,
 * Follow Us (Facebook + X), Terms/Cookie/Privacy, copyright.
 * HP: empat judul kolom menjadi akordeon tertutup. Tanpa alamat kantor.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_is_garuda = garuda_mag_is_garuda_site();

// Kolom footer situs non-Garuda dibangun dari kategori & halaman nyata
// situs itu sendiri (tanpa tautan layanan Garuda, tanpa alamat kantor).
$gb_generic_columns = array();
if ( ! $gb_is_garuda ) {
	$gb_cat_links = array( array( __( 'Beranda', 'garuda-mag' ), '/' ) );
	foreach ( get_categories( array( 'hide_empty' => true, 'number' => 8 ) ) as $gb_cat ) {
		if ( $gb_cat->count > 0 && count( $gb_cat_links ) < 5 ) {
			$gb_cat_links[] = array( $gb_cat->name, get_category_link( $gb_cat->term_id ) );
		}
	}
	$gb_page_links = array();
	foreach ( get_pages( array( 'number' => 5, 'sort_column' => 'menu_order' ) ) as $gb_page ) {
		$gb_page_links[] = array( get_the_title( $gb_page ), get_permalink( $gb_page ) );
	}
	$gb_generic_columns = array(
		array( 'title' => __( 'Jelajahi', 'garuda-mag' ), 'links' => $gb_cat_links ),
		array( 'title' => get_bloginfo( 'name' ), 'links' => array_slice( $gb_page_links, 0, 3 ) ),
		array( 'title' => __( 'Bantuan', 'garuda-mag' ), 'links' => array_slice( $gb_page_links, 3 ) ),
	);
	$gb_generic_columns = array_values( array_filter( $gb_generic_columns, static function ( $c ) { return ! empty( $c['links'] ); } ) );
}

$gb_footer_columns = apply_filters(
	'garuda_mag_footer_columns',
	$gb_is_garuda ? array(
		array(
			'title' => __( 'Perusahaan', 'garuda-mag' ),
			'links' => array(
				array( __( 'Tentang Kami', 'garuda-mag' ), 'https://www.garuda.website/blog/about/' ),
				array( __( 'Hubungi Kami', 'garuda-mag' ), 'https://www.garuda.website/contact/' ),
				array( __( 'Terms of Use', 'garuda-mag' ), 'https://www.garuda.website/terms-of-use/' ),
				array( __( 'Cookie Policy', 'garuda-mag' ), 'https://www.garuda.website/cookie-policy/' ),
				array( __( 'Privacy Policy', 'garuda-mag' ), 'https://www.garuda.website/privacy-policy/' ),
			),
		),
		array(
			'title' => __( 'Garuda Website', 'garuda-mag' ),
			'links' => array(
				array( __( 'Blog', 'garuda-mag' ), 'https://www.garuda.website/blog/' ),
				array( __( 'Panduan SEO', 'garuda-mag' ), 'https://www.garuda.website/blog/belajar-seo/' ),
				array( __( 'Statistik', 'garuda-mag' ), 'https://stat.garuda.website/id/' ),
				array( __( 'Jasa Pembuatan Website', 'garuda-mag' ), 'https://www.garuda.website/jasa-web/' ),
				// Label tanpa halaman khusus diganti halaman terverifikasi.
				array( __( 'Website Portal Berita', 'garuda-mag' ), 'https://www.garuda.website/jasa-web/portal-berita/' ),
				array( __( 'Web Developer', 'garuda-mag' ), 'https://www.garuda.website/web-developer/' ),
				array( __( 'Maintenance Website', 'garuda-mag' ), 'https://www.garuda.website/maintenance/' ),
			),
		),
		array(
			'title' => __( 'Garuda SEO', 'garuda-mag' ),
			'links' => array(
				array( __( 'Jasa SEO', 'garuda-mag' ), 'https://www.garuda.website/jasa-seo/' ),
				array( __( 'Jasa Backlink', 'garuda-mag' ), 'https://www.garuda.website/backlink/' ),
				array( __( 'Jasa Local SEO', 'garuda-mag' ), 'https://www.garuda.website/jasa-local-seo/' ),
				array( __( 'Konsultasi SEO', 'garuda-mag' ), 'https://www.garuda.website/jasa-seo/konsultan/' ),
				array( __( 'Content Writer', 'garuda-mag' ), 'https://www.garuda.website/content-writer/' ),
			),
		),
		array(
			'title' => __( 'Source', 'garuda-mag' ),
			'links' => array(
				array( __( 'Schema Generator', 'garuda-mag' ), 'https://www.garuda.website/blog/schema-generator/' ),
				array( __( 'Simulasi BEP', 'garuda-mag' ), 'https://www.garuda.website/blog/simulasi-bep/' ),
				array( __( 'Kalkulator HPP', 'garuda-mag' ), 'https://www.garuda.website/blog/kalkulator-hpp/' ),
				array( __( 'Kalkulator Harga Jual', 'garuda-mag' ), 'https://www.garuda.website/blog/kalkulator-harga-jual/' ),
				array( __( 'Kalkulator ROAS', 'garuda-mag' ), 'https://www.garuda.website/blog/kalkulator-roas/' ),
			),
		),
	) : $gb_generic_columns
);

$gb_social_links = apply_filters(
	'garuda_mag_social_links',
	$gb_is_garuda ? array(
		array(
			'label' => 'Facebook',
			'url'   => 'https://facebook.com/garudawebdevelopment',
			'icon'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		),
		array(
			'label' => 'X',
			'url'   => 'https://twitter.com/garuda_web',
			'icon'  => '<path d="M4 4l16 16M20 4L4 20"/>',
		),
	) : array()
);

$gb_generic_legal = array();
if ( ! $gb_is_garuda ) {
	foreach ( array( 'syarat-dan-ketentuan', 'kebijakan-privasi', 'terms-of-use', 'privacy-policy' ) as $gb_legal_slug ) {
		$gb_legal_page = get_page_by_path( $gb_legal_slug );
		if ( $gb_legal_page ) {
			$gb_generic_legal[] = array( get_the_title( $gb_legal_page ), get_permalink( $gb_legal_page ) );
		}
	}
}
$gb_legal_links = apply_filters(
	'garuda_mag_legal_links',
	$gb_is_garuda ? array(
		array( __( 'Terms of Use', 'garuda-mag' ), 'https://www.garuda.website/terms-of-use/' ),
		array( __( 'Cookie Policy', 'garuda-mag' ), 'https://www.garuda.website/cookie-policy/' ),
		array( __( 'Privacy Policy', 'garuda-mag' ), 'https://www.garuda.website/privacy-policy/' ),
	) : $gb_generic_legal
);
// Host Garuda: logo tema menang; situs lain: logo kustom situs menang.
$gb_footer_logo_url = $gb_is_garuda
	? get_template_directory_uri() . '/assets/img/logo-garuda.webp'
	: garuda_mag_custom_logo_url();
$gb_footer_logo_meta = $gb_is_garuda ? array() : wp_get_attachment_metadata( garuda_mag_custom_logo_id() );
$gb_footer_logo_w    = $gb_is_garuda ? 1000 : ( ! empty( $gb_footer_logo_meta['width'] ) ? (int) $gb_footer_logo_meta['width'] : 800 );
$gb_footer_logo_h    = $gb_is_garuda ? 218 : ( ! empty( $gb_footer_logo_meta['height'] ) ? (int) $gb_footer_logo_meta['height'] : 200 );
$gb_footer_tagline = $gb_is_garuda
	? __( 'The Next Generation Digital Marketing Agency. We are passionate about making a web that is oriented to business profits.', 'garuda-mag' )
	: get_bloginfo( 'description' );
?>
<footer class="gb-footer">
	<div class="gb-container">
		<div class="gb-footer__columns">
			<?php foreach ( $gb_footer_columns as $gb_column_index => $gb_column ) : ?>
				<div class="gb-footer__column">
					<h3 class="gb-footer__heading">
						<button type="button" class="gb-footer__accordion-btn" data-gb-footer-accordion aria-expanded="false" aria-controls="gb-footer-links-<?php echo esc_attr( $gb_column_index ); ?>">
							<span><?php echo esc_html( $gb_column['title'] ); ?></span>
							<svg class="gb-footer__accordion-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
						</button>
					</h3>
					<ul class="gb-footer__links" id="gb-footer-links-<?php echo esc_attr( $gb_column_index ); ?>">
						<?php foreach ( $gb_column['links'] as $gb_link ) : ?>
							<li class="gb-footer__link-item">
								<a class="gb-footer__link" href="<?php echo esc_url( preg_match( '#^https?://#', $gb_link[1] ) ? $gb_link[1] : home_url( $gb_link[1] ) ); ?>"><?php echo esc_html( $gb_link[0] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>

		<hr class="gb-footer__rule">

		<div class="gb-footer__middle">
			<div class="gb-footer__brand">
				<a class="gb-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php if ( $gb_footer_logo_url ) : ?>
						<img class="gb-footer__logo" src="<?php echo esc_url( $gb_footer_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="<?php echo esc_attr( $gb_footer_logo_w ); ?>" height="<?php echo esc_attr( $gb_footer_logo_h ); ?>" loading="lazy" decoding="async">
					<?php else : ?>
						<span class="gb-logo__text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<?php endif; ?>
				</a>
				<?php if ( $gb_footer_tagline ) : ?>
					<?php if ( $gb_is_garuda ) : ?>
						<?php // HP: teks agency tepat 3 baris (span jadi block di CSS mobile). ?>
						<p class="gb-footer__tagline"><span class="gb-footer__tagline-line"><?php esc_html_e( 'The Next Generation Digital Marketing', 'garuda-mag' ); ?></span> <span class="gb-footer__tagline-line"><?php esc_html_e( 'Agency. We are passionate about making', 'garuda-mag' ); ?></span> <span class="gb-footer__tagline-line"><?php esc_html_e( 'a web that is oriented to business profits.', 'garuda-mag' ); ?></span></p>
					<?php else : ?>
						<p class="gb-footer__tagline"><?php echo esc_html( $gb_footer_tagline ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $gb_social_links ) ) : ?>
			<div class="gb-footer__follow">
				<h3 class="gb-footer__follow-title"><?php esc_html_e( 'Follow Us', 'garuda-mag' ); ?></h3>
				<ul class="gb-footer__social">
					<?php foreach ( $gb_social_links as $gb_social ) : ?>
						<li class="gb-footer__social-item">
							<a class="gb-footer__social-link" href="<?php echo esc_url( $gb_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $gb_social['label'] ); ?>">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $gb_social['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- path SVG statis dari tema. ?></svg>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
		</div>

		<div class="gb-footer__bottom">
			<?php
			// Baris legal selalu memakai tautan legal terverifikasi tema
			// (Terms/Cookie/Privacy di Garuda). Menu lokasi 'footer' hanya
			// cadangan bila tautan legal kosong — menu yang terpetakan di
			// Garuda berisi judul kolom, bukan halaman legal (15 Des 2026).
			if ( ! empty( $gb_legal_links ) ) : ?>
				<nav class="gb-footer__legal" aria-label="<?php esc_attr_e( 'Tautan legal', 'garuda-mag' ); ?>">
					<ul class="gb-footer__legal-list">
						<?php foreach ( $gb_legal_links as $gb_legal ) : ?>
							<li class="gb-footer__legal-item">
								<a class="gb-footer__legal-link" href="<?php echo esc_url( preg_match( '#^https?://#', $gb_legal[1] ) ? $gb_legal[1] : home_url( $gb_legal[1] ) ); ?>"><?php echo esc_html( $gb_legal[0] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php elseif ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="gb-footer__legal" aria-label="<?php esc_attr_e( 'Tautan legal', 'garuda-mag' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'gb-footer__legal-list',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>
			<p class="gb-footer__copyright"><?php echo esc_html( $gb_is_garuda ? __( '© 2025 Garuda SEO. All Rights Reserved.', 'garuda-mag' ) : sprintf( '© %s %s. All Rights Reserved.', gmdate( 'Y' ), get_bloginfo( 'name' ) ) ); ?> <span class="gb-footer__credit"><?php esc_html_e( 'Theme by', 'garuda-mag' ); ?> <a href="https://www.garuda.website/" rel="nofollow">Garuda Website</a></span></p>
		</div>
	</div>
</footer>

<button type="button" class="gb-scroll-top" data-gb-scroll-top aria-label="<?php esc_attr_e( 'Kembali ke atas', 'garuda-mag' ); ?>" hidden>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
