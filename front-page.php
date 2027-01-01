<?php
/**
 * Beranda: hero 3 kolom sidebar tetap, tengah sorotan tinggi sinematik
 * label kuning judul putih di atas gambar + ringkasan penulis tanggal
 * waktu baca panah, bawahnya tepat 2 kartu statis overlay label judul
 * putih tanggal waktu tanpa slider/panah, rapat atas bawah, tanpa teks artikel
 * terbaru; seksi bawah tetap.
 *
 * Query per seksi tanpa duplikasi antar seksi (stok kurang = fallback
 * pos terbaru). Keputusan query dirinci di komentar tiap seksi.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Halaman depan statis (Pengaturan > Membaca): tampilkan halaman itu
// sendiri, bukan majalah. Majalah hanya untuk daftar pos terbaru.
if ( is_front_page() && ! is_home() ) {
	?>
	<main class="gb-main gb-page" id="gb-main" tabindex="-1">
		<div class="gb-container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'gb-article gb-article--page' ); ?>>
					<header class="gb-page__head">
						<h1 class="gb-page__title"><?php the_title(); ?></h1>
					</header>
					<div class="gb-article__content">
						<?php the_content(); ?>
					</div>
					<?php
					wp_link_pages(
						array(
							'before' => '<nav class="gb-page-links" aria-label="' . esc_attr__( 'Halaman', 'garuda-mag' ) . '">',
							'after'  => '</nav>',
						)
					);
					if ( comments_open() ) {
						?>
						<button type="button" class="gb-article-bottom__comment-btn" data-gb-comment-toggle aria-expanded="false" aria-controls="respond">
							<?php echo esc_html( garuda_mag_is_indonesian() ? __( 'Tulis komentar', 'garuda-mag' ) : __( 'Add a comment', 'garuda-mag' ) ); ?>
						</button>
						<?php
					}
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</article>
			<?php endwhile; ?>
		</div>
	</main>
	<?php
	get_footer();
	return;
}

// Artikel di header (Featured offcanvas + Trending pencarian) tidak diulang.
$garuda_mag_used = garuda_mag_page_used_ids();

// Struktur atas beranda: sidebar kiri dan kanan cukup dua widget
// bernomor (kiri Editor Pick, kanan tab News/Statistik), widget lain
// dihilangkan; tengah sorotan sinematik
// bergeser (3 slide) + tepat 2 kartu statis overlay di bawahnya
// (desktop berjajar dua, HP bertumpuk; hanya sorotan yang slider).
// Tanpa label teks artikel terbaru.
$garuda_mag_recent = garuda_mag_fetch_posts( 5, $garuda_mag_used );

// Seksi kategori: kategori dengan artikel cukup (>=4), maks 3, diurutkan
// jumlah artikel. Di-query lebih dulu agar kartu kategori murni dari
// kategorinya (tanpa pengisi kategori lain) dan tidak kehabisan stok
// oleh seksi umum. Kategori video/health punya seksi sendiri di bawah.
$garuda_mag_category_sections = array();
$garuda_mag_categories = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
	)
);
foreach ( $garuda_mag_categories as $garuda_mag_category ) {
	if ( count( $garuda_mag_category_sections ) >= 3 ) {
		break;
	}
	if ( $garuda_mag_category->count < 4 || in_array( $garuda_mag_category->slug, array( 'video', 'health', 'kesehatan' ), true ) ) {
		continue;
	}
	$garuda_mag_cat_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'posts_per_page'      => 7,
			'cat'                 => $garuda_mag_category->term_id,
			'post__not_in'        => $garuda_mag_used,
		)
	);
	if ( count( $garuda_mag_cat_query->posts ) < 4 ) {
		continue;
	}
	foreach ( $garuda_mag_cat_query->posts as $garuda_mag_cat_post ) {
		$garuda_mag_used[] = $garuda_mag_cat_post->ID;
	}
	$garuda_mag_category_sections[] = array(
		'term'  => $garuda_mag_category,
		'posts' => $garuda_mag_cat_query->posts,
	);
}

$garuda_mag_home_editor_args = array();
if ( get_term_by( 'slug', 'editor-pick', 'post_tag' ) ) {
	$garuda_mag_home_editor_args = array( 'tag' => 'editor-pick' );
} elseif ( get_term_by( 'slug', 'featured', 'post_tag' ) ) {
	$garuda_mag_home_editor_args = array( 'tag' => 'featured' );
}
$garuda_mag_home_editor = garuda_mag_fetch_posts( 4, $garuda_mag_used, $garuda_mag_home_editor_args );
// Top of the Week: komentar terbanyak 7 hari terakhir (tag featured tidak
// dipakai ulang agar tidak mengulang hero), fallback pos terbaru.
$garuda_mag_top_week = garuda_mag_fetch_posts(
	6,
	$garuda_mag_used,
	array(
		'orderby'    => 'comment_count',
		'order'      => 'DESC',
		'date_query' => array( array( 'after' => '7 days ago' ) ),
	)
);

// Trending Now: komentar terbanyak 14 hari terakhir, fallback terbaru.
$garuda_mag_trending = garuda_mag_fetch_posts(
	7,
	$garuda_mag_used,
	array(
		'orderby'    => 'comment_count',
		'order'      => 'DESC',
		'date_query' => array( array( 'after' => '14 days ago' ) ),
	)
);

// Most Popular: komentar terbanyak sepanjang masa, fallback terbaru.
$garuda_mag_popular = garuda_mag_fetch_posts(
	7,
	$garuda_mag_used,
	array(
		'orderby' => 'comment_count',
		'order'   => 'DESC',
	)
);

// Video: hanya bila kategori/tag "video" benar ada isinya.
$garuda_mag_has_video = false;
foreach ( array( 'category', 'post_tag' ) as $garuda_mag_tax ) {
	$garuda_mag_term = get_term_by( 'slug', 'video', $garuda_mag_tax );
	if ( $garuda_mag_term && $garuda_mag_term->count > 0 ) {
		$garuda_mag_has_video = true;
	}
}
$garuda_mag_video = ! $garuda_mag_has_video ? array() : garuda_mag_fetch_posts(
	4,
	$garuda_mag_used,
	array(
		'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- query seksi beranda, dibatasi 4 pos.
			'relation' => 'OR',
			array(
				'taxonomy' => 'category',
				'field'    => 'slug',
				'terms'    => array( 'video' ),
			),
			array(
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => array( 'video' ),
			),
		),
	)
);

// Health: hanya bila kategori/tag "health"/"kesehatan" benar ada isinya.
// Seksi khusus desktop (disembunyikan CSS di HP, tetap ada di DOM).
$garuda_mag_has_health = false;
foreach ( array( 'health', 'kesehatan' ) as $garuda_mag_slug ) {
	foreach ( array( 'category', 'post_tag' ) as $garuda_mag_tax ) {
		$garuda_mag_term = get_term_by( 'slug', $garuda_mag_slug, $garuda_mag_tax );
		if ( $garuda_mag_term && $garuda_mag_term->count > 0 ) {
			$garuda_mag_has_health = true;
		}
	}
}
$garuda_mag_health = ! $garuda_mag_has_health ? array() : garuda_mag_fetch_posts(
	4,
	$garuda_mag_used,
	array(
		'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- query seksi beranda, dibatasi 4 pos.
			'relation' => 'OR',
			array(
				'taxonomy' => 'category',
				'field'    => 'slug',
				'terms'    => array( 'health', 'kesehatan' ),
			),
			array(
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => array( 'health', 'kesehatan' ),
			),
		),
	)
);

// Latest Posts: 9 pos terbaru yang belum tampil di seksi atas.
// ?gb_more=N (cadangan tanpa JS untuk tombol Muat Artikel Lainnya)
// menampilkan 9 artikel tambahan per tingkat dari server.
$garuda_mag_latest_more      = isset( $_GET['gb_more'] ) ? min( 20, absint( $_GET['gb_more'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- parameter tampilan publik.
$garuda_mag_latest_requested = 9 * ( $garuda_mag_latest_more + 1 );
$garuda_mag_latest           = garuda_mag_fetch_posts( $garuda_mag_latest_requested, $garuda_mag_used );


/**
 * Widget sidebar kiri: gambar
 * besar sudut siku di atas, daftar 01 tanggal — in kategori, judul besar,
 * ringkasan, garis pemisah.
 */
