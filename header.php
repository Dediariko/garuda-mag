<?php
/**
 * Header tema: bar hitam, logo, menu utama, ikon titik-tiga/bulan/cari,
 * tombol Services merah, hamburger HP, panel offcanvas putih,
 * overlay pencarian, dan marquee desktop.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_is_garuda    = garuda_mag_is_garuda_site();
$gb_logo_url     = $gb_is_garuda ? get_template_directory_uri() . '/assets/img/logo-garuda.webp' : '';
$gb_services_url = apply_filters( 'garuda_mag_services_url', $gb_is_garuda ? 'https://www.garuda.website/services/' : '' );
// Host Garuda: logo tema menang; situs lain: logo kustom situs menang.
$gb_custom_logo_url = $gb_is_garuda ? '' : garuda_mag_custom_logo_url();
$gb_custom_logo_id  = $gb_is_garuda ? 0 : garuda_mag_custom_logo_id();
$gb_custom_logo_srcset = $gb_custom_logo_id ? wp_get_attachment_image_srcset( $gb_custom_logo_id, 'full' ) : '';
$gb_custom_logo_meta   = $gb_custom_logo_id ? wp_get_attachment_metadata( $gb_custom_logo_id ) : array();
$gb_custom_logo_w      = ! empty( $gb_custom_logo_meta['width'] ) ? (int) $gb_custom_logo_meta['width'] : 800;
$gb_custom_logo_h      = ! empty( $gb_custom_logo_meta['height'] ) ? (int) $gb_custom_logo_meta['height'] : 200;
$gb_marquee_text = apply_filters(
	'garuda_mag_marquee_text',
	$gb_is_garuda ? __( 'Panduan Belajar SEO Untuk Pemula Step By Step Terbaru', 'garuda-mag' ) : get_bloginfo( 'description' )
);

// 5 artikel Featured bernomor untuk panel offcanvas (tag featured, fallback terbaru).
$gb_offcanvas_used    = array();
if ( is_singular( 'post' ) ) {
	// Artikel saat ini + Previous/Next tidak diulang panel header.
	$gb_offcanvas_used[] = get_the_ID();
	foreach ( array( get_previous_post(), get_next_post() ) as $gb_nav_post ) {
		if ( $gb_nav_post ) {
			$gb_offcanvas_used[] = $gb_nav_post->ID;
		}
	}
}
$gb_offcanvas_args    = get_term_by( 'slug', 'featured', 'post_tag' ) ? array( 'tag' => 'featured' ) : array();
$gb_offcanvas_featured = garuda_mag_fetch_posts( 5, $gb_offcanvas_used, $gb_offcanvas_args );
garuda_mag_page_used_register( $gb_offcanvas_used );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="gb-skip-link" href="#gb-main"><?php esc_html_e( 'Lewati ke konten', 'garuda-mag' ); ?></a>

<header class="gb-header">
	<?php if ( $gb_is_garuda ) : ?>
		<nav class="gb-topbar" aria-label="<?php esc_attr_e( 'Menu layanan', 'garuda-mag' ); ?>">
			<div class="gb-container gb-topbar__inner">
				<ul class="gb-topbar__list">
					<?php foreach ( garuda_mag_topbar_items() as $gb_topbar_item ) : ?>
						<li>
							<a href="<?php echo esc_url( $gb_topbar_item['url'] ); ?>"<?php echo ( is_front_page() && trailingslashit( $gb_topbar_item['url'] ) === trailingslashit( home_url( '/' ) ) ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gb_topbar_item['label'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</nav>
	<?php endif; ?>
	<div class="gb-container gb-header__inner">
		<button type="button" class="gb-hamburger" data-gb-open-offcanvas aria-controls="gb-offcanvas" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka menu', 'garuda-mag' ); ?>">
			<span class="gb-hamburger__line gb-hamburger__line--long"></span>
			<span class="gb-hamburger__line gb-hamburger__line--short"></span>
		</button>

		<div class="gb-logo">
			<?php if ( $gb_custom_logo_url ) : ?>
				<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img class="custom-logo" src="<?php echo esc_url( $gb_custom_logo_url ); ?>"<?php echo $gb_custom_logo_srcset ? ' srcset="' . esc_attr( $gb_custom_logo_srcset ) . '" sizes="(max-width: 1100px) 177px, (max-width: 1240px) 165px, (max-width: 1400px) 174px, 183px"' : ''; ?> alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="<?php echo esc_attr( $gb_custom_logo_w ); ?>" height="<?php echo esc_attr( $gb_custom_logo_h ); ?>" decoding="async">
				</a>
			<?php elseif ( $gb_logo_url ) : ?>
				<a class="gb-logo__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img class="gb-logo__img" src="<?php echo esc_url( $gb_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="1000" height="218" decoding="async">
				</a>
			<?php else : ?>
				<a class="gb-logo__text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
			<?php endif; ?>
		</div>

		<nav class="gb-nav" aria-label="<?php esc_attr_e( 'Menu utama', 'garuda-mag' ); ?>">
			<?php garuda_mag_primary_menu( 'desktop' ); ?>
		</nav>

		<div class="gb-header__actions">
			<button type="button" class="gb-icon-btn gb-icon-btn--dots" data-gb-open-offcanvas aria-controls="gb-offcanvas" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka panel menu', 'garuda-mag' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
			</button>
			<button type="button" class="gb-icon-btn gb-icon-btn--theme" data-gb-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Aktifkan mode gelap', 'garuda-mag' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
			</button>
			<button type="button" class="gb-icon-btn gb-icon-btn--search" data-gb-open-search aria-controls="gb-search-overlay" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka pencarian', 'garuda-mag' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
			<?php // Garuda: layanan sudah di baris atas header desktop, tombol Services tidak diulang. ?>
			<?php if ( $gb_services_url && ! $gb_is_garuda ) : ?>
				<a class="gb-services-btn" href="<?php echo esc_url( $gb_services_url ); ?>"><?php esc_html_e( 'Services', 'garuda-mag' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php if ( get_header_image() ) : ?>
	<div class="gb-custom-header">
		<?php the_header_image_tag( array( 'class' => 'gb-custom-header__img' ) ); ?>
	</div>
<?php endif; ?>

<?php if ( $gb_marquee_text && ! is_page_template( 'page-full-hero.php' ) ) : ?>
	<div class="gb-marquee">
		<span class="gb-sr-only"><?php echo esc_html( $gb_marquee_text ); ?></span>
		<div class="gb-marquee__track" aria-hidden="true">
			<?php for ( $gb_i = 0; $gb_i < 6; $gb_i++ ) : ?>
				<span class="gb-marquee__item"><?php echo esc_html( $gb_marquee_text ); ?></span>
			<?php endfor; ?>
		</div>
	</div>
<?php endif; ?>

<div class="gb-scrim" data-gb-scrim hidden></div>

<aside class="gb-offcanvas" id="gb-offcanvas" aria-label="<?php esc_attr_e( 'Panel menu', 'garuda-mag' ); ?>" inert>
	<div class="gb-offcanvas__head">
		<button type="button" class="gb-offcanvas__close" data-gb-close-offcanvas aria-label="<?php esc_attr_e( 'Tutup menu', 'garuda-mag' ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>
		</button>
		<button type="button" class="gb-offcanvas__theme" data-gb-theme-toggle aria-pressed="false">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
			<span class="gb-offcanvas__theme-label"><?php esc_html_e( 'Dark Mode', 'garuda-mag' ); ?></span>
		</button>
	</div>

	<nav class="gb-offcanvas__nav" aria-label="<?php esc_attr_e( 'Menu panel', 'garuda-mag' ); ?>" data-gb-offcanvas-nav-slot>
		<?php
		// Menu panel dirender server-side (2026-12-30): panel tidak boleh
		// bergantung JS memindah daftar menu desktop — di HP
		// panel terbuka hanya berisi Featured, menu tidak muncul.
		garuda_mag_primary_menu( 'mobile' );
		?>
	</nav>

	<?php if ( ! empty( $gb_offcanvas_featured ) ) : ?>
		<div class="gb-offcanvas__featured">
			<ol class="gb-numbered-list gb-numbered-list--offcanvas">
				<?php foreach ( $gb_offcanvas_featured as $gb_index => $gb_featured_post ) : ?>
					<li class="gb-numbered-list__item">
						<span class="gb-numbered-list__number" aria-hidden="true"><?php echo esc_html( $gb_index + 1 ); ?></span>
						<div class="gb-numbered-list__body">
							<span class="gb-chip gb-chip--featured"><?php esc_html_e( 'Featured', 'garuda-mag' ); ?></span>
							<a class="gb-numbered-list__title" href="<?php echo esc_url( get_permalink( $gb_featured_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_featured_post ) ); ?></a>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>
</aside>

<?php
// Panel pencarian pola Garuda Mag: judul
// mengikuti bahasa situs, kolom Search besar, Popular Searches chip
// kategori situs, lalu Trending Now daftar artikel populer.
$gb_search_id      = garuda_mag_is_indonesian();
$gb_search_cats    = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 8,
		'hide_empty' => true,
	)
);
$gb_search_used    = garuda_mag_page_used_ids();
$gb_search_trending = garuda_mag_fetch_posts(
	4,
	$gb_search_used,
	array( 'orderby' => 'comment_count', 'order' => 'DESC' )
);
garuda_mag_page_used_register( $gb_search_used );
?>
<div class="gb-search-overlay" id="gb-search-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pencarian', 'garuda-mag' ); ?>" hidden>
	<button type="button" class="gb-search-overlay__close" data-gb-close-search aria-label="<?php esc_attr_e( 'Tutup pencarian', 'garuda-mag' ); ?>">
		<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>
	</button>
	<div class="gb-search-overlay__inner">
		<p class="gb-search-overlay__title"><?php echo esc_html( $gb_search_id ? 'Apa yang Anda Cari?' : 'What are You Looking For?' ); ?></p>
		<?php get_search_form( array( 'gb_variant' => 'overlay' ) ); ?>
		<?php if ( $gb_search_cats ) : ?>
			<p class="gb-search-overlay__heading"><?php echo esc_html( $gb_search_id ? 'Pencarian Populer' : 'Popular Searches' ); ?></p>
			<div class="gb-search-overlay__chips">
				<?php foreach ( $gb_search_cats as $gb_search_cat ) : ?>
					<a class="gb-search-overlay__chip" href="<?php echo esc_url( get_category_link( $gb_search_cat ) ); ?>"><?php echo esc_html( $gb_search_cat->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $gb_search_trending ) : ?>
			<p class="gb-search-overlay__heading"><?php echo esc_html( $gb_search_id ? 'Sedang Tren' : 'Trending Now' ); ?></p>
			<ul class="gb-search-overlay__trending">
				<?php foreach ( $gb_search_trending as $gb_trend_post ) : ?>
					<li class="gb-search-overlay__trend">
						<a class="gb-search-overlay__trend-media" href="<?php echo esc_url( get_permalink( $gb_trend_post ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $gb_trend_post ) ); ?>">
							<?php echo get_the_post_thumbnail( $gb_trend_post, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
						</a>
						<div class="gb-search-overlay__trend-body">
							<a class="gb-search-overlay__trend-title" href="<?php echo esc_url( get_permalink( $gb_trend_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_trend_post ) ); ?></a>
							<span class="gb-search-overlay__trend-meta"><?php echo esc_html( get_the_date( '', $gb_trend_post ) ); ?></span>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
