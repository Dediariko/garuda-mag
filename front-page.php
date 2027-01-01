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

// Artikel di header (Featured offcanvas + Trending pencarian) tidak diulang.
$gb_used = garuda_mag_page_used_ids();

// Struktur atas beranda: sidebar kiri dan kanan cukup dua widget
// bernomor (kiri Editor Pick, kanan tab News/Statistik), widget lain
// dihilangkan; tengah sorotan sinematik
// bergeser (3 slide) + tepat 2 kartu statis overlay di bawahnya
// (desktop berjajar dua, HP bertumpuk; hanya sorotan yang slider).
// Tanpa label teks artikel terbaru.
$gb_recent = garuda_mag_fetch_posts( 5, $gb_used );

// Seksi kategori: kategori dengan artikel cukup (>=4), maks 3, diurutkan
// jumlah artikel. Di-query lebih dulu agar kartu kategori murni dari
// kategorinya (tanpa pengisi kategori lain) dan tidak kehabisan stok
// oleh seksi umum. Kategori video/health punya seksi sendiri di bawah.
$gb_category_sections = array();
$gb_categories = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
	)
);
foreach ( $gb_categories as $gb_category ) {
	if ( count( $gb_category_sections ) >= 3 ) {
		break;
	}
	if ( $gb_category->count < 4 || in_array( $gb_category->slug, array( 'video', 'health', 'kesehatan' ), true ) ) {
		continue;
	}
	$gb_cat_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'posts_per_page'      => 7,
			'cat'                 => $gb_category->term_id,
			'post__not_in'        => $gb_used,
		)
	);
	if ( count( $gb_cat_query->posts ) < 4 ) {
		continue;
	}
	foreach ( $gb_cat_query->posts as $gb_cat_post ) {
		$gb_used[] = $gb_cat_post->ID;
	}
	$gb_category_sections[] = array(
		'term'  => $gb_category,
		'posts' => $gb_cat_query->posts,
	);
}

$gb_home_editor_args = array();
if ( get_term_by( 'slug', 'editor-pick', 'post_tag' ) ) {
	$gb_home_editor_args = array( 'tag' => 'editor-pick' );
} elseif ( get_term_by( 'slug', 'featured', 'post_tag' ) ) {
	$gb_home_editor_args = array( 'tag' => 'featured' );
}
$gb_home_editor = garuda_mag_fetch_posts( 4, $gb_used, $gb_home_editor_args );
// Top of the Week: komentar terbanyak 7 hari terakhir (tag featured tidak
// dipakai ulang agar tidak mengulang hero), fallback pos terbaru.
$gb_top_week = garuda_mag_fetch_posts(
	6,
	$gb_used,
	array(
		'orderby'    => 'comment_count',
		'order'      => 'DESC',
		'date_query' => array( array( 'after' => '7 days ago' ) ),
	)
);

// Trending Now: komentar terbanyak 14 hari terakhir, fallback terbaru.
$gb_trending = garuda_mag_fetch_posts(
	7,
	$gb_used,
	array(
		'orderby'    => 'comment_count',
		'order'      => 'DESC',
		'date_query' => array( array( 'after' => '14 days ago' ) ),
	)
);

// Most Popular: komentar terbanyak sepanjang masa, fallback terbaru.
$gb_popular = garuda_mag_fetch_posts(
	7,
	$gb_used,
	array(
		'orderby' => 'comment_count',
		'order'   => 'DESC',
	)
);

