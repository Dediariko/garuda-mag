<?php
/**
 * Footer tema: kolom tautan dari kategori dan halaman situs sendiri,
 * logo kustom situs (atau nama situs) + deskripsi situs, tautan sosial
 * dan legal dari filter pengguna/halaman situs, copyright pengguna dan
 * satu kredit tema. HP: judul kolom menjadi akordeon.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Kolom footer dibangun dari kategori & halaman nyata situs sendiri.
$garuda_mag_cat_links = array( array( __( 'Beranda', 'garuda-mag' ), '/' ) );
foreach ( get_categories( array( 'hide_empty' => true, 'number' => 8 ) ) as $garuda_mag_cat ) {
	if ( $garuda_mag_cat->count > 0 && count( $garuda_mag_cat_links ) < 5 ) {
		$garuda_mag_cat_link = get_category_link( $garuda_mag_cat->term_id );
		if ( ! is_wp_error( $garuda_mag_cat_link ) ) {
			$garuda_mag_cat_links[] = array( $garuda_mag_cat->name, $garuda_mag_cat_link );
		}
	}
}
$garuda_mag_page_links = array();
foreach ( get_pages( array( 'number' => 5, 'sort_column' => 'menu_order' ) ) as $garuda_mag_page ) {
	$garuda_mag_page_link = get_permalink( $garuda_mag_page );
	if ( $garuda_mag_page_link ) {
		$garuda_mag_page_links[] = array( get_the_title( $garuda_mag_page ), $garuda_mag_page_link );
	}
}
$garuda_mag_generic_columns = array(
	array( 'title' => __( 'Jelajahi', 'garuda-mag' ), 'links' => $garuda_mag_cat_links ),
	array( 'title' => get_bloginfo( 'name' ), 'links' => array_slice( $garuda_mag_page_links, 0, 3 ) ),
	array( 'title' => __( 'Bantuan', 'garuda-mag' ), 'links' => array_slice( $garuda_mag_page_links, 3 ) ),
);

// Validasi hasil filter sebelum kunci array diakses: bentuk yang tidak
// sesuai dibuang, bukan memicu peringatan atau tautan kosong.
$garuda_mag_normalize_links = static function ( $garuda_mag_links ) {
	$garuda_mag_normalized = array();
	if ( ! is_array( $garuda_mag_links ) ) {
		return $garuda_mag_normalized;
	}
	foreach ( $garuda_mag_links as $garuda_mag_link ) {
		if ( is_array( $garuda_mag_link ) && isset( $garuda_mag_link[0], $garuda_mag_link[1] )
			&& is_scalar( $garuda_mag_link[0] ) && is_scalar( $garuda_mag_link[1] )
			&& '' !== trim( (string) $garuda_mag_link[0] ) && '' !== trim( (string) $garuda_mag_link[1] ) ) {
			$garuda_mag_normalized[] = array( (string) $garuda_mag_link[0], (string) $garuda_mag_link[1] );
		}
	}
	return $garuda_mag_normalized;
};

$garuda_mag_footer_columns = apply_filters( 'garuda_mag_footer_columns', $garuda_mag_generic_columns );
$garuda_mag_valid_columns  = array();
if ( is_array( $garuda_mag_footer_columns ) ) {
	foreach ( $garuda_mag_footer_columns as $garuda_mag_column ) {
		if ( ! is_array( $garuda_mag_column ) || ! isset( $garuda_mag_column['title'], $garuda_mag_column['links'] )
			|| ! is_scalar( $garuda_mag_column['title'] ) ) {
			continue;
		}
		$garuda_mag_column_links = $garuda_mag_normalize_links( $garuda_mag_column['links'] );
		if ( '' === trim( (string) $garuda_mag_column['title'] ) || empty( $garuda_mag_column_links ) ) {
			continue;
		}
		$garuda_mag_valid_columns[] = array(
			'title' => (string) $garuda_mag_column['title'],
			'links' => $garuda_mag_column_links,
		);
	}
}
$garuda_mag_footer_columns = $garuda_mag_valid_columns;

// Tautan sosial hanya dari filter pengguna; bawaan kosong.
$garuda_mag_social_links = apply_filters( 'garuda_mag_social_links', array() );
$garuda_mag_valid_social = array();
if ( is_array( $garuda_mag_social_links ) ) {
	foreach ( $garuda_mag_social_links as $garuda_mag_social ) {
		if ( ! is_array( $garuda_mag_social ) || ! isset( $garuda_mag_social['label'], $garuda_mag_social['url'] )
			|| ! is_scalar( $garuda_mag_social['label'] ) || ! is_scalar( $garuda_mag_social['url'] )
			|| '' === trim( (string) $garuda_mag_social['label'] ) || '' === trim( (string) $garuda_mag_social['url'] ) ) {
			continue;
		}
		$garuda_mag_valid_social[] = array(
			'label' => (string) $garuda_mag_social['label'],
			'url'   => (string) $garuda_mag_social['url'],
			'icon'  => isset( $garuda_mag_social['icon'] ) && is_string( $garuda_mag_social['icon'] ) ? $garuda_mag_social['icon'] : '',
		);
	}
}
$garuda_mag_social_links = $garuda_mag_valid_social;

// Tautan legal dari halaman legal situs sendiri bila ada.
$garuda_mag_generic_legal = array();
foreach ( array( 'syarat-dan-ketentuan', 'kebijakan-privasi', 'terms-of-use', 'privacy-policy' ) as $garuda_mag_legal_slug ) {
	$garuda_mag_legal_page = get_page_by_path( $garuda_mag_legal_slug );
	if ( $garuda_mag_legal_page ) {
		$garuda_mag_legal_link = get_permalink( $garuda_mag_legal_page );
		if ( $garuda_mag_legal_link ) {
			$garuda_mag_generic_legal[] = array( get_the_title( $garuda_mag_legal_page ), $garuda_mag_legal_link );
		}
	}
}
$garuda_mag_privacy_url = get_privacy_policy_url();
if ( $garuda_mag_privacy_url && ! in_array( $garuda_mag_privacy_url, array_column( $garuda_mag_generic_legal, 1 ), true ) ) {
	$garuda_mag_generic_legal[] = array( __( 'Privacy Policy', 'garuda-mag' ), $garuda_mag_privacy_url );
}
$garuda_mag_legal_links = $garuda_mag_normalize_links(
	apply_filters( 'garuda_mag_legal_links', $garuda_mag_generic_legal )
);

// Logo kustom situs saja; tanpa itu nama situs tampil sebagai teks.
$garuda_mag_footer_logo_url  = garuda_mag_custom_logo_url();
$garuda_mag_footer_logo_meta = wp_get_attachment_metadata( garuda_mag_custom_logo_id() );
$garuda_mag_footer_logo_w    = ! empty( $garuda_mag_footer_logo_meta['width'] ) ? (int) $garuda_mag_footer_logo_meta['width'] : 800;
$garuda_mag_footer_logo_h    = ! empty( $garuda_mag_footer_logo_meta['height'] ) ? (int) $garuda_mag_footer_logo_meta['height'] : 200;
$garuda_mag_footer_tagline   = get_bloginfo( 'description' );
?>
<footer class="gb-footer">
	<div class="gb-container">
		<div class="gb-footer__columns">
			<?php foreach ( $garuda_mag_footer_columns as $garuda_mag_column_index => $garuda_mag_column ) : ?>
				<div class="gb-footer__column">
					<h3 class="gb-footer__heading">
						<button type="button" class="gb-footer__accordion-btn" data-gb-footer-accordion aria-expanded="true" aria-controls="gb-footer-links-<?php echo esc_attr( $garuda_mag_column_index ); ?>">
							<span><?php echo esc_html( $garuda_mag_column['title'] ); ?></span>
							<svg class="gb-footer__accordion-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
						</button>
					</h3>
					<ul class="gb-footer__links" id="gb-footer-links-<?php echo esc_attr( $garuda_mag_column_index ); ?>">
						<?php foreach ( $garuda_mag_column['links'] as $garuda_mag_link ) : ?>
							<li class="gb-footer__link-item">
								<a class="gb-footer__link" href="<?php echo esc_url( preg_match( '#^https?://#', $garuda_mag_link[1] ) ? $garuda_mag_link[1] : home_url( $garuda_mag_link[1] ) ); ?>"><?php echo esc_html( $garuda_mag_link[0] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>

		<hr class="gb-footer__rule">

		<div class="gb-footer__middle">
			<div class="gb-footer__brand">
				<a class="gb-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php if ( $garuda_mag_footer_logo_url ) : ?>
						<img class="gb-footer__logo" src="<?php echo esc_url( $garuda_mag_footer_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="<?php echo esc_attr( $garuda_mag_footer_logo_w ); ?>" height="<?php echo esc_attr( $garuda_mag_footer_logo_h ); ?>" loading="lazy" decoding="async">
					<?php else : ?>
						<span class="gb-logo__text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<?php endif; ?>
				</a>
				<?php if ( $garuda_mag_footer_tagline ) : ?>
					<p class="gb-footer__tagline"><?php echo esc_html( $garuda_mag_footer_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $garuda_mag_social_links ) ) : ?>
			<div class="gb-footer__follow">
				<h3 class="gb-footer__follow-title"><?php esc_html_e( 'Follow Us', 'garuda-mag' ); ?></h3>
				<ul class="gb-footer__social">
					<?php foreach ( $garuda_mag_social_links as $garuda_mag_social ) : ?>
						<li class="gb-footer__social-item">
							<a class="gb-footer__social-link" href="<?php echo esc_url( $garuda_mag_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $garuda_mag_social['label'] ); ?>">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $garuda_mag_social['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- path SVG statis dari tema. ?></svg>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
		</div>

		<div class="gb-footer__bottom">
			<?php
			// Baris legal memakai tautan legal situs; menu lokasi
			// 'footer' menjadi cadangan bila tautan legal kosong.
			if ( ! empty( $garuda_mag_legal_links ) ) : ?>
				<nav class="gb-footer__legal" aria-label="<?php esc_attr_e( 'Tautan legal', 'garuda-mag' ); ?>">
					<ul class="gb-footer__legal-list">
						<?php foreach ( $garuda_mag_legal_links as $garuda_mag_legal ) : ?>
							<li class="gb-footer__legal-item">
								<a class="gb-footer__legal-link" href="<?php echo esc_url( preg_match( '#^https?://#', $garuda_mag_legal[1] ) ? $garuda_mag_legal[1] : home_url( $garuda_mag_legal[1] ) ); ?>"><?php echo esc_html( $garuda_mag_legal[0] ); ?></a>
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
			<p class="gb-footer__copyright"><?php echo esc_html( sprintf( /* translators: 1: tahun, 2: nama situs. */ __( '© %1$s %2$s. All Rights Reserved.', 'garuda-mag' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ) ); ?> <span class="gb-footer__credit"><?php esc_html_e( 'Theme by', 'garuda-mag' ); ?> <a href="https://www.garuda.website/" rel="nofollow">Garuda Website</a></span></p>
		</div>
	</div>
</footer>

<button type="button" class="gb-scroll-top" data-gb-scroll-top aria-label="<?php esc_attr_e( 'Kembali ke atas', 'garuda-mag' ); ?>" hidden>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