$garuda_mag_render_numbered_widget = static function ( $garuda_mag_title, $garuda_mag_posts, $garuda_mag_show_title = true, $garuda_mag_show_excerpt = true, $garuda_mag_author_meta = false ) {
	if ( empty( $garuda_mag_posts ) ) {
		return;
	}
	?>
	<section class="gb-widget gb-widget--numbered">
		<?php if ( $garuda_mag_show_title ) : ?>
		<h2 class="gb-widget__title"><?php echo esc_html( $garuda_mag_title ); ?></h2>
		<?php endif; ?>
		<?php $garuda_mag_first = $garuda_mag_posts[0]; ?>
		<a class="gb-num-list__hero" href="<?php echo esc_url( get_permalink( $garuda_mag_first ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			$GLOBALS['post'] = $garuda_mag_first; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
			setup_postdata( $garuda_mag_first );
			garuda_mag_thumbnail( 'garuda-mag-card', array( 'alt' => '', 'sizes' => '(max-width:900px) 100vw, 326px' ) );
			wp_reset_postdata();
			?>
		</a>
		<ol class="gb-num-list">
			<?php foreach ( $garuda_mag_posts as $garuda_mag_index => $garuda_mag_post ) : ?>
				<?php
				$garuda_mag_cats    = get_the_category( $garuda_mag_post->ID );
				$garuda_mag_excerpt = $garuda_mag_show_excerpt ? wp_trim_words( wp_strip_all_tags( get_the_excerpt( $garuda_mag_post ) ), 16, '…' ) : '';
				?>
				<li class="gb-num-list__item">
					<span class="gb-num-list__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $garuda_mag_index + 1 ) ); ?></span>
					<div class="gb-num-list__body">
						<div class="gb-num-list__meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_date( 'j M', $garuda_mag_post ) ); ?></time>
							<?php if ( $garuda_mag_author_meta ) : ?>
								<span aria-hidden="true">/</span>
								<span class="gb-num-list__author"><?php echo esc_html( get_the_author_meta( 'display_name', $garuda_mag_post->post_author ) ); ?></span>
							<?php elseif ( ! empty( $garuda_mag_cats ) ) : ?>
								<?php $garuda_mag_cat_link = get_category_link( $garuda_mag_cats[0]->term_id ); ?>
								<?php if ( ! is_wp_error( $garuda_mag_cat_link ) ) : ?>
									<span aria-hidden="true">— <?php esc_html_e( 'in', 'garuda-mag' ); ?></span>
									<a href="<?php echo esc_url( $garuda_mag_cat_link ); ?>"><?php echo esc_html( $garuda_mag_cats[0]->name ); ?></a>
								<?php endif; ?>
							<?php endif; ?>
						</div>
						<h3 class="gb-num-list__title"><a href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_post ) ); ?></a></h3>
						<?php if ( '' !== $garuda_mag_excerpt ) : ?>
							<p class="gb-num-list__excerpt"><?php echo esc_html( $garuda_mag_excerpt ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php
};