// Video: hanya bila kategori/tag "video" benar ada isinya.
$gb_has_video = false;
foreach ( array( 'category', 'post_tag' ) as $gb_tax ) {
	$gb_term = get_term_by( 'slug', 'video', $gb_tax );
	if ( $gb_term && $gb_term->count > 0 ) {
		$gb_has_video = true;
	}
}
$gb_video = ! $gb_has_video ? array() : garuda_mag_fetch_posts(
	4,
	$gb_used,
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
$gb_has_health = false;
foreach ( array( 'health', 'kesehatan' ) as $gb_slug ) {
	foreach ( array( 'category', 'post_tag' ) as $gb_tax ) {
		$gb_term = get_term_by( 'slug', $gb_slug, $gb_tax );
		if ( $gb_term && $gb_term->count > 0 ) {
			$gb_has_health = true;
		}
	}
}
$gb_health = ! $gb_has_health ? array() : garuda_mag_fetch_posts(
	4,
	$gb_used,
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
$gb_latest_more      = isset( $_GET['gb_more'] ) ? min( 20, absint( $_GET['gb_more'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- parameter tampilan publik.
$gb_latest_requested = 9 * ( $gb_latest_more + 1 );
$gb_latest           = garuda_mag_fetch_posts( $gb_latest_requested, $gb_used );


/**
 * Widget sidebar kiri persis struktur pezmp3, warna Garuda Mag: gambar
 * besar sudut siku di atas, daftar 01 tanggal — in kategori, judul besar,
 * ringkasan, garis pemisah.
 */
$gb_render_numbered_widget = static function ( $gb_title, $gb_posts, $gb_show_title = true, $gb_show_excerpt = true, $gb_author_meta = false ) {
	if ( empty( $gb_posts ) ) {
		return;
	}
	?>
	<section class="gb-widget gb-widget--numbered">
		<?php if ( $gb_show_title ) : ?>
		<h2 class="gb-widget__title"><?php echo esc_html( $gb_title ); ?></h2>
		<?php endif; ?>
		<?php $gb_first = $gb_posts[0]; ?>
		<a class="gb-num-list__hero" href="<?php echo esc_url( get_permalink( $gb_first ) ); ?>" tabindex="-1" aria-label="<?php echo esc_attr( get_the_title( $gb_first ) ); ?>">
			<?php
			$GLOBALS['post'] = $gb_first; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
			setup_postdata( $gb_first );
			garuda_mag_thumbnail( 'garuda-card', array( 'sizes' => '(max-width:900px) 100vw, 326px' ) );
			wp_reset_postdata();
			?>
		</a>
		<ol class="gb-num-list">
			<?php foreach ( $gb_posts as $gb_index => $gb_post ) : ?>
				<?php
				$gb_cats    = get_the_category( $gb_post->ID );
				$gb_excerpt = $gb_show_excerpt ? wp_trim_words( wp_strip_all_tags( get_the_excerpt( $gb_post ) ), 16, '…' ) : '';
				?>
				<li class="gb-num-list__item">
					<span class="gb-num-list__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $gb_index + 1 ) ); ?></span>
					<div class="gb-num-list__body">
						<div class="gb-num-list__meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( get_the_date( 'j', $gb_post ) . ' ' . array( 1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des' )[ (int) get_the_date( 'n', $gb_post ) ] ); ?></time>
							<?php if ( $gb_author_meta ) : ?>
								<span aria-hidden="true">/</span>
								<span class="gb-num-list__author"><?php echo esc_html( get_the_author_meta( 'display_name', $gb_post->post_author ) ); ?></span>
							<?php elseif ( ! empty( $gb_cats ) ) : ?>
								<span aria-hidden="true">— in</span>
								<a href="<?php echo esc_url( get_category_link( $gb_cats[0]->term_id ) ); ?>"><?php echo esc_html( $gb_cats[0]->name ); ?></a>
							<?php endif; ?>
						</div>
						<h3 class="gb-num-list__title"><a href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_post ) ); ?></a></h3>
						<?php if ( '' !== $gb_excerpt ) : ?>
							<p class="gb-num-list__excerpt"><?php echo esc_html( $gb_excerpt ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php
};


/**
 * Widget sidebar kanan: thumbnail kiri, kategori berwarna, waktu
 * relatif, judul tebal. Kiri bernomor.
 */
$gb_relative_time = static function ( $gb_post ) {
	$gb_diff = max( 0, current_time( 'timestamp' ) - get_post_time( 'U', false, $gb_post ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- waktu relatif tampilan.
	if ( $gb_diff < HOUR_IN_SECONDS ) {
		$gb_n = max( 1, (int) floor( $gb_diff / MINUTE_IN_SECONDS ) );
		return sprintf( '%d menit lalu', $gb_n );
	}
	if ( $gb_diff < DAY_IN_SECONDS ) {
		return sprintf( '%d jam lalu', (int) floor( $gb_diff / HOUR_IN_SECONDS ) );
	}
	if ( $gb_diff < WEEK_IN_SECONDS ) {
		return sprintf( '%d hari lalu', (int) floor( $gb_diff / DAY_IN_SECONDS ) );
	}
	if ( $gb_diff < MONTH_IN_SECONDS ) {
		return sprintf( '%d minggu lalu', (int) floor( $gb_diff / WEEK_IN_SECONDS ) );
	}
	if ( $gb_diff < YEAR_IN_SECONDS ) {
		return sprintf( '%d bulan lalu', (int) floor( $gb_diff / MONTH_IN_SECONDS ) );
	}
	return sprintf( '%d tahun lalu', (int) floor( $gb_diff / YEAR_IN_SECONDS ) );
};
$gb_cat_colors = array( '#0e8a94', '#d97706', '#dc2626', '#7c3aed', '#059669', '#2563eb', '#0f766e', '#65a30d' );
$gb_render_thumb_widget = static function ( $gb_title, $gb_posts ) use ( $gb_relative_time, $gb_cat_colors ) {
	if ( empty( $gb_posts ) ) {
		return;
	}
	?>
	<section class="gb-widget gb-widget--thumb">
		<h2 class="gb-widget__title"><?php echo esc_html( $gb_title ); ?></h2>
		<div class="gb-thumb-list">
			<?php foreach ( $gb_posts as $gb_post ) : ?>
				<?php
				$gb_cats  = get_the_category( $gb_post->ID );
				$gb_color = '#0e8a94'; // Kategori teal tenang Garuda.
				?>
				<article class="gb-thumb-list__item">
					<a class="gb-thumb-list__media" href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>" tabindex="-1" aria-label="<?php echo esc_attr( get_the_title( $gb_post ) ); ?>">
						<?php
						$GLOBALS['post'] = $gb_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
						setup_postdata( $gb_post );
						garuda_mag_thumbnail( 'garuda-compact', array( 'sizes' => '80px' ) );
						wp_reset_postdata();
						?>
					</a>
					<div class="gb-thumb-list__body">
						<?php if ( ! empty( $gb_cats ) ) : ?>
							<a class="gb-thumb-list__cat" style="background:<?php echo esc_attr( $gb_color ); ?>" href="<?php echo esc_url( get_category_link( $gb_cats[0]->term_id ) ); ?>"><?php echo esc_html( $gb_cats[0]->name ); ?></a>
						<?php endif; ?>
						<h3 class="gb-thumb-list__title"><a href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_post ) ); ?></a></h3>
						<time class="gb-thumb-list__time" datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( $gb_relative_time( $gb_post ) ); ?></time>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
};

/**
 * Widget sidebar kanan tab lurus News Update (teal) / Algoritma Update
 * (abu), struktur Citizen, isi kategori News, Statistik, Algoritma; thumbnail,
 * kategori teal tenang, waktu relatif, judul tebal kondensasi. Warna aksen
 * Garuda.
 */
$gb_render_tab_widget = static function ( $gb_panels ) use ( $gb_relative_time ) {
	$gb_labels = array( 'latest' => 'News Update', 'algoritma' => 'Algoritma Update' );
	?>
	<section class="gb-widget gb-widget--tabs" data-gb-tabs>
		<div class="gb-tabs" role="tablist">
			<?php foreach ( $gb_labels as $gb_key => $gb_label ) : ?>
				<button type="button" class="gb-tabs__tab<?php echo 'latest' === $gb_key ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo 'latest' === $gb_key ? 'true' : 'false'; ?>" data-gb-tab="<?php echo esc_attr( $gb_key ); ?>"><span><?php echo esc_html( $gb_label ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $gb_labels as $gb_key => $gb_label ) : ?>
			<div class="gb-tabs__panel" data-gb-panel="<?php echo esc_attr( $gb_key ); ?>"<?php echo 'latest' === $gb_key ? '' : ' hidden'; ?>>
				<div class="gb-thumb-list">
					<?php foreach ( (array) ( $gb_panels[ $gb_key ] ?? array() ) as $gb_post ) : ?>
						<?php $gb_cats = get_the_category( $gb_post->ID ); ?>
						<article class="gb-thumb-list__item">
							<a class="gb-thumb-list__media" href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>" tabindex="-1" aria-label="<?php echo esc_attr( get_the_title( $gb_post ) ); ?>">
								<?php
								$GLOBALS['post'] = $gb_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
								setup_postdata( $gb_post );
								garuda_mag_thumbnail( 'garuda-compact', array( 'sizes' => '80px' ) );
								wp_reset_postdata();
								?>
							</a>
							<div class="gb-thumb-list__body">
								<?php if ( ! empty( $gb_cats ) ) : ?>
									<a class="gb-thumb-list__cat" style="background:#0e8a94" href="<?php echo esc_url( get_category_link( $gb_cats[0]->term_id ) ); ?>"><?php echo esc_html( $gb_cats[0]->name ); ?></a>
								<?php endif; ?>
								<h3 class="gb-thumb-list__title"><a href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_post ) ); ?></a></h3>
								<time class="gb-thumb-list__time" datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( $gb_relative_time( $gb_post ) ); ?></time>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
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
 * (garuda_random_right_categories): dua slug pertama jadi seksi,
 * mis. berita,statistik.
 */
$gb_render_numbered_right = static function ( $gb_panels ) use ( $gb_render_numbered_widget ) {
	if ( empty( $gb_panels ) ) {
		return;
	}
	?>
	<section class="gb-widget gb-widget--numbered gb-widget--numbered-right" data-gb-tabs>
		<div class="gb-tabs" role="tablist">
			<?php foreach ( $gb_panels as $gb_index => $gb_panel ) : ?>
				<button type="button" class="gb-tabs__tab<?php echo 0 === $gb_index ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $gb_index ? 'true' : 'false'; ?>" data-gb-tab="<?php echo esc_attr( $gb_panel['key'] ); ?>"><span><?php echo esc_html( $gb_panel['label'] ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $gb_panels as $gb_index => $gb_panel ) : ?>
			<div class="gb-tabs__panel" data-gb-panel="<?php echo esc_attr( $gb_panel['key'] ); ?>"<?php echo 0 === $gb_index ? '' : ' hidden'; ?>>
				<?php $gb_render_numbered_widget( $gb_panel['label'], $gb_panel['posts'], false, true, true ); ?>
			</div>
		<?php endforeach; ?>
	</section>
	<?php
};

/**
 * Pola seksi 3 kolom Trending/Most Popular:
 * kolom lebar 677 (kartu besar), dua kolom 326 (overlay + 2 kompak).
 */
$gb_render_three_columns = static function ( $posts ) {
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
				<?php foreach ( array_slice( $posts, 2, 2 ) as $gb_post ) : ?>
					<?php garuda_mag_render_card( $gb_post, 'card-compact' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="gb-three-columns__side">
			<?php if ( isset( $posts[4] ) ) : ?>
				<?php garuda_mag_render_card( $posts[4], 'card-overlay' ); ?>
			<?php endif; ?>
			<div class="gb-compact-list">
				<?php foreach ( array_slice( $posts, 5, 2 ) as $gb_post ) : ?>
					<?php garuda_mag_render_card( $gb_post, 'card-compact' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
};
?>

<main class="gb-main gb-home" id="gb-main">
	<div class="gb-container">
		<h1 class="gb-sr-only"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>

		<?php /* Atas: sidebar kiri, Recent Posts tengah, sidebar kanan.
		         DOM tengah dulu agar HP bertumpuk tengah -> kiri -> kanan. */ ?>
		<section class="gb-home-top" aria-label="<?php esc_attr_e( 'Artikel terbaru dan pilihan', 'garuda-mag' ); ?>">
			<div class="gb-home-top__center">
				<?php if ( ! empty( $gb_recent ) ) : ?>
					<?php
					// Waktu baca dari jumlah kata isi, minimal 1 menit.
					$gb_reading_time = static function ( $gb_post ) {
						$gb_words = str_word_count( wp_strip_all_tags( $gb_post->post_content ) );
						$gb_minutes = max( 1, (int) ceil( $gb_words / 200 ) );
						return garuda_mag_is_indonesian()
							? sprintf( '%d menit baca', $gb_minutes )
							: sprintf( '%d min read', $gb_minutes );
					};
					?>
					<div class="gb-spotlight-wrap">
						<div class="gb-spotlight-track" id="gb-spotlight-track" data-gb-carousel-track>
							<?php foreach ( array_slice( $gb_recent, 0, 3 ) as $gb_index => $gb_post ) : ?>
								<?php
								$GLOBALS['post'] = $gb_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup slide sorotan.
								setup_postdata( $gb_post );
								$gb_cats = get_the_category();
								?>
								<article <?php post_class( 'gb-spotlight' ); ?>>
									<a class="gb-spotlight__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>">
										<?php
										garuda_mag_thumbnail(
											'garuda-hero',
											array(
												'loading'       => 0 === $gb_index ? 'eager' : 'lazy',
												'fetchpriority' => 0 === $gb_index ? 'high' : '',
												'sizes'         => '(max-width: 900px) calc(100vw - 48px), 677px',
											)
										);
										?>
									</a>
									<div class="gb-spotlight__content">
										<?php if ( ! empty( $gb_cats ) ) : ?>
											<a class="gb-spotlight__label" href="<?php echo esc_url( get_category_link( $gb_cats[0]->term_id ) ); ?>"><?php echo esc_html( $gb_cats[0]->name ); ?></a>
										<?php endif; ?>
										<h2 class="gb-spotlight__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h2>
										<?php
								$gb_excerpt_plain = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( get_the_excerpt() ) ) );
								$gb_sentences = preg_split( '/(?<=[.!?])\s+/', $gb_excerpt_plain );
								$gb_excerpt_out = '';
								foreach ( $gb_sentences as $gb_sentence ) {
									$gb_candidate = '' === $gb_excerpt_out ? $gb_sentence : $gb_excerpt_out . ' ' . $gb_sentence;
									if ( '' !== $gb_excerpt_out && mb_strlen( $gb_candidate ) > 170 ) { break; }
									$gb_excerpt_out = $gb_candidate;
									if ( mb_strlen( $gb_excerpt_out ) >= 110 ) { break; }
								}
								?>
								<p class="gb-spotlight__excerpt"><?php echo esc_html( $gb_excerpt_out ); ?></p>
										<div class="gb-spotlight__meta">
											<span class="gb-spotlight__author"><?php echo esc_html( get_the_author_meta( 'display_name', $gb_post->post_author ) ); ?></span>
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $gb_post->ID ) ); ?></time>
											<span aria-hidden="true">&middot;</span>
											<span><?php echo esc_html( $gb_reading_time( $gb_post ) ); ?></span>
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

					<?php $gb_below_posts = array_slice( $gb_recent, 3, 2 ); ?>
					<?php if ( ! empty( $gb_below_posts ) ) : ?>
					<div class="gb-hero-cards">
						<div class="gb-hero-cards__grid">
							<?php foreach ( $gb_below_posts as $gb_post ) : ?>
								<?php
								$GLOBALS['post'] = $gb_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup kartu slider.
								setup_postdata( $gb_post );
								$gb_cats = get_the_category();
								?>
								<article <?php post_class( 'gb-slider-card' ); ?>>
									<a class="gb-slider-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>">
										<?php garuda_mag_thumbnail( 'garuda-card', array( 'sizes' => '(max-width: 640px) calc(100vw - 48px), 326px' ) ); ?>
									</a>
									<div class="gb-slider-card__content">
										<?php if ( ! empty( $gb_cats ) ) : ?>
											<a class="gb-spotlight__label" href="<?php echo esc_url( get_category_link( $gb_cats[0]->term_id ) ); ?>"><?php echo esc_html( $gb_cats[0]->name ); ?></a>
										<?php endif; ?>
										<h3 class="gb-slider-card__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
										<div class="gb-slider-card__meta">
											<time datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $gb_post->ID ) ); ?></time>
											<span aria-hidden="true">&middot;</span>
											<span><?php echo esc_html( $gb_reading_time( $gb_post ) ); ?></span>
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
				<?php $gb_render_numbered_widget( __( 'Editor Pick', 'garuda-mag' ), $gb_home_editor ); ?>
			</aside>

			<aside class="gb-home-top__right" aria-label="<?php esc_attr_e( 'Sidebar kanan', 'garuda-mag' ); ?>">
				<?php /* Cukup satu widget bernomor tab News/Statistik di kanan. */ ?>
				<?php
				// Dua seksi pilihan sidebar kanan dari pengaturan kategori
				// per situs (dua slug pertama yang ada isinya).
				$gb_right_labels = array(
					'news'      => 'News',
					'berita'    => 'News',
					'statistik' => 'Statistik',
					'algoritma' => 'Algoritma Update',
				);
				$gb_right_panels = array();
				foreach ( garuda_mag_random_right_category_slugs() as $gb_slug ) {
					if ( count( $gb_right_panels ) >= 2 ) {
						break;
					}
					$gb_term = get_category_by_slug( $gb_slug );
					if ( ! $gb_term || ! $gb_term->count ) {
						continue;
					}
					$gb_args = array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
						'posts_per_page'      => 4,
						'cat'                 => $gb_term->term_id,
						'post__not_in'        => $gb_used,
					);
					$gb_q = new WP_Query( $gb_args );
					if ( count( $gb_q->posts ) < 3 ) {
						unset( $gb_args['post__not_in'] );
						$gb_q = new WP_Query( $gb_args );
					}
					if ( empty( $gb_q->posts ) ) {
						continue;
					}
					$gb_right_panels[] = array(
						'key'   => $gb_slug,
						'label' => $gb_right_labels[ $gb_slug ] ?? $gb_term->name,
						'posts' => $gb_q->posts,
					);
				}
				$gb_render_numbered_right( $gb_right_panels );
				?>
			</aside>
		</section>

		<?php /* Seksi bawaan selalu tampil; widget ditempel sesudah Latest Posts. */ ?>
		<?php if ( ! empty( $gb_top_week ) ) : ?>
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
				<?php foreach ( $gb_top_week as $gb_index => $gb_post ) : ?>
					<li class="gb-numbered-list__item">
						<span class="gb-numbered-list__number" aria-hidden="true"><?php echo esc_html( $gb_index + 1 ); ?></span>
						<div class="gb-numbered-list__body">
							<?php
							$gb_categories = get_the_category( $gb_post->ID );
							if ( ! empty( $gb_categories ) ) :
								?>
								<a class="gb-meta__chip" href="<?php echo esc_url( get_category_link( $gb_categories[0]->term_id ) ); ?>"><?php echo esc_html( $gb_categories[0]->name ); ?></a>
							<?php endif; ?>
							<h3 class="gb-numbered-list__title">
								<a class="gb-numbered-list__title-link" href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_post ) ); ?></a>
							</h3>
							<time class="gb-meta__date" datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $gb_post->ID ) ); ?></time>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
		<?php endif; ?>

		<?php if ( ! empty( $gb_trending ) ) : ?>
		<section class="gb-section gb-section--trending" aria-label="<?php esc_attr_e( 'Trending Now', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Trending Now', 'garuda-mag' ) ) ); ?>
			<?php $gb_render_three_columns( $gb_trending ); ?>
		</section>
		<?php endif; ?>

		<?php foreach ( $gb_category_sections as $gb_cat_section ) : ?>
		<section class="gb-section gb-section--category" aria-label="<?php echo esc_attr( $gb_cat_section['term']->name ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => $gb_cat_section['term']->name ) ); ?>
			<?php if ( count( $gb_cat_section['posts'] ) >= 7 ) : ?>
				<?php $gb_render_three_columns( $gb_cat_section['posts'] ); ?>
			<?php else : ?>
				<div class="gb-card-grid">
					<?php foreach ( $gb_cat_section['posts'] as $gb_post ) : ?>
						<?php garuda_mag_render_card( $gb_post, 'card-grid', array( 'heading' => 'h3' ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php endforeach; ?>

		<?php // Newsletter hanya tampil bila backend nyata diisi via filter; tanpa itu sembunyi (termasuk di Garuda), jangan form mati action="#". ?>
	<?php if ( '#' !== apply_filters( 'garuda_mag_newsletter_action', '#' ) ) : ?>
		<section class="gb-newsletter" aria-label="<?php esc_attr_e( 'Newsletter', 'garuda-mag' ); ?>">
			<div class="gb-newsletter__inner">
				<h2 class="gb-newsletter__title"><?php esc_html_e( 'Dapatkan Insight SEO Terbaru Setiap Minggu', 'garuda-mag' ); ?></h2>
				<p class="gb-newsletter__text"><?php esc_html_e( 'Panduan, data, dan strategi digital marketing langsung ke email Anda. Tanpa spam.', 'garuda-mag' ); ?></p>
				<form class="gb-newsletter__form" method="post" action="<?php echo esc_url( apply_filters( 'garuda_mag_newsletter_action', '#' ) ); ?>">
					<label class="gb-newsletter__label" for="gb-newsletter-email"><?php esc_html_e( 'Alamat email', 'garuda-mag' ); ?></label>
					<input class="gb-newsletter__input" id="gb-newsletter-email" type="email" name="email" placeholder="<?php esc_attr_e( 'Alamat email Anda', 'garuda-mag' ); ?>" required autocomplete="email">
					<button class="gb-newsletter__submit" type="submit" aria-label="<?php esc_attr_e( 'Berlangganan newsletter', 'garuda-mag' ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
					</button>
				</form>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( $gb_has_video ) : ?>
		<section class="gb-section gb-section--video" aria-label="<?php esc_attr_e( 'Video', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Video', 'garuda-mag' ) ) ); ?>
			<div class="gb-video-layout">
				<div class="gb-video-layout__main">
					<?php if ( isset( $gb_video[0] ) ) : ?>
						<?php garuda_mag_render_card( $gb_video[0], 'card-large', array( 'excerpt' => true, 'heading' => 'h3' ) ); ?>
					<?php endif; ?>
				</div>
				<div class="gb-video-layout__list">
					<?php foreach ( array_slice( $gb_video, 1, 3 ) as $gb_post ) : ?>
						<?php garuda_mag_render_card( $gb_post, 'card-compact', array( 'variant' => 'wide' ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php endif; ?>

		<?php if ( $gb_has_health ) : ?>
		<section class="gb-section gb-section--health gb-section--desktop-only" aria-label="<?php esc_attr_e( 'Health', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Health', 'garuda-mag' ) ) ); ?>
			<div class="gb-card-grid">
				<?php foreach ( $gb_health as $gb_post ) : ?>
					<?php garuda_mag_render_card( $gb_post, 'card-grid', array( 'heading' => 'h3', 'sizes' => '(max-width: 640px) calc(100vw - 48px), (max-width: 1024px) calc((100vw - 72px) / 2), 300px' ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>

		<?php endif; ?>

		<?php if ( ! empty( $gb_latest ) ) : ?>
		<section class="gb-section gb-section--latest" id="gb-latest" aria-label="<?php esc_attr_e( 'Latest Posts', 'garuda-mag' ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Latest Posts', 'garuda-mag' ) ) ); ?>
			<div class="gb-card-grid gb-card-grid--latest" data-gb-latest-grid>
				<?php foreach ( $gb_latest as $gb_post ) : ?>
					<?php garuda_mag_render_card( $gb_post, 'card-grid', array( 'heading' => 'h3' ) ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $gb_latest ) >= $gb_latest_requested ) : ?>
			<div class="gb-load-more">
				<a class="gb-load-more__btn" data-gb-load-more
					data-endpoint="<?php echo esc_url( rest_url( 'garuda-mag/v1/latest-more' ) ); ?>"
					data-exclude="<?php echo esc_attr( implode( ',', array_map( 'absint', $gb_used ) ) ); ?>"
					data-count="9"
					href="<?php echo esc_url( add_query_arg( 'gb_more', $gb_latest_more + 1, home_url( '/#gb-latest' ) ) ); ?>">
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
