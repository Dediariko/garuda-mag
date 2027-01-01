<?php
/**
 * Header tema: logo kustom situs (atau nama situs), menu utama pengguna,
 * ikon titik-tiga/bulan/cari, hamburger HP, panel offcanvas,
 * overlay pencarian, dan marquee judul pos terbaru.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Logo: logo kustom situs saja; tanpa itu nama situs tampil sebagai teks.
$garuda_mag_custom_logo_url    = garuda_mag_custom_logo_url();
$garuda_mag_custom_logo_id     = garuda_mag_custom_logo_id();
$garuda_mag_custom_logo_srcset = $garuda_mag_custom_logo_id ? wp_get_attachment_image_srcset( $garuda_mag_custom_logo_id, 'full' ) : '';
$garuda_mag_custom_logo_meta   = $garuda_mag_custom_logo_id ? wp_get_attachment_metadata( $garuda_mag_custom_logo_id ) : array();
$garuda_mag_custom_logo_w      = ! empty( $garuda_mag_custom_logo_meta['width'] ) ? (int) $garuda_mag_custom_logo_meta['width'] : 800;
$garuda_mag_custom_logo_h      = ! empty( $garuda_mag_custom_logo_meta['height'] ) ? (int) $garuda_mag_custom_logo_meta['height'] : 200;

// Tombol Services hanya tampil bila pengguna mengisi URL lewat filter.
$garuda_mag_services_url = apply_filters( 'garuda_mag_services_url', '' );

// Marquee: teks dari filter pengguna bila diisi, selain itu judul pos
// terbaru situs. Tanpa pos dan tanpa teks filter, marquee tidak tampil.
$garuda_mag_marquee_text  = apply_filters( 'garuda_mag_marquee_text', '' );
$garuda_mag_marquee_items = array();
if ( is_string( $garuda_mag_marquee_text ) && '' !== trim( $garuda_mag_marquee_text ) ) {
	$garuda_mag_marquee_items[] = trim( $garuda_mag_marquee_text );
} else {
	$garuda_mag_marquee_posts = get_posts(
		array(
			'numberposts'         => 5,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
		)
	);
	foreach ( $garuda_mag_marquee_posts as $garuda_mag_marquee_post ) {
		$garuda_mag_marquee_title = get_the_title( $garuda_mag_marquee_post );
		if ( '' !== $garuda_mag_marquee_title ) {
			$garuda_mag_marquee_items[] = $garuda_mag_marquee_title;
		}
	}
}
// Ulangi item sampai trek cukup panjang untuk animasi geser.
$garuda_mag_marquee_loop = $garuda_mag_marquee_items;
while ( ! empty( $garuda_mag_marquee_items ) && count( $garuda_mag_marquee_loop ) < 6 ) {
	$garuda_mag_marquee_loop = array_merge( $garuda_mag_marquee_loop, $garuda_mag_marquee_items );
}

// 5 artikel Featured bernomor untuk panel offcanvas (tag featured, fallback terbaru).
$garuda_mag_offcanvas_used    = array();
if ( is_singular( 'post' ) ) {
	// Artikel saat ini + Previous/Next tidak diulang panel header.
	$garuda_mag_offcanvas_used[] = get_the_ID();
	foreach ( array( get_previous_post(), get_next_post() ) as $garuda_mag_nav_post ) {
		if ( $garuda_mag_nav_post ) {
			$garuda_mag_offcanvas_used[] = $garuda_mag_nav_post->ID;
		}
	}
}
$garuda_mag_offcanvas_args    = get_term_by( 'slug', 'featured', 'post_tag' ) ? array( 'tag' => 'featured' ) : array();
$garuda_mag_offcanvas_featured = garuda_mag_fetch_posts( 5, $garuda_mag_offcanvas_used, $garuda_mag_offcanvas_args );
garuda_mag_page_used_register( $garuda_mag_offcanvas_used );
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
	<div class="gb-container gb-header__inner">
		<button type="button" class="gb-hamburger" data-gb-open-offcanvas aria-controls="gb-offcanvas" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka menu', 'garuda-mag' ); ?>">
			<span class="gb-hamburger__line gb-hamburger__line--long"></span>
			<span class="gb-hamburger__line gb-hamburger__line--short"></span>
		</button>

		<div class="gb-logo">
			<?php if ( $garuda_mag_custom_logo_url ) : ?>
				<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img class="custom-logo" src="<?php echo esc_url( $garuda_mag_custom_logo_url ); ?>"<?php echo $garuda_mag_custom_logo_srcset ? ' srcset="' . esc_attr( $garuda_mag_custom_logo_srcset ) . '" sizes="(max-width: 1100px) 177px, (max-width: 1240px) 165px, (max-width: 1400px) 174px, 183px"' : ''; ?> alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="<?php echo esc_attr( $garuda_mag_custom_logo_w ); ?>" height="<?php echo esc_attr( $garuda_mag_custom_logo_h ); ?>" decoding="async">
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
			<button type="button" class="gb-icon-btn gb-icon-btn--theme" data-gb-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Aktifkan mode gelap', 'garuda-mag' ); ?>" data-label-dark="<?php esc_attr_e( 'Aktifkan mode gelap', 'garuda-mag' ); ?>" data-label-light="<?php esc_attr_e( 'Aktifkan mode terang', 'garuda-mag' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
			</button>
			<button type="button" class="gb-icon-btn gb-icon-btn--search" data-gb-open-search aria-controls="gb-search-overlay" aria-expanded="false" aria-label="<?php esc_attr_e( 'Buka pencarian', 'garuda-mag' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
			<?php if ( $garuda_mag_services_url ) : ?>
				<a class="gb-services-btn" href="<?php echo esc_url( $garuda_mag_services_url ); ?>"><?php esc_html_e( 'Services', 'garuda-mag' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php if ( get_header_image() ) : ?>
	<div class="gb-custom-header">
		<?php the_header_image_tag( array( 'class' => 'gb-custom-header__img' ) ); ?>
	</div>
<?php endif; ?>

<?php if ( ! empty( $garuda_mag_marquee_items ) && ! is_page_template( 'page-full-hero.php' ) ) : ?>
	<div class="gb-marquee">
		<span class="gb-sr-only"><?php echo esc_html( implode( '. ', $garuda_mag_marquee_items ) ); ?></span>
		<div class="gb-marquee__track" aria-hidden="true">
			<?php foreach ( $garuda_mag_marquee_loop as $garuda_mag_marquee_item ) : ?>
				<span class="gb-marquee__item"><?php echo esc_html( $garuda_mag_marquee_item ); ?></span>
			<?php endforeach; ?>
		</div>
		<button type="button" class="gb-marquee__toggle" data-gb-marquee-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Jeda marquee', 'garuda-mag' ); ?>" data-label-pause="<?php esc_attr_e( 'Jeda marquee', 'garuda-mag' ); ?>" data-label-play="<?php esc_attr_e( 'Putar marquee', 'garuda-mag' ); ?>">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
		</button>
	</div>
<?php endif; ?>

<div class="gb-scrim" data-gb-scrim hidden></div>

<aside class="gb-offcanvas" id="gb-offcanvas" aria-label="<?php esc_attr_e( 'Panel menu', 'garuda-mag' ); ?>" inert>
	<div class="gb-offcanvas__head">
		<button type="button" class="gb-offcanvas__close" data-gb-close-offcanvas aria-label="<?php esc_attr_e( 'Tutup menu', 'garuda-mag' ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>
		</button>
		<button type="button" class="gb-offcanvas__theme" data-gb-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Aktifkan mode gelap', 'garuda-mag' ); ?>" data-label-dark="<?php esc_attr_e( 'Aktifkan mode gelap', 'garuda-mag' ); ?>" data-label-light="<?php esc_attr_e( 'Aktifkan mode terang', 'garuda-mag' ); ?>">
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

	<?php if ( ! empty( $garuda_mag_offcanvas_featured ) ) : ?>
		<div class="gb-offcanvas__featured">
			<ol class="gb-numbered-list gb-numbered-list--offcanvas">
				<?php foreach ( $garuda_mag_offcanvas_featured as $garuda_mag_index => $garuda_mag_featured_post ) : ?>
					<li class="gb-numbered-list__item">
						<span class="gb-numbered-list__number" aria-hidden="true"><?php echo esc_html( $garuda_mag_index + 1 ); ?></span>
						<div class="gb-numbered-list__body">
							<span class="gb-chip gb-chip--featured"><?php esc_html_e( 'Featured', 'garuda-mag' ); ?></span>
							<a class="gb-numbered-list__title" href="<?php echo esc_url( get_permalink( $garuda_mag_featured_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_featured_post ) ); ?></a>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>
</aside>

<?php
// Panel pencarian: judul
// mengikuti bahasa situs, kolom Search besar, Popular Searches chip
// kategori situs, lalu Trending Now daftar artikel populer.
$garuda_mag_search_id      = garuda_mag_is_indonesian();
$garuda_mag_search_cats    = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 8,
		'hide_empty' => true,
	)
);
$garuda_mag_search_used    = garuda_mag_page_used_ids();
$garuda_mag_search_trending = garuda_mag_fetch_posts(
	4,
	$garuda_mag_search_used,
	array( 'orderby' => 'comment_count', 'order' => 'DESC' )
);
garuda_mag_page_used_register( $garuda_mag_search_used );
?>
<div class="gb-search-overlay" id="gb-search-overlay" role="dialog" aria-modal="true" aria-labelledby="gb-search-overlay-title" hidden>
	<button type="button" class="gb-search-overlay__close" data-gb-close-search aria-label="<?php esc_attr_e( 'Tutup pencarian', 'garuda-mag' ); ?>">
		<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>
	</button>
	<div class="gb-search-overlay__inner">
		<h2 class="gb-search-overlay__title" id="gb-search-overlay-title"><?php echo esc_html( $garuda_mag_search_id ? __( 'Apa yang Anda Cari?', 'garuda-mag' ) : __( 'What are You Looking For?', 'garuda-mag' ) ); ?></h2>
		<?php get_search_form( array( 'garuda_mag_variant' => 'overlay' ) ); ?>
		<?php if ( $garuda_mag_search_cats ) : ?>
			<h3 class="gb-search-overlay__heading"><?php echo esc_html( $garuda_mag_search_id ? __( 'Pencarian Populer', 'garuda-mag' ) : __( 'Popular Searches', 'garuda-mag' ) ); ?></h3>
			<div class="gb-search-overlay__chips">
				<?php foreach ( $garuda_mag_search_cats as $garuda_mag_search_cat ) : ?>
					<?php
					$garuda_mag_search_cat_link = get_category_link( $garuda_mag_search_cat );
					if ( is_wp_error( $garuda_mag_search_cat_link ) ) {
						continue;
					}
					?>
					<a class="gb-search-overlay__chip" href="<?php echo esc_url( $garuda_mag_search_cat_link ); ?>"><?php echo esc_html( $garuda_mag_search_cat->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $garuda_mag_search_trending ) : ?>
			<h3 class="gb-search-overlay__heading"><?php echo esc_html( $garuda_mag_search_id ? __( 'Sedang Tren', 'garuda-mag' ) : __( 'Trending Now', 'garuda-mag' ) ); ?></h3>
			<ul class="gb-search-overlay__trending">
				<?php foreach ( $garuda_mag_search_trending as $garuda_mag_trend_post ) : ?>
					<li class="gb-search-overlay__trend">
						<a class="gb-search-overlay__trend-media" href="<?php echo esc_url( get_permalink( $garuda_mag_trend_post ) ); ?>" tabindex="-1" aria-hidden="true">
							<?php echo get_the_post_thumbnail( $garuda_mag_trend_post, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
						</a>
						<div class="gb-search-overlay__trend-body">
							<a class="gb-search-overlay__trend-title" href="<?php echo esc_url( get_permalink( $garuda_mag_trend_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_trend_post ) ); ?></a>
							<span class="gb-search-overlay__trend-meta"><?php echo esc_html( get_the_date( '', $garuda_mag_trend_post ) ); ?></span>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