/**
 * Widget sidebar kanan seperti sidebar kiri: gambar besar sudut siku di atas, daftar bernomor
 * 01/02/03 meta satu baris tanggal / penulis di atas judul,
 * deskripsi dua baris di bawah judul, garis pemisah
 *; dua seksi pilihan
 * (News dan Statistik) yang bisa dipilih
 * bergantian lewat tab. Kategori tetap pengaturan per situs
 * (garuda_mag_random_right_categories): dua slug pertama jadi seksi,
 * mis. berita,statistik.
 */
$garuda_mag_render_numbered_right = static function ( $garuda_mag_panels ) use ( $garuda_mag_render_numbered_widget ) {
	if ( empty( $garuda_mag_panels ) ) {
		return;
	}
	?>
	<section class="gb-widget gb-widget--numbered gb-widget--numbered-right" data-gb-tabs>
		<div class="gb-tabs" role="tablist">
			<?php foreach ( $garuda_mag_panels as $garuda_mag_index => $garuda_mag_panel ) : ?>
				<button type="button" class="gb-tabs__tab<?php echo 0 === $garuda_mag_index ? ' is-active' : ''; ?>" role="tab" id="gb-tab-<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>" aria-selected="<?php echo 0 === $garuda_mag_index ? 'true' : 'false'; ?>" aria-controls="gb-panel-<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>" tabindex="<?php echo 0 === $garuda_mag_index ? '0' : '-1'; ?>" data-gb-tab="<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>"><span><?php echo esc_html( $garuda_mag_panel['label'] ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $garuda_mag_panels as $garuda_mag_index => $garuda_mag_panel ) : ?>
			<div class="gb-tabs__panel" role="tabpanel" id="gb-panel-<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>" aria-labelledby="gb-tab-<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>" tabindex="0" data-gb-panel="<?php echo esc_attr( $garuda_mag_panel['key'] ); ?>"<?php echo 0 === $garuda_mag_index ? '' : ' hidden'; ?>>
				<?php $garuda_mag_render_numbered_widget( $garuda_mag_panel['label'], $garuda_mag_panel['posts'], false, true, true ); ?>
			</div>
		<?php endforeach; ?>
	</section>
	<?php
};

/**
 * Pola seksi 3 kolom Trending/Most Popular:
 * kolom lebar 677 (kartu besar), dua kolom 326 (overlay + 2 kompak).
 */
$garuda_mag_render_three_columns = static function ( $posts ) {
	?>
	<div class="gb-three-columns">
		<div class="gb-three-columns__wide">
			<?php if ( isset( $posts[0] ) ) : ?>
				<?php garuda_mag_render_card( $posts[0], 'card-large', array( 'excerpt' => true, 'heading' => 'h3' ) ); ?>
			<?php endif; ?>
		</div>
		<div class="gb-three-columns__side">
			<?php if ( isset( $posts[1] ) ) : ?>
				<?php garuda_mag_render_card( $posts[1], 'card-overlay' ); ?>
			<?php endif; ?>
			<div class="gb-compact-list">
				<?php foreach ( array_slice( $posts, 2, 2 ) as $garuda_mag_post ) : ?>
					<?php garuda_mag_render_card( $garuda_mag_post, 'card-compact' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="gb-three-columns__side">
			<?php if ( isset( $posts[4] ) ) : ?>
				<?php garuda_mag_render_card( $posts[4], 'card-overlay' ); ?>
			<?php endif; ?>
			<div class="gb-compact-list">
				<?php foreach ( array_slice( $posts, 5, 2 ) as $garuda_mag_post ) : ?>
					<?php garuda_mag_render_card( $garuda_mag_post, 'card-compact' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
};
?>

<main class="gb-main gb-home" id="gb-main" tabindex="-1">
	<div class="gb-container">
		<h1 class="gb-sr-only"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>

		<?php /* Atas: sidebar kiri, Recent Posts tengah, sidebar kanan.
		         DOM tengah dulu agar HP bertumpuk tengah -> kiri -> kanan. */ ?>
		<section class="gb-home-top" aria-label="<?php esc_attr_e( 'Artikel terbaru dan pilihan', 'garuda-mag' ); ?>">
			<div class="gb-home-top__center">
				<?php if ( ! empty( $garuda_mag_recent ) ) : ?>
					<?php
					// Waktu baca dari jumlah kata isi, minimal 1 menit.
					$garuda_mag_reading_time = static function ( $garuda_mag_post ) {
						$garuda_mag_words = str_word_count( wp_strip_all_tags( $garuda_mag_post->post_content ) );
						$garuda_mag_minutes = max( 1, (int) ceil( $garuda_mag_words / 200 ) );
						return sprintf(
							/* translators: %s: jumlah menit waktu baca. */
							_n( '%s min read', '%s min read', $garuda_mag_minutes, 'garuda-mag' ),
							number_format_i18n( $garuda_mag_minutes )
						);
					};
					?>
					<div class="gb-spotlight-wrap">
						<div class="gb-spotlight-track" id="gb-spotlight-track" data-gb-carousel-track>
							<?php foreach ( array_slice( $garuda_mag_recent, 0, 3 ) as $garuda_mag_index => $garuda_mag_post ) : ?>
								<?php
								$GLOBALS['post'] = $garuda_mag_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup slide sorotan.
								setup_postdata( $garuda_mag_post );
								$garuda_mag_cats = get_the_category();
								?>
								<article <?php post_class( 'gb-spotlight' ); ?>>
									<a class="gb-spotlight__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
										<?php
										garuda_mag_thumbnail(
											'garuda-mag-hero',
											array(
												'alt'           => '',
												'loading'       => 0 === $garuda_mag_index ? 'eager' : 'lazy',
												'fetchpriority' => 0 === $garuda_mag_index ? 'high' : '',
												'sizes'         => '(max-width: 900px) calc(100vw - 48px), 677px',
											)
										);
										?>
									</a>
									<div class="gb-spotlight__content">
										<?php $garuda_mag_cat_link = ! empty( $garuda_mag_cats ) ? get_category_link( $garuda_mag_cats[0]->term_id ) : ''; ?>
										<?php if ( ! empty( $garuda_mag_cats ) && ! is_wp_error( $garuda_mag_cat_link ) ) : ?>
											<a class="gb-spotlight__label" href="<?php echo esc_url( $garuda_mag_cat_link ); ?>"><?php echo esc_html( $garuda_mag_cats[0]->name ); ?></a>
										<?php endif; ?>
										<h2 class="gb-spotlight__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>
										<?php
								$garuda_mag_excerpt_plain = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( get_the_excerpt() ) ) );
								$garuda_mag_sentences = preg_split( '/(?<=[.!?])\s+/', $garuda_mag_excerpt_plain );
								$garuda_mag_excerpt_out = '';
								foreach ( $garuda_mag_sentences as $garuda_mag_sentence ) {
									$garuda_mag_candidate = '' === $garuda_mag_excerpt_out ? $garuda_mag_sentence : $garuda_mag_excerpt_out . ' ' . $garuda_mag_sentence;
									if ( '' !== $garuda_mag_excerpt_out && mb_strlen( $garuda_mag_candidate ) > 170 ) { break; }
									$garuda_mag_excerpt_out = $garuda_mag_candidate;
									if ( mb_strlen( $garuda_mag_excerpt_out ) >= 110 ) { break; }
								}
								?>
								<p class="gb-spotlight__excerpt"><?php echo esc_html( $garuda_mag_excerpt_out ); ?></p>
										<div class="gb-spotlight__meta">
											<span class="gb-spotlight__author"><?php echo esc_html( get_the_author_meta( 'display_name', $garuda_mag_post->post_author ) ); ?></span>
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_post->ID ) ); ?></time>
											<span aria-hidden="true">&middot;</span>
											<span><?php echo esc_html( $garuda_mag_reading_time( $garuda_mag_post ) ); ?></span>
										</div>
									</div>
								</article>
								<?php wp_reset_postdata(); ?>
							<?php endforeach; ?>
						</div>
						<div class="gb-spotlight__arrows">
							<button type="button" class="gb-spotlight__arrow" data-gb-carousel-prev="gb-spotlight-track" aria-label="<?php esc_attr_e( 'Sebelumnya', 'garuda-mag' ); ?>">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>
							</button>
							<button type="button" class="gb-spotlight__arrow" data-gb-carousel-next="gb-spotlight-track" aria-label="<?php esc_attr_e( 'Berikutnya', 'garuda-mag' ); ?>">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>
							</button>
						</div>
					</div>

					<?php $garuda_mag_below_posts = array_slice( $garuda_mag_recent, 3, 2 ); ?>
					<?php if ( ! empty( $garuda_mag_below_posts ) ) : ?>
					<div class="gb-hero-cards">
						<div class="gb-hero-cards__grid">
							<?php foreach ( $garuda_mag_below_posts as $garuda_mag_post ) : ?>
								<?php
								$GLOBALS['post'] = $garuda_mag_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup kartu slider.
								setup_postdata( $garuda_mag_post );
								$garuda_mag_cats = get_the_category();
								?>
								<article <?php post_class( 'gb-slider-card' ); ?>>
									<a class="gb-slider-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
										<?php garuda_mag_thumbnail( 'garuda-mag-card', array( 'alt' => '', 'sizes' => '(max-width: 640px) calc(100vw - 48px), 326px' ) ); ?>
									</a>
									<div class="gb-slider-card__content">
										<?php $garuda_mag_cat_link = ! empty( $garuda_mag_cats ) ? get_category_link( $garuda_mag_cats[0]->term_id ) : ''; ?>
										<?php if ( ! empty( $garuda_mag_cats ) && ! is_wp_error( $garuda_mag_cat_link ) ) : ?>
											<a class="gb-spotlight__label" href="<?php echo esc_url( $garuda_mag_cat_link ); ?>"><?php echo esc_html( $garuda_mag_cats[0]->name ); ?></a>
										<?php endif; ?>
										<h3 class="gb-slider-card__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
										<div class="gb-slider-card__meta">
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_post->ID ) ); ?></time>
											<span aria-hidden="true">&middot;</span>
											<span><?php echo esc_html( $garuda_mag_reading_time( $garuda_mag_post ) ); ?></span>
										</div>
									</div>
								</article>
								<?php wp_reset_postdata(); ?>
							<?php endforeach; ?>
						</div>
					</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<aside class="gb-home-top__left" aria-label="<?php esc_attr_e( 'Sidebar kiri', 'garuda-mag' ); ?>">
				<?php /* Cukup satu widget bernomor di kiri. */ ?>
				<?php $garuda_mag_render_numbered_widget( __( 'Editor Pick', 'garuda-mag' ), $garuda_mag_home_editor ); ?>
				<?php if ( is_active_sidebar( 'home-left' ) ) : ?>
					<?php dynamic_sidebar( 'home-left' ); ?>
				<?php endif; ?>
			</aside>

			<aside class="gb-home-top__right" aria-label="<?php esc_attr_e( 'Sidebar kanan', 'garuda-mag' ); ?>">
				<?php /* Cukup satu widget bernomor tab News/Statistik di kanan. */ ?>
				<?php
				// Dua seksi pilihan sidebar kanan dari pengaturan kategori
				// per situs (dua slug pertama yang ada isinya).
				$garuda_mag_right_labels = array(
					'news'      => __( 'News', 'garuda-mag' ),
					'berita'    => __( 'News', 'garuda-mag' ),
					'statistik' => __( 'Statistik', 'garuda-mag' ),
					'algoritma' => __( 'Algoritma Update', 'garuda-mag' ),
				);
				$garuda_mag_right_panels = array();
				$garuda_mag_right_slugs  = garuda_mag_random_right_category_slugs();
				if ( empty( $garuda_mag_right_slugs ) ) {
					// Belum diatur di Customizer: dua kategori terisi terbanyak situs.
					foreach ( get_categories( array( 'hide_empty' => true, 'number' => 2, 'orderby' => 'count', 'order' => 'DESC' ) ) as $garuda_mag_fallback_cat ) {
						$garuda_mag_right_slugs[] = $garuda_mag_fallback_cat->slug;
					}
				}
				foreach ( $garuda_mag_right_slugs as $garuda_mag_slug ) {
					if ( count( $garuda_mag_right_panels ) >= 2 ) {
						break;
					}
					$garuda_mag_term = get_category_by_slug( $garuda_mag_slug );
					if ( ! $garuda_mag_term || ! $garuda_mag_term->count ) {
						continue;
					}
					$garuda_mag_args = array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
						'posts_per_page'      => 4,
						'cat'                 => $garuda_mag_term->term_id,
						'post__not_in'        => $garuda_mag_used,
					);
					$garuda_mag_q = new WP_Query( $garuda_mag_args );
					if ( count( $garuda_mag_q->posts ) < 3 ) {
						unset( $garuda_mag_args['post__not_in'] );
						$garuda_mag_q = new WP_Query( $garuda_mag_args );
					}
					if ( empty( $garuda_mag_q->posts ) ) {
						continue;
					}
					$garuda_mag_right_panels[] = array(
						'key'   => $garuda_mag_slug,
						'label' => $garuda_mag_right_labels[ $garuda_mag_slug ] ?? $garuda_mag_term->name,
						'posts' => $garuda_mag_q->posts,
					);
				}
				$garuda_mag_render_numbered_right( $garuda_mag_right_panels );
				?>
				<?php if ( is_active_sidebar( 'home-right' ) ) : ?>
					<?php dynamic_sidebar( 'home-right' ); ?>
				<?php endif; ?>
			</aside>
		</section>

		<?php /* Seksi bawaan selalu tampil; widget ditempel sesudah Latest Posts. */ ?>
		<?php if ( ! empty( $garuda_mag_top_week ) ) : ?>
		<section class="gb-section gb-section--top-week" aria-label="<?php esc_attr_e( 'Top of the Week', 'garuda-mag' ); ?>">
			<?php
			get_template_part(
				'template-parts/section-head',
				null,
				array(
					'title'    => __( 'Top of the Week', 'garuda-mag' ),
					'carousel' => 'gb-top-week-track',
				)
			);
			?>
			<ol class="gb-numbered-list gb-numbered-list--carousel" id="gb-top-week-track" data-gb-carousel-track>
				<?php foreach ( $garuda_mag_top_week as $garuda_mag_index => $garuda_mag_post ) : ?>
					<li class="gb-numbered-list__item">
						<span class="gb-numbered-list__number" aria-hidden="true"><?php echo esc_html( $garuda_mag_index + 1 ); ?></span>
						<div class="gb-numbered-list__body">
							<?php
							$garuda_mag_categories = get_the_category( $garuda_mag_post->ID );
							$garuda_mag_cat_link   = ! empty( $garuda_mag_categories ) ? get_category_link( $garuda_mag_categories[0]->term_id ) : '';
							if ( ! empty( $garuda_mag_categories ) && ! is_wp_error( $garuda_mag_cat_link ) ) :
								?>
								<a class="gb-meta__chip" href="<?php echo esc_url( $garuda_mag_cat_link ); ?>"><?php echo esc_html( $garuda_mag_categories[0]->name ); ?></a>
							<?php endif; ?>
							<h3 class="gb-numbered-list__title">
								<a class="gb-numbered-list__title-link" href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_post ) ); ?></a>
							</h3>
							<time class="gb-meta__date" datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_post->ID ) ); ?></time>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
		<?php endif; ?>

		<?php if ( ! empty( $garuda_mag_trending ) ) : ?>
		<section class="gb-section gb-section--trending" aria-label="<?php esc_attr_e( 'Trending Now', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Trending Now', 'garuda-mag' ) ) ); ?>
			<?php $garuda_mag_render_three_columns( $garuda_mag_trending ); ?>
		</section>
		<?php endif; ?>

		<?php foreach ( $garuda_mag_category_sections as $garuda_mag_cat_section ) : ?>
		<section class="gb-section gb-section--category" aria-label="<?php echo esc_attr( $garuda_mag_cat_section['term']->name ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => $garuda_mag_cat_section['term']->name ) ); ?>
			<?php if ( count( $garuda_mag_cat_section['posts'] ) >= 7 ) : ?>
				<?php $garuda_mag_render_three_columns( $garuda_mag_cat_section['posts'] ); ?>
			<?php else : ?>
				<div class="gb-card-grid">
					<?php foreach ( $garuda_mag_cat_section['posts'] as $garuda_mag_post ) : ?>
						<?php garuda_mag_render_card( $garuda_mag_post, 'card-grid', array( 'heading' => 'h3' ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php endforeach; ?>

		<?php if ( $garuda_mag_has_video ) : ?>
		<section class="gb-section gb-section--video" aria-label="<?php esc_attr_e( 'Video', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Video', 'garuda-mag' ) ) ); ?>
			<div class="gb-video-layout">
				<div class="gb-video-layout__main">
					<?php if ( isset( $garuda_mag_video[0] ) ) : ?>
						<?php garuda_mag_render_card( $garuda_mag_video[0], 'card-large', array( 'excerpt' => true, 'heading' => 'h3' ) ); ?>
					<?php endif; ?>
				</div>
				<div class="gb-video-layout__list">
					<?php foreach ( array_slice( $garuda_mag_video, 1, 3 ) as $garuda_mag_post ) : ?>
						<?php garuda_mag_render_card( $garuda_mag_post, 'card-compact', array( 'variant' => 'wide' ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php endif; ?>

		<?php if ( $garuda_mag_has_health ) : ?>
		<section class="gb-section gb-section--health gb-section--desktop-only" aria-label="<?php esc_attr_e( 'Health', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Health', 'garuda-mag' ) ) ); ?>
			<div class="gb-card-grid">
				<?php foreach ( $garuda_mag_health as $garuda_mag_post ) : ?>
					<?php garuda_mag_render_card( $garuda_mag_post, 'card-grid', array( 'heading' => 'h3', 'sizes' => '(max-width: 640px) calc(100vw - 48px), (max-width: 1024px) calc((100vw - 72px) / 2), 300px' ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>

		<?php endif; ?>

		<?php if ( ! empty( $garuda_mag_latest ) ) : ?>
		<section class="gb-section gb-section--latest" id="gb-latest" aria-label="<?php esc_attr_e( 'Latest Posts', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Latest Posts', 'garuda-mag' ) ) ); ?>
			<div class="gb-card-grid gb-card-grid--latest" data-gb-latest-grid>
				<?php foreach ( $garuda_mag_latest as $garuda_mag_post ) : ?>
					<?php garuda_mag_render_card( $garuda_mag_post, 'card-grid', array( 'heading' => 'h3' ) ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $garuda_mag_latest ) >= $garuda_mag_latest_requested ) : ?>
			<div class="gb-load-more">
				<a class="gb-load-more__btn" data-gb-load-more
					data-endpoint="<?php echo esc_url( rest_url( 'garuda-mag/v1/latest-more' ) ); ?>"
					data-exclude="<?php echo esc_attr( implode( ',', array_map( 'absint', $garuda_mag_used ) ) ); ?>"
					data-count="9"
					href="<?php echo esc_url( add_query_arg( 'gb_more', $garuda_mag_latest_more + 1, home_url( '/#gb-latest' ) ) ); ?>">
					<?php esc_html_e( 'Muat Artikel Lainnya', 'garuda-mag' ); ?>
				</a>
				<p class="gb-load-more__status" data-gb-load-more-status role="status" aria-live="polite" hidden></p>
			</div>
			<?php endif; ?>
		</section>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'home-sections' ) ) : ?>
			<?php dynamic_sidebar( 'home-sections' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
