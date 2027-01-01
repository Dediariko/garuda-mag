<?php
/**
 * Garuda Mag — fungsi tema.
 *
 * Tema klasik ringan: satu CSS + satu JS (defer, tanpa jQuery).
 * Meta SEO/schema diserahkan ke plugin; tema hanya mengaktifkan title-tag.
 *
 * Garuda Mag WordPress Theme, Copyright 2025-2027 Garuda Website
 * Garuda Mag is distributed under the terms of the GNU GPL v2 or later.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GARUDA_MAG_VERSION', '1.0.112' );

/**
 * Apakah situs ini Garuda Website? Default identitas mockup (logo Garuda,
 * tombol Services, marquee SEO, kolom footer layanan) hanya dipakai di
 * host Garuda; situs lain memakai identitas situsnya sendiri (logo kustom,
 * nama, tagline, halaman, dan kategori nyata). Filter
 * 'garuda_mag_is_garuda_site' dapat memaksa nilai ini.
 */
function garuda_mag_is_garuda_site() {
	$host = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	$is   = (bool) preg_match( '/(^|\.)garuda\.website$/i', $host );
	return (bool) apply_filters( 'garuda_mag_is_garuda_site', $is );
}

/**
 * Bahasa dokumen situs (BCP 47, mis. id-ID) untuk atribut lang dan label
 * formulir komentar. Mengikuti locale situs; locale en_US adalah bawaan
 * instalasi WordPress yang kerap tidak pernah diubah pemilik situs
 * berbahasa Indonesia (tema ini berbahasa sumber Indonesia), jadi en_US
 * diperlakukan sebagai "belum diatur" dan jatuh ke id-ID. Situs yang
 * memang berbahasa Inggris dapat mengatur locale Inggris lain
 * (mis. en_GB) atau memakai filter 'garuda_mag_site_language'.
 */
function garuda_mag_site_language() {
	$locale = function_exists( 'get_locale' ) ? (string) get_locale() : '';
	$lang   = str_replace( '_', '-', $locale );
	if ( '' === $lang || 'en-US' === $lang ) {
		$lang = 'id-ID';
	}
	return (string) apply_filters( 'garuda_mag_site_language', $lang );
}

/** Apakah bahasa situs Indonesia/Melayu (label formulir bahasa Indonesia). */
function garuda_mag_is_indonesian() {
	return (bool) preg_match( '/^(id|ms)(-|$)/i', garuda_mag_site_language() );
}

/** Atribut lang dokumen mengikuti bahasa situs, bukan en-US tetap. */
function garuda_mag_language_attributes( $output ) {
	$lang = garuda_mag_site_language();
	if ( preg_match( '/\blang="[^"]*"/', $output ) ) {
		return preg_replace( '/\blang="[^"]*"/', 'lang="' . esc_attr( $lang ) . '"', $output, 1 );
	}
	return trim( $output . ' lang="' . esc_attr( $lang ) . '"' );
}
add_filter( 'language_attributes', 'garuda_mag_language_attributes' );

/**
 * Nama aksesibel tautan komentar: memuat angka komentar + judul artikel,
 * mis. "3 komentar untuk Judul Artikel" (bukan hanya "Komentar untuk ...").
 */
function garuda_mag_comments_link_label( $post_id = 0 ) {
	$count = (int) get_comments_number( $post_id );
	$title = get_the_title( $post_id );
	if ( garuda_mag_is_indonesian() ) {
		return sprintf(
			/* translators: 1: jumlah komentar, 2: judul artikel. */
			_n( '%1$s komentar untuk %2$s', '%1$s komentar untuk %2$s', $count, 'garuda-mag' ),
			number_format_i18n( $count ),
			$title
		);
	}
	return sprintf(
		/* translators: 1: jumlah komentar, 2: judul artikel. */
		_n( '%1$s comment on %2$s', '%1$s comments on %2$s', $count, 'garuda-mag' ),
		number_format_i18n( $count ),
		$title
	);
}

/**
 * Label formulir komentar mengikuti bahasa situs. Untuk situs Indonesia,
 * field bawaan inti (Name/Email/Website/Comment dari locale en_US)
 * diganti label Indonesia dengan markup/kelas yang sama seperti inti;
 * bahasa lain memakai label inti apa adanya.
 */
function garuda_mag_comment_form_fields( $fields ) {
	if ( ! garuda_mag_is_indonesian() ) {
		return $fields;
	}
	$commenter = wp_get_current_commenter();
	$req       = (bool) get_option( 'require_name_email' );
	$aria_req  = $req ? ' aria-required="true" required' : '';
	$req_mark  = $req ? ' <span class="required" aria-hidden="true">*</span>' : '';
	$fields['author'] = '<p class="comment-form-author"><label for="author">Nama' . $req_mark . '</label>'
		. '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" maxlength="245" autocomplete="name"' . $aria_req . ' /></p>';
	$fields['email'] = '<p class="comment-form-email"><label for="email">Email' . $req_mark . '</label>'
		. '<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" maxlength="100" autocomplete="email" aria-describedby="email-notes"' . $aria_req . ' /></p>';
	$fields['url'] = '<p class="comment-form-url"><label for="url">Situs Web</label>'
		. '<input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" maxlength="200" autocomplete="url" /></p>';
	$fields['comment'] = '<p class="comment-form-comment"><label for="comment">Komentar <span class="required" aria-hidden="true">*</span></label>'
		. '<textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" aria-required="true" required></textarea></p>';
	if ( isset( $fields['cookies'] ) ) {
		$fields['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" />'
			. '<label for="wp-comment-cookies-consent">Simpan nama, email, dan situs web saya di peramban ini untuk komentar berikutnya.</label></p>';
	}
	return $fields;
}
add_filter( 'comment_form_default_fields', 'garuda_mag_comment_form_fields' );

/** Teks pendamping formulir komentar berbahasa Indonesia bila situs Indonesia. */
function garuda_mag_comment_form_defaults( $defaults ) {
	if ( ! garuda_mag_is_indonesian() ) {
		return $defaults;
	}
	$defaults['title_reply']          = __( 'Tinggalkan Komentar', 'garuda-mag' );
	$defaults['title_reply_to']       = __( 'Balas Komentar %s', 'garuda-mag' );
	$defaults['cancel_reply_link']    = __( 'Batalkan balasan', 'garuda-mag' );
	$defaults['label_submit']         = __( 'Kirim Komentar', 'garuda-mag' );
	$defaults['comment_notes_before'] = '<p class="comment-notes"><span id="email-notes">Alamat email Anda tidak akan dipublikasikan.</span> Kolom wajib ditandai <span class="required" aria-hidden="true">*</span></p>';
	if ( is_user_logged_in() ) {
		$user                     = wp_get_current_user();
		$defaults['logged_in_as'] = '<p class="logged-in-as">Masuk sebagai <a href="' . esc_url( get_edit_user_link() ) . '">'
			. esc_html( $user->display_name ) . '</a>. <a href="' . esc_url( wp_logout_url( get_permalink() ) ) . '">Keluar?</a></p>';
	}
	return $defaults;
}
add_filter( 'comment_form_defaults', 'garuda_mag_comment_form_defaults' );

/** URL logo kustom situs (kosong bila belum diatur). */
function garuda_mag_custom_logo_id() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		$logo_id = (int) get_option( 'site_logo' );
	}
	return $logo_id;
}

function garuda_mag_custom_logo_url() {
	$logo_id = garuda_mag_custom_logo_id();
	return $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : '';
}

/* -------------------------------------------------------------------------
 * Setup tema
 * ---------------------------------------------------------------------- */

function garuda_mag_setup() {
	load_theme_textdomain( 'garuda-mag', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'ffffff',
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 400,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 76,
			'width'       => 348,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'garuda-mag' ),
			'footer'  => __( 'Menu Footer (Terms/Cookie/Privacy)', 'garuda-mag' ),
		)
	);

	// Ukuran gambar sesuai ukuran tampil kartu (2x untuk layar retina seperlunya).
	add_image_size( 'garuda-card', 400, 225, true );
	add_image_size( 'garuda-compact', 190, 190, true );
	add_image_size( 'garuda-hero', 800, 450, true );
}
add_action( 'after_setup_theme', 'garuda_mag_setup' );

/**
 * Pola blok dan gaya blok bawaan tema.
 */
function garuda_mag_register_block_assets() {
	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'garuda-mag/callout',
			array(
				'title'       => __( 'Kotak Sorotan', 'garuda-mag' ),
				'description' => __( 'Judul singkat dan paragraf di dalam kotak sorotan.', 'garuda-mag' ),
				'categories'  => array( 'text' ),
				'content'     => '<!-- wp:group {"className":"gb-callout"} -->'
					. '<div class="wp-block-group gb-callout">'
					. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">'
					. esc_html__( 'Poin penting', 'garuda-mag' )
					. '</h3><!-- /wp:heading -->'
					. '<!-- wp:paragraph --><p>'
					. esc_html__( 'Tulis ringkasan poin penting di sini.', 'garuda-mag' )
					. '</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group -->',
			)
		);
	}
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/quote',
			array(
				'name'  => 'garuda-accent',
				'label' => __( 'Aksen Garuda', 'garuda-mag' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'garuda-callout',
				'label' => __( 'Kotak Sorotan', 'garuda-mag' ),
			)
		);
	}
}
add_action( 'init', 'garuda_mag_register_block_assets' );

function garuda_mag_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar Artikel', 'garuda-mag' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widget tambahan sesudah Recommended for You, Random Post, dan Editor Pick bawaan tema.', 'garuda-mag' ),
			'before_widget' => '<section id="%1$s" class="gb-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="gb-widget__title">',
			'after_title'   => '</h3>',
		)
	);

	// Area widget beranda: widget wp-admin DITEMPEL sesudah isi bawaan
	// area (seperti sidebar artikel), tidak mengganti isi bawaan;
	// bila kosong, isi bawaan tema tampil penuh.
	$gb_home_areas = array(
		'home-left'     => __( 'Beranda — Sidebar Kiri', 'garuda-mag' ),
		'home-right'    => __( 'Beranda — Sidebar Kanan', 'garuda-mag' ),
		'home-sections' => __( 'Beranda — Seksi Bawah Recent Posts', 'garuda-mag' ),
	);
	foreach ( $gb_home_areas as $gb_area_id => $gb_area_name ) {
		register_sidebar(
			array(
				'name'          => $gb_area_name,
				'id'            => $gb_area_id,
				'description'   => __( 'Widget ditambahkan sesudah isi bawaan area ini; isi bawaan tetap tampil (tidak diganti), juga bila area kosong.', 'garuda-mag' ),
				'before_widget' => '<section id="%1$s" class="gb-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="gb-widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'garuda_mag_widgets_init' );

/* -------------------------------------------------------------------------
 * Enqueue: hanya main.css + main.js (defer, tanpa jQuery)
 * ---------------------------------------------------------------------- */

function garuda_mag_enqueue_assets() {
	$uri = get_template_directory_uri();

	// Versi enqueue = versi tema mutakhir (GARUDA_MAG_VERSION, sama
	// dengan Version di style.css), bukan versi lama tertinggal.
	$gb_css = file_exists( get_template_directory() . '/assets/css/main.min.css' )
		? '/assets/css/main.min.css' : '/assets/css/main.css';
	$gb_js  = file_exists( get_template_directory() . '/assets/js/main.min.js' )
		? '/assets/js/main.min.js' : '/assets/js/main.js';
	wp_enqueue_style(
		'garuda-mag-main',
		$uri . $gb_css,
		array(),
		GARUDA_MAG_VERSION
	);

	wp_enqueue_script(
		'garuda-mag-main',
		$uri . $gb_js,
		array(),
		GARUDA_MAG_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Lepas bawaan yang tidak dipakai tema.
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-emoji-styles' );
	wp_dequeue_script( 'wp-emoji-release' );
	wp_dequeue_script( 'wp-embed' );
}
add_action( 'wp_enqueue_scripts', 'garuda_mag_enqueue_assets', 20 );

// JS tema ditandai agar pengoptimal JS tidak menundanya: pendengar
// klik harus terpasang sejak awal, kalau tidak tap pertama hanya
// memicu pemuatan JS tertunda dan kliknya hilang.
function garuda_mag_main_js_no_optimize( $tag, $handle ) {
	if ( 'garuda-mag-main' === $handle && false === strpos( $tag, 'data-no-optimize' ) ) {
		$tag = preg_replace( '/<script\b/', '<script data-no-optimize="1"', $tag, 1 );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'garuda_mag_main_js_no_optimize', 10, 2 );

// Sebagian gaya terdaftar belakangan; lepas lagi sebelum dicetak.
function garuda_mag_dequeue_block_styles() {
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_print_styles', 'garuda_mag_dequeue_block_styles', 100 );

// Emoji: lepas hook-nya sekalian agar tidak ada request tambahan.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Mode gelap awal sebelum cat pertama (hindari kedip): kelas gb-dark di <html>
 * dari localStorage, atau prefers-color-scheme bila belum pernah memilih.
 * Toggle-nya sendiri ditangani assets/js/main.js ([data-gb-theme-toggle]).
 */
function garuda_mag_dark_mode_bootstrap() {
	?>
<script data-no-optimize="1">
(function(){document.documentElement.classList.add('gb-js');try{var t=localStorage.getItem('gb-theme');if(t==='dark'||(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.classList.add('gb-dark');}}catch(e){}})();
</script>
	<?php
}
add_action( 'wp_head', 'garuda_mag_dark_mode_bootstrap', 1 );

/**
 * Preload font judul Oswald + gambar LCP (hero pertama beranda / featured artikel).
 * Font isi Inter tidak di-preload (font-display swap cukup).
 * Beranda: pos LCP dihitung dengan urutan yang sama seperti header.php
 * (Featured offcanvas + Trending pencarian didaftarkan lebih dulu) lalu
 * Recent Posts tengah, agar preload menunjuk hero yang benar-benar
 * dirender front-page.php, bukan sekadar artikel terbaru keseluruhan.
 * imagesizes preload disamakan persis dengan sizes gambar yang dirender
 * agar browser tidak mengunduh varian dobel.
 */
function garuda_mag_preload_assets() {
	$oswald = apply_filters(
		'garuda_mag_oswald_font_url',
		get_template_directory_uri() . '/assets/fonts/oswald.woff2'
	);
	if ( $oswald ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $oswald )
		);
	}

	$lcp_post_id = 0;
	$lcp_size    = 'garuda-hero';
	$lcp_sizes   = '(max-width: 900px) calc(100vw - 48px), 677px';
	if ( is_front_page() ) {
		$gb_used = array();
		$gb_offcanvas_args = get_term_by( 'slug', 'featured', 'post_tag' )
			? array( 'tag' => 'featured' ) : array();
		garuda_mag_fetch_posts( 5, $gb_used, $gb_offcanvas_args );
		garuda_mag_fetch_posts(
			4,
			$gb_used,
			array( 'orderby' => 'comment_count', 'order' => 'DESC' )
		);
		$gb_recent = garuda_mag_fetch_posts( 4, $gb_used );
		if ( ! empty( $gb_recent ) ) {
			$lcp_post_id = $gb_recent[0]->ID;
		}
	} elseif ( is_singular() && has_post_thumbnail() ) {
		$lcp_post_id = get_queried_object_id();
		$lcp_size    = 'large';
		$lcp_sizes   = '(max-width: 900px) 100vw, 1400px';
	}

	if ( $lcp_post_id && has_post_thumbnail( $lcp_post_id ) ) {
		$thumb_id = get_post_thumbnail_id( $lcp_post_id );
		$src      = wp_get_attachment_image_url( $thumb_id, $lcp_size );
		$srcset   = wp_get_attachment_image_srcset( $thumb_id, $lcp_size );
		if ( $src ) {
			printf(
				'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
				esc_url( $src ),
				$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '" imagesizes="' . esc_attr( $lcp_sizes ) . '"' : ''
			);
		}
	}
}
add_action( 'wp_head', 'garuda_mag_preload_assets', 2 );

/* -------------------------------------------------------------------------
 * Excerpt
 * ---------------------------------------------------------------------- */

function garuda_mag_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'garuda_mag_excerpt_length' );

function garuda_mag_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'garuda_mag_excerpt_more' );

// Judul arsip tanpa awalan "Category:"/"Tag:" (nama arsip saja).
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* -------------------------------------------------------------------------
 * Query seksi beranda (tanpa duplikasi antar seksi, dengan fallback)
 * ---------------------------------------------------------------------- */

/** Id pos yang sudah tampil di halaman ini (header, Previous/Next, dll). */
function garuda_mag_page_used_ids() {
	return isset( $GLOBALS['garuda_mag_page_used'] ) && is_array( $GLOBALS['garuda_mag_page_used'] )
		? array_values( array_unique( array_map( 'intval', $GLOBALS['garuda_mag_page_used'] ) ) )
		: array();
}

/** Catat id pos yang sudah tampil agar seksi lain tidak mengulangnya. */
function garuda_mag_page_used_register( $ids ) {
	$GLOBALS['garuda_mag_page_used'] = array_values(
		array_unique( array_merge( garuda_mag_page_used_ids(), array_map( 'intval', (array) $ids ) ) )
	);
}

/**
 * Ambil $count pos untuk satu seksi.
 *
 * satu artikel tidak muncul dua kali dalam satu
 * halaman. Urutan usaha: (1) query utama tanpa pos yang sudah dipakai
 * seksi lain, (2) pos terbaru yang belum tampil sebagai pengisi.
 * TIDAK ada pakai-ulang: bila stok habis seksi tampil lebih sedikit.
 *
 * @param int   $count Jumlah pos yang dibutuhkan.
 * @param int[] $used  Id pos yang sudah tampil (diperbarui fungsi ini).
 * @param array $args  Argumen WP_Query tambahan (kategori/tag/urutan/dll).
 * @return WP_Post[]
 */
function garuda_mag_fetch_posts( $count, array &$used, array $args = array() ) {
	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'posts_per_page'      => $count,
	);
	$picked = array();

	$attempts = array(
		array_merge( $base, $args, array( 'post__not_in' => $used ) ),
		// Pengisi terakhir: pos terbaru yang belum tampil, apa pun kategorinya.
		array_merge( $base, array( 'orderby' => 'date', 'order' => 'DESC', 'post__not_in' => $used ) ),
	);

	foreach ( $attempts as $query_args ) {
		if ( count( $picked ) >= $count ) {
			break;
		}
		$query_args['posts_per_page'] = $count - count( $picked );
		if ( ! empty( $picked ) ) {
			$exclude                    = isset( $query_args['post__not_in'] ) ? (array) $query_args['post__not_in'] : array();
			$query_args['post__not_in'] = array_merge( $exclude, array_keys( $picked ) );
		}
		$query = new WP_Query( $query_args );
		foreach ( $query->posts as $post ) {
			$picked[ $post->ID ] = $post;
			if ( count( $picked ) >= $count ) {
				break;
			}
		}
	}

	$posts = array_values( $picked );
	foreach ( $posts as $post ) {
		$used[] = $post->ID;
	}
	return $posts;
}

/**
 * Pos hero beranda (8 pos): tengah besar, kiri overlay + judul-bawah,
 * kanan overlay + kompak, dan kartu horizontal di bawah kartu tengah.
 * Sumber: tag "featured" bila ada, diisi pos terbaru. Hasil di-cache statis
 * agar preload LCP (wp_head) dan front-page.php memakai pos yang sama.
 *
 * @return array{center:?WP_Post,left_overlay:?WP_Post,left_below:?WP_Post,
 *               center_horizontal:?WP_Post,right_overlay:?WP_Post,right_compact:WP_Post[],used:int[]}
 */
function garuda_mag_hero_posts() {
	static $hero = null;
	if ( null !== $hero ) {
		return $hero;
	}

	$used = array();
	$args = array();
	if ( get_term_by( 'slug', 'featured', 'post_tag' ) ) {
		$args['tag'] = 'featured';
	}
	$posts = garuda_mag_fetch_posts( 8, $used, $args );
	$get   = static function ( $index ) use ( $posts ) {
		return isset( $posts[ $index ] ) ? $posts[ $index ] : null;
	};

	$hero = array(
		'center'            => $get( 0 ),
		'left_overlay'      => $get( 1 ),
		'left_below'        => $get( 2 ),
		'right_overlay'     => $get( 3 ),
		'center_horizontal' => $get( 4 ),
		'right_compact'     => array_slice( $posts, 5, 3 ),
		'used'              => $used,
	);
	return $hero;
}

/**
 * Render satu kartu template-part untuk satu pos.
 *
 * @param WP_Post|null $post Pos yang ditampilkan.
 * @param string       $part Nama template part, mis. 'card-overlay'.
 * @param array        $args Argumen diteruskan ke template part ($args).
 */
function garuda_mag_render_card( $card_post, $part, array $args = array() ) {
	if ( ! $card_post instanceof WP_Post ) {
		return;
	}
	$GLOBALS['post'] = $card_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- pola standar setup_postdata.
	setup_postdata( $card_post );
	get_template_part( 'template-parts/' . $part, null, $args );
	wp_reset_postdata();
}

/* -------------------------------------------------------------------------
 * Tombol "Muat Artikel Lainnya" beranda (Latest Posts)
 * Dulu tombol hanya tautan ke /page/2/ yang menampilkan beranda yang
 * sama persis, jadi ditekan terasa rusak. Sekarang tombol memuat 9
 * artikel berikutnya di tempat lewat endpoint REST publik ini (hanya
 * pos terbit), tanpa mengulang artikel yang sudah tampil di halaman.
 * Tanpa JS, tautan tombol memakai ?gb_more=N dan front-page.php
 * menampilkan artikel tambahan yang sama dari server.
 * GET /wp-json/garuda-mag/v1/latest-more?exclude=1,2,3&count=9
 * ---------------------------------------------------------------------- */

function garuda_mag_register_latest_more_route() {
	register_rest_route(
		'garuda-mag/v1',
		'/latest-more',
		array(
			'methods'             => 'GET',
			'callback'            => 'garuda_mag_latest_more',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'garuda_mag_register_latest_more_route' );

function garuda_mag_latest_more( WP_REST_Request $request ) {
	$exclude = array();
	foreach ( explode( ',', (string) $request->get_param( 'exclude' ) ) as $gb_id ) {
		$gb_id = absint( $gb_id );
		if ( $gb_id ) {
			$exclude[] = $gb_id;
		}
		if ( count( $exclude ) >= 600 ) {
			break;
		}
	}
	$count = min( 12, max( 1, absint( $request->get_param( 'count' ) ?: 9 ) ) );

	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'posts_per_page'      => $count + 1,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'post__not_in'        => array_values( array_unique( $exclude ) ),
		)
	);

	$has_more = count( $query->posts ) > $count;
	$posts    = array_slice( $query->posts, 0, $count );

	ob_start();
	foreach ( $posts as $gb_post ) {
		garuda_mag_render_card( $gb_post, 'card-grid', array( 'heading' => 'h3' ) );
	}
	$html = ob_get_clean();

	return rest_ensure_response(
		array(
			'html'     => $html,
			'ids'      => array_map( static function ( $gb_post ) { return (int) $gb_post->ID; }, $posts ),
			'has_more' => $has_more,
		)
	);
}

/* -------------------------------------------------------------------------
 * Gambar kartu
 * ---------------------------------------------------------------------- */

/**
 * Cetak gambar utama kartu dengan width/height + loading yang benar.
 * Tanpa gambar utama: placeholder logo hitam di atas latar abu.
 *
 * @param string $size  Ukuran gambar terdaftar.
 * @param array  $attrs Atribut tambahan: class, loading, fetchpriority, sizes.
 */
function garuda_mag_thumbnail( $size = 'garuda-card', array $attrs = array() ) {
	$class = isset( $attrs['class'] ) ? $attrs['class'] : 'gb-card__img';
	if ( has_post_thumbnail() ) {
		$img_attrs = array(
			'class'    => $class,
			'loading'  => isset( $attrs['loading'] ) ? $attrs['loading'] : 'lazy',
			'decoding' => 'async',
		);
		if ( ! empty( $attrs['fetchpriority'] ) ) {
			$img_attrs['fetchpriority'] = $attrs['fetchpriority'];
		}
		if ( ! empty( $attrs['sizes'] ) ) {
			$img_attrs['sizes'] = $attrs['sizes'];
		}
		the_post_thumbnail( $size, $img_attrs );
		return;
	}
	// Host Garuda: placeholder logo hitam tema; situs lain: logo kustom situs.
	$placeholder_logo = garuda_mag_is_garuda_site()
		? get_template_directory_uri() . '/assets/img/logo-garuda-hitam.webp'
		: garuda_mag_custom_logo_url();
	if ( $placeholder_logo ) {
		printf(
			'<span class="gb-card__placeholder" aria-hidden="true"><img class="gb-card__placeholder-logo" src="%s" alt="" width="165" height="36" loading="lazy" decoding="async"></span>',
			esc_url( $placeholder_logo )
		);
	} else {
		echo '<span class="gb-card__placeholder" aria-hidden="true"></span>';
	}
}

/* -------------------------------------------------------------------------
 * Meta kartu: chip kategori, tanggal Indonesia, by penulis, komentar biru
 * ---------------------------------------------------------------------- */

/** Tanggal terbit mengikuti bahasa situs, mis. "14 Desember 2026". */
function garuda_mag_date_id( $post_id = 0 ) {
	if ( ! garuda_mag_is_indonesian() ) {
		return get_the_date( 'j F Y', $post_id );
	}
	$months = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);
	$day   = (int) get_the_date( 'j', $post_id );
	$month = (int) get_the_date( 'n', $post_id );
	$year  = get_the_date( 'Y', $post_id );
	return $day . ' ' . $months[ $month ] . ' ' . $year;
}

/** Tanggal modifikasi mengikuti bahasa situs, mis. "16 Desember 2026". */
function garuda_mag_modified_date_id( $post_id = 0 ) {
	if ( ! garuda_mag_is_indonesian() ) {
		return get_the_modified_date( 'j F Y', $post_id );
	}
	$months = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);
	$day   = (int) get_the_modified_date( 'j', $post_id );
	$month = (int) get_the_modified_date( 'n', $post_id );
	$year  = get_the_modified_date( 'Y', $post_id );
	return $day . ' ' . $months[ $month ] . ' ' . $year;
}

/** Ikon komentar kecil (SVG inline, currentColor). */
function garuda_mag_comment_icon() {
	return '<svg class="gb-meta__comment-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';
}

/**
 * Cetak baris meta kartu/artikel lewat template-parts/meta.php.
 *
 * @param array $args variant: '' | 'overlay' | 'center' | 'compact' | 'article' | 'bottom';
 *                    show_category, show_date, show_author, show_comments (bool).
 */
function garuda_mag_post_meta( array $args = array() ) {
	get_template_part( 'template-parts/meta', null, $args );
}

/* -------------------------------------------------------------------------
 * Breadcrumb sederhana
 * ---------------------------------------------------------------------- */

function garuda_mag_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	$items = array(
		array(
			'label' => __( 'Home', 'garuda-mag' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$items[] = array(
				'label' => $categories[0]->name,
				'url'   => get_category_link( $categories[0]->term_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array(
			'label' => single_term_title( '', false ),
			'url'   => '',
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf(
				/* translators: %s: kata kunci pencarian. */
				__( 'Hasil pencarian: %s', 'garuda-mag' ),
				get_search_query()
			),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'label' => __( 'Halaman tidak ditemukan', 'garuda-mag' ),
			'url'   => '',
		);
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => get_the_archive_title(),
			'url'   => '',
		);
	}

	echo '<nav class="gb-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'garuda-mag' ) . '"><ol class="gb-breadcrumb__list">';
	$last = count( $items ) - 1;
	foreach ( $items as $index => $item ) {
		echo '<li class="gb-breadcrumb__item">';
		if ( $item['url'] && $index !== $last ) {
			printf( '<a class="gb-breadcrumb__link" href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		} else {
			printf( '<span class="gb-breadcrumb__current" aria-current="page">%s</span>', esc_html( $item['label'] ) );
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/* -------------------------------------------------------------------------
 * TOC otomatis server-side dari H2/H3
 * ---------------------------------------------------------------------- */

/**
 * Apakah satu elemen pembuka adalah kotak semat/motion/FAQ yang heading
 * di dalamnya bukan struktur artikel (tidak masuk Daftar Isi):
 * pd-embed + kontainer Penjelajah Data (kelas pd-*), wp-block-embed dan
 * pembungkus iframe/embed/motion lain, kotak FAQ/akordeon, TOC plugin,
 * kotak bio penulis, serta script/style/textarea/pre/code/iframe.
 *
 * @param string $tag   Nama tag huruf kecil.
 * @param string $attrs Atribut mentah tag pembuka.
 */
function garuda_mag_is_embed_container( $tag, $attrs ) {
	if ( in_array( $tag, array( 'script', 'style', 'textarea', 'pre', 'code', 'iframe', 'object' ), true ) ) {
		return true;
	}
	$haystack = '';
	if ( preg_match( '/\b(?:class|id)\s*=\s*(["\'])(.*?)\1/is', $attrs, $m ) ) {
		$haystack = ' ' . $m[2] . ' ';
		// class dan id bisa dua-duanya ada; kumpulkan keduanya.
		if ( preg_match_all( '/\b(?:class|id)\s*=\s*(["\'])(.*?)\1/is', $attrs, $all ) ) {
			$haystack = ' ' . implode( ' ', $all[2] ) . ' ';
		}
	}
	if ( '' === trim( $haystack ) ) {
		return false;
	}
	// Token kelas/id: pd-*, *embed*, *motion*, *faq*, akordeon, TOC/bio plugin.
	return (bool) preg_match(
		'/(?:^|[\s_-])(?:pd-|wp-block-embed|sseo-toc|gb-toc|saboxplugin|author-box)|embed|motion|faq|accordion/i',
		$haystack
	);
}

/** Atribut class saja dari atribut mentah (id heading adalah jangkar, bukan kotak). */
function garuda_mag_class_attr( $attrs ) {
	return preg_match( '/\bclass\s*=\s*(["\'])(.*?)\1/is', $attrs, $m ) ? ' class="' . $m[2] . '"' : '';
}

/** Apakah teks H2 membuka seksi FAQ (H3 sesudahnya adalah pertanyaan). */
function garuda_mag_is_faq_heading( $text ) {
	return (bool) preg_match(
		'/\b(?:faq|frequently asked questions?|pertanyaan(?:\s+yang)?\s+(?:sering|umum|populer)|tanya\s+jawab|pertanyaan\s+dan\s+jawaban)\b/i',
		$text
	);
}

/**
 * Beri id pada H2/H3 struktur artikel dan catat daftar isinya.
 * Heading di dalam kotak embed/motion (pd-embed, pembungkus iframe,
 * kontainer Penjelajah Data, kotak semat lain) dan pertanyaan FAQ H3
 * (H3 di bawah H2 FAQ, atau ber-kelas FAQ) TIDAK masuk Daftar Isi dan
 * tidak disentuh. Heading isi artikel normal tetap masuk.
 *
 * Pemindaian bertumpuk (stack) atas tag pembuka/penutup; isi di luar
 * heading yang diubah dibiarkan byte-identik.
 *
 * @param string $content Konten artikel.
 * @return string Konten dengan id heading.
 */
function garuda_mag_add_heading_ids( $content ) {
	// Syaratnya cukup singular: single.php memanggil apply_filters manual
	// sebelum TOC dicetak, di luar loop utama.
	if ( ! is_singular() ) {
		return $content;
	}

	$items         = array();
	$seen          = array();
	$stack         = array(); // Tiap entri: array(tag, is_excluded_container).
	$excluded      = 0;
	$in_faq        = false;
	$void_elements = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr' );

	$pattern = '/<!--.*?-->'
		. '|<h([23])(\s[^>]*)?>(.*?)<\/h\1\s*>'
		. '|<(\/?)([a-zA-Z][a-zA-Z0-9-]*)\b([^>]*)>/is';

	$result = preg_replace_callback(
		$pattern,
		static function ( $matches ) use ( &$items, &$seen, &$stack, &$excluded, &$in_faq, $void_elements ) {
			// Komentar HTML: biarkan, tag di dalamnya tidak diproses.
			if ( 0 === strpos( $matches[0], '<!--' ) ) {
				return $matches[0];
			}

			// Heading H2/H3.
			if ( isset( $matches[1] ) && '' !== $matches[1] ) {
				$level = (int) $matches[1];
				$attrs = isset( $matches[2] ) ? $matches[2] : '';
				$inner = $matches[3];
				$text  = trim( html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) );
				if ( '' === $text || $excluded > 0 ) {
					return $matches[0];
				}
				if ( 2 === $level ) {
					$in_faq = garuda_mag_is_faq_heading( $text )
						|| garuda_mag_is_embed_container( 'h2', garuda_mag_class_attr( $attrs ) ) && (bool) preg_match( '/faq/i', $attrs );
					// H2 FAQ sendiri tetap masuk TOC; H2 di kotak embed
					// sudah tersaring $excluded di atas.
					if ( garuda_mag_is_embed_container( 'h2', garuda_mag_class_attr( $attrs ) ) && ! $in_faq ) {
						return $matches[0];
					}
				} else {
					// H3 pertanyaan FAQ: di bawah H2 FAQ atau ber-kelas FAQ.
					if ( $in_faq || garuda_mag_is_embed_container( 'h3', garuda_mag_class_attr( $attrs ) ) ) {
						return $matches[0];
					}
				}

				if ( preg_match( '/\sid\s*=\s*(["\'])(.*?)\1/i', $attrs, $id_match ) && '' !== $id_match[2] ) {
					$id = $id_match[2];
				} else {
					$base = sanitize_title( $text );
					if ( '' === $base ) {
						$base = 'bagian';
					}
					$id     = $base;
					$suffix = 2;
					while ( isset( $seen[ $id ] ) ) {
						$id = $base . '-' . $suffix;
						$suffix++;
					}
					$attrs .= ' id="' . esc_attr( $id ) . '"';
				}
				$seen[ $id ] = true;
				$items[]     = array(
					'level' => $level,
					'id'    => $id,
					'text'  => $text,
				);
				return '<h' . $level . $attrs . '>' . $inner . '</h' . $level . '>';
			}

			// Tag lain: kelola tumpukan kontainer.
			$is_close = '/' === $matches[4];
			$tag      = strtolower( $matches[5] );
			$attrs    = isset( $matches[6] ) ? $matches[6] : '';
			if ( $is_close ) {
				// Pop sampai tag pasangan ditemukan (toleran markup longgar).
				for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
					if ( $stack[ $i ][0] === $tag ) {
						while ( count( $stack ) > $i ) {
							$popped = array_pop( $stack );
							if ( $popped[1] ) {
								$excluded--;
							}
						}
						break;
					}
				}
				return $matches[0];
			}
			$is_void = in_array( $tag, $void_elements, true )
				|| (bool) preg_match( '/\/\s*$/', $attrs );
			if ( ! $is_void ) {
				$is_excluded_container = garuda_mag_is_embed_container( $tag, $attrs );
				$stack[]               = array( $tag, $is_excluded_container );
				if ( $is_excluded_container ) {
					$excluded++;
				}
			}
			return $matches[0];
		},
		$content
	);

	// Jangan timpa daftar isi artikel utama dengan hasil saringan
	// konten lain (excerpt kartu terkait dsb. yang ikut melewati
	// the_content sesudah isi utama disaring).
	if ( count( $items ) >= 2 || empty( $GLOBALS['garuda_mag_toc_items'] ) ) {
		$GLOBALS['garuda_mag_toc_items'] = $items;
	}
	return null === $result ? $content : $result;
}
add_filter( 'the_content', 'garuda_mag_add_heading_ids', 20 );

/** Daftar isi hasil saringan konten terakhir (untuk template-parts/toc.php). */
function garuda_mag_toc_items() {
	return isset( $GLOBALS['garuda_mag_toc_items'] ) && is_array( $GLOBALS['garuda_mag_toc_items'] )
		? $GLOBALS['garuda_mag_toc_items']
		: array();
}

/* -------------------------------------------------------------------------
 * Menu: walker dengan tombol chevron + fallback daftar mockup
 * ---------------------------------------------------------------------- */

/**
 * Walker menu: menambah tombol chevron untuk item ber-submenu
 * (dipakai JS untuk membuka/tutup submenu di panel mobile).
 */
class Garuda_Blog_Nav_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		// Item News/root disembunyikan CSS di nav desktop saja
		// (.gb-nav .gb-menu-desktop-hide); di panel mobile tetap tampil.
		$gb_url  = trailingslashit( trim( (string) $item->url ) );
		$gb_host = (string) wp_parse_url( $gb_url, PHP_URL_HOST );
		$gb_path = (string) wp_parse_url( $gb_url, PHP_URL_PATH );
		if ( garuda_mag_is_garuda_site()
			&& ( preg_match( '#/category/news/$#', $gb_url )
				|| ( preg_match( '/(^|\.)garuda\.website$/i', $gb_host ) && '/' === $gb_path ) ) ) {
			$item->classes[] = 'gb-menu-desktop-hide';
		}
		parent::start_el( $output, $item, $depth, $args, $id );
		if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$output .= '<button type="button" class="gb-submenu-toggle" aria-expanded="false" aria-label="'
				. esc_attr(
					sprintf(
						/* translators: %s: nama menu. */
						__( 'Buka submenu %s', 'garuda-mag' ),
						$item->title
					)
				)
				. '"><svg class="gb-submenu-toggle__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></button>';
		}
	}
}

/**
 * Daftar menu utama bawaan sesuai mockup, dipakai bila menu "primary"
 * belum diatur di wp-admin. Chevron tampil untuk semua kecuali Website & News.
 *
 * @return array<int,array{label:string,url:string,chevron:bool}>
 */
function garuda_mag_primary_fallback_items() {
	if ( ! garuda_mag_is_garuda_site() ) {
		$items = array( array( __( 'Home', 'garuda-mag' ), '/', false ) );
		foreach ( get_categories( array( 'hide_empty' => true, 'number' => 8 ) ) as $category ) {
			if ( $category->count > 0 && count( $items ) < 5 ) {
				$items[] = array( $category->name, get_category_link( $category->term_id ), false );
			}
		}
		foreach ( get_pages( array( 'number' => 3, 'sort_column' => 'menu_order' ) ) as $page ) {
			$items[] = array( get_the_title( $page ), get_permalink( $page ), false );
		}
		$items = apply_filters( 'garuda_mag_primary_fallback_items', $items );
		return array_map(
			static function ( $item ) {
				return array(
					'label'   => $item[0],
					'url'     => preg_match( '#^https?://#', $item[1] ) ? $item[1] : home_url( $item[1] ),
					'chevron' => ! empty( $item[2] ),
				);
			},
			$items
		);
	}
	$items = array(
		array( 'Home', '/', true ),
		array( 'SEO', '/seo/', true ),
		array( 'Link Building', '/link-building/', true ),
		array( 'Website', '/website/', false ),
		array( 'Bisnis', '/bisnis/', true ),
		array( 'Marketing', '/marketing/', true ),
		array( 'Writing', '/writing/', true ),
		array( 'News', '/news/', false ),
	);
	$items = apply_filters( 'garuda_mag_primary_fallback_items', $items );

	return array_map(
		static function ( $item ) {
			return array(
				'label'   => $item[0],
				'url'     => home_url( $item[1] ),
				'chevron' => ! empty( $item[2] ),
			);
		},
		$items
	);
}

/**
 * Item baris atas header desktop Garuda:
 * News lalu layanan; Home di baris bawah sesudah logo. Baris bawah
 * header adalah logo + Home + kategori utama blog, rapat ke logo.
 * Panel mobile tetap menu utama utuh.
 *
 * @return array<int,array{label:string,url:string}>
 */
function garuda_mag_topbar_items() {
	$news_term = get_term_by( 'slug', 'news', 'category' );
	$items     = array(
		array(
			'label' => __( 'News', 'garuda-mag' ),
			'url'   => $news_term ? get_category_link( $news_term ) : home_url( '/category/news/' ),
		),
		array(
			'label' => __( 'Jasa SEO', 'garuda-mag' ),
			'url'   => 'https://www.garuda.website/jasa-seo/',
		),
		array(
			'label' => __( 'Jasa Backlink', 'garuda-mag' ),
			'url'   => 'https://www.garuda.website/backlink/',
		),
		array(
			'label' => __( 'Jasa Web', 'garuda-mag' ),
			'url'   => 'https://www.garuda.website/jasa-web/',
		),
		array(
			'label' => __( 'Jasa Iklan', 'garuda-mag' ),
			'url'   => 'https://www.garuda.website/jasa-iklan-facebook-ads/',
		),
		array(
			'label' => __( 'Content Writer', 'garuda-mag' ),
			'url'   => 'https://www.garuda.website/content-writer/',
		),
	);
	return apply_filters( 'garuda_mag_topbar_items', $items );
}

/**
 * Baris bawah header desktop Garuda: Home sesudah logo lalu
 * kategori utama blog. News dan tautan root
 * Garuda SEO tidak diulang di sana. Hanya menu desktop
 * (gb-menu-primary); panel mobile tidak disentuh.
 *
 * @param array    $items Item menu terurut.
 * @param stdClass $args  Argumen wp_nav_menu.
 * @return array
 */
function garuda_mag_desktop_menu_categories_only( $items, $args ) {
	if ( empty( $args->menu_id ) || 'gb-menu-primary' !== $args->menu_id || ! garuda_mag_is_garuda_site() ) {
		return $items;
	}
	return array_values(
		array_filter(
			$items,
			static function ( $item ) {
				// Tanpa cek parent: item yatim (parent terhapus) dirender
				// walker sebagai tingkat atas, jadi saring semua kedalaman.
				// Home dipertahankan: ia item pertama baris bawah.
				$url = trailingslashit( trim( (string) $item->url ) );
				// Tautan root www.garuda.website (item "Garuda SEO") bukan kategori.
				$host = (string) wp_parse_url( $url, PHP_URL_HOST );
				$path = (string) wp_parse_url( $url, PHP_URL_PATH );
				if ( preg_match( '/(^|\.)garuda\.website$/i', $host ) && '/' === $path ) {
					return false;
				}
				return ! preg_match( '#/category/news/$#', $url );
			}
		)
	);
}

/**
 * Cetak menu utama (desktop atau panel mobile).
 *
 * @param string $variant 'desktop' | 'mobile'.
 */
function garuda_mag_primary_menu( $variant = 'desktop' ) {
	$is_mobile = 'mobile' === $variant;
	$list_class = $is_mobile ? 'gb-offcanvas__list' : 'gb-nav__list';

	if ( has_nav_menu( 'primary' ) ) {
		$gb_menu_html = wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => $list_class,
				'menu_id'        => $is_mobile ? 'gb-menu-mobile' : 'gb-menu-primary',
				'depth'          => 0, // 0 = semua kedalaman; submenu bertingkat tidak terpotong diam-diam.
				'walker'         => new Garuda_Blog_Nav_Walker(),
				'fallback_cb'    => false,
				'echo'           => false,
			)
		);
		if ( $is_mobile ) {
			// Menu panel adalah salinan server-side menu desktop:
			// buang id item agar tidak ada id duplikat di satu halaman.
			$gb_menu_html = preg_replace( '/\s+id="menu-item-\d+"/', '', (string) $gb_menu_html );
		}
		echo $gb_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup wp_nav_menu.
		return;
	}

	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( garuda_mag_primary_fallback_items() as $item ) {
		$classes = 'menu-item' . ( $item['chevron'] ? ' menu-item-has-children' : '' );
		if ( garuda_mag_is_garuda_site() && 'News' === $item['label'] ) {
			$classes .= ' gb-menu-desktop-hide';
		}
		echo '<li class="' . esc_attr( $classes ) . '">';
		printf( '<a href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		if ( $item['chevron'] ) {
			echo '<span class="gb-submenu-toggle gb-submenu-toggle--decor" aria-hidden="true">'
				. '<svg class="gb-submenu-toggle__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="m6 9 6 6 6-6"/></svg></span>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/* -------------------------------------------------------------------------
 * Artikel terkait se-kategori
 * ---------------------------------------------------------------------- */

/**
 * Token khas judul/slug untuk relevansi related: kata generik artikel
 * statistik/umum (statistik, Indonesia, tahun, data, angka, jumlah,
 * persen, tahun berjalan, dst.) dibuang agar related Statistik tidak
 * sekadar sama-sama "Statistik ... Indonesia 2026", melainkan sama
 * topik klusternya (mis. pengangguran, kemiskinan, pengguna internet).
 *
 * @param string $text Judul atau slug.
 * @return string[] Token khas unik.
 */
function garuda_mag_related_tokens( $text ) {
	$stopwords = array(
		'yang', 'dan', 'untuk', 'dengan', 'agar', 'cara', 'tips', 'panduan',
		'terbaik', 'ampuh', 'penting', 'wajib', 'diketahui', 'perlu', 'diatasi',
		'statistik', 'indonesia', 'tahun', 'data', 'angka', 'jumlah', 'persen',
		'terbaru', 'lengkap', 'daftar', 'fakta', 'tren', 'update', 'terkini',
		'dalam', 'pada', 'dari', 'atau', 'adalah', 'menjadi', 'sebesar',
		'meningkat', 'menurun', 'naik', 'turun', 'capai', 'mencapai', 'sejumlah',
		'the', 'and', 'for', 'with', 'how', 'what', 'best', 'guide',
	);
	$parts  = preg_split( '/[^a-z0-9]+/', strtolower( (string) $text ) );
	$tokens = array();
	foreach ( (array) $parts as $part ) {
		if ( strlen( $part ) < 4 || is_numeric( $part ) || in_array( $part, $stopwords, true ) ) {
			continue;
		}
		$tokens[ $part ] = true;
	}
	return array_keys( $tokens );
}

/**
 * Skor relevansi satu kandidat related. Murni (tanpa query) agar dapat
 * diuji lokal: kategori persis (makin spesifik makin besar), keluarga
 * kategori induk/anak, tag sama, token khas judul/slug sama (frasa dua
 * kata berurutan bonus), dan tautan internal dua arah.
 *
 * @param array $current  current_tokens, current_slug_tokens, cat_ids,
 *                        family_cats, tag_ids, linked_slugs, slug.
 * @param array $candidate title, slug, cat_ids, tag_ids, content.
 * @return int Skor (makin besar makin relevan).
 */
function garuda_mag_related_score( array $current, array $candidate ) {
	$score = 0;
	// Kategori persis: bobot per kategori sama; kandidat yang juga
	// se-subkategori (lebih dari satu kategori sama) naik lebih tinggi.
	$score += 12 * count( array_intersect( $current['cat_ids'], $candidate['cat_ids'] ) );
	// Keluarga kluster (induk/anak kategori saat ini) di luar persis.
	$family_only = array_diff( $current['family_cats'], $current['cat_ids'] );
	$score      += 5 * count( array_intersect( $family_only, $candidate['cat_ids'] ) );
	// Tag sama adalah penanda kluster kuat.
	$score += 9 * count( array_intersect( $current['tag_ids'], $candidate['tag_ids'] ) );
	// Token khas judul sama.
	$candidate_tokens = garuda_mag_related_tokens( $candidate['title'] );
	$shared           = array_intersect( $current['current_tokens'], $candidate_tokens );
	$score           += 6 * count( $shared );
	// Frasa khas dua kata berurutan yang sama di kedua judul: bonus kluster.
	$current_pairs   = array();
	$current_list    = array_values( $current['current_tokens'] );
	for ( $i = 0; $i + 1 < count( $current_list ); $i++ ) {
		$current_pairs[] = $current_list[ $i ] . ' ' . $current_list[ $i + 1 ];
	}
	$candidate_list = array_values( $candidate_tokens );
	for ( $i = 0; $i + 1 < count( $candidate_list ); $i++ ) {
		if ( in_array( $candidate_list[ $i ] . ' ' . $candidate_list[ $i + 1 ], $current_pairs, true ) ) {
			$score += 8;
		}
	}
	// Token slug sama (slug = focus keyword kluster).
	$score += 5 * count( array_intersect(
		$current['current_slug_tokens'],
		garuda_mag_related_tokens( str_replace( '-', ' ', $candidate['slug'] ) )
	) );
	// Tautan internal dua arah: pilar <-> kluster yang memang saling menaut.
	if ( in_array( $candidate['slug'], $current['linked_slugs'], true ) ) {
		$score += 14;
	}
	if ( '' !== $current['slug'] && false !== strpos( $candidate['content'], '/' . $current['slug'] . '/' ) ) {
		$score += 14;
	}
	return $score;
}

/**
 * Pos terkait paling relevan kluster/kategori dengan pos saat ini.
 * Kolam kandidat digabung dari tag sama, kategori sama, dan pencarian
 * token khas judul (agar artikel kluster lama tidak kalah oleh 40 pos
 * kategori terbaru saja, terutama kategori besar seperti Statistik),
 * lalu diperingkat garuda_mag_related_score(). Hasil dihitung SEKALI
 * per pos per permintaan (cache statis) dan dipakai ulang semua seksi;
 * kekurangan diisi pos se-kategori lalu terbaru yang belum tampil.
 *
 * @param int $count Jumlah pos terkait.
 * @return WP_Post[]
 */
function garuda_mag_related_posts( $count = 6 ) {
	static $cache = array();
	$current_id = get_the_ID();
	$cache_key  = $current_id . ':' . $count;
	if ( isset( $cache[ $cache_key ] ) ) {
		return $cache[ $cache_key ];
	}
	// Permintaan lebih kecil sesudah yang lebih besar: pakai irisan cache.
	foreach ( $cache as $key => $cached ) {
		$parts = explode( ':', $key );
		if ( (int) $parts[0] === (int) $current_id && (int) $parts[1] > $count ) {
			return $cache[ $cache_key ] = array_slice( $cached, 0, $count );
		}
	}

	$categories = get_the_category( $current_id );
	$cat_ids    = $categories ? array_map( 'intval', wp_list_pluck( $categories, 'term_id' ) ) : array();
	$tag_ids    = array_map( 'intval', (array) wp_get_post_tags( $current_id, array( 'fields' => 'ids' ) ) );
	$current_post = get_post( $current_id );
	$tokens       = garuda_mag_related_tokens( get_the_title( $current_id ) );

	$family_cats = $cat_ids;
	foreach ( $cat_ids as $cat_id ) {
		$family_cats = array_merge( $family_cats, array_map( 'intval', (array) get_ancestors( $cat_id, 'category' ) ) );
		$children    = get_term_children( $cat_id, 'category' );
		if ( ! is_wp_error( $children ) ) {
			$family_cats = array_merge( $family_cats, array_map( 'intval', (array) $children ) );
		}
	}
	$family_cats = array_values( array_unique( $family_cats ) );

	$linked_slugs = array();
	if ( $current_post && preg_match_all( '#href=["\'][^"\']*/([^/"\']+)/?["\']#', $current_post->post_content, $m ) ) {
		$linked_slugs = $m[1];
	}

	// Kolam kandidat dari tiga jalur, tanpa duplikat, tanpa pos saat ini,
	// tanpa Previous/Next dan pos yang sudah tampil di header.
	$gb_exclude_ids = array_merge( array( $current_id ), garuda_mag_page_used_ids() );
	foreach ( array( get_previous_post(), get_next_post() ) as $gb_nav_post ) {
		if ( $gb_nav_post ) {
			$gb_exclude_ids[] = $gb_nav_post->ID;
		}
	}
	$gb_exclude_ids = array_values( array_unique( array_map( 'intval', $gb_exclude_ids ) ) );
	$pool    = array();
	$queries = array();
	if ( $tag_ids ) {
		$queries[] = array( 'tag__in' => $tag_ids, 'posts_per_page' => 40 );
	}
	if ( $cat_ids ) {
		$queries[] = array( 'category__in' => $cat_ids, 'posts_per_page' => 60 );
	}
	if ( $tokens ) {
		$queries[] = array(
			's'              => implode( ' ', array_slice( $tokens, 0, 4 ) ),
			'posts_per_page' => 40,
		);
	}
	foreach ( $queries as $query_args ) {
		$query = new WP_Query(
			array_merge(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'post__not_in'        => $gb_exclude_ids,
				),
				$query_args
			)
		);
		foreach ( $query->posts as $post ) {
			$pool[ $post->ID ] = $post;
		}
	}

	$current = array(
		'current_tokens'      => $tokens,
		'current_slug_tokens' => $current_post
			? garuda_mag_related_tokens( str_replace( '-', ' ', $current_post->post_name ) )
			: array(),
		'cat_ids'             => $cat_ids,
		'family_cats'         => $family_cats,
		'tag_ids'             => $tag_ids,
		'linked_slugs'        => $linked_slugs,
		'slug'                => $current_post ? $current_post->post_name : '',
	);
	$current_title = strtolower( get_the_title( $current_id ) );
	$scored        = array();
	foreach ( $pool as $post ) {
		if ( strtolower( $post->post_title ) === $current_title ) {
			continue;
		}
		$score = garuda_mag_related_score(
			$current,
			array(
				'title'   => $post->post_title,
				'slug'    => $post->post_name,
				'cat_ids' => array_map( 'intval', (array) wp_get_post_categories( $post->ID ) ),
				'tag_ids' => array_map( 'intval', (array) wp_get_post_tags( $post->ID, array( 'fields' => 'ids' ) ) ),
				'content' => $post->post_content,
			)
		);
		// Hanya kandidat yang benar-benar berhubungan yang masuk peringkat;
		// sisanya biar diisi jalur pengisi di bawah, bukan menyamar relevan.
		if ( $score > 0 ) {
			$scored[] = array( $score, strtotime( $post->post_date ), $post );
		}
	}
	usort(
		$scored,
		static function ( $a, $b ) {
			return $b[0] <=> $a[0] ?: $b[1] <=> $a[1];
		}
	);
	$posts = array_map(
		static function ( $row ) {
			return $row[2];
		},
		array_slice( $scored, 0, $count )
	);
	if ( count( $posts ) < $count ) {
		$used  = array_merge( $gb_exclude_ids, wp_list_pluck( $posts, 'ID' ) );
		$fill_args = $cat_ids ? array( 'category__in' => $cat_ids ) : array();
		$posts = array_merge(
			$posts,
			garuda_mag_fetch_posts( $count - count( $posts ), $used, $fill_args )
		);
	}
	return $cache[ $cache_key ] = array_slice( $posts, 0, $count );
}

/**
 * Ambil pos untuk satu seksi bawah artikel tanpa mengulang pos yang
 * sudah tampil di seksi atasnya (tanpa pengisi pakai-ulang: bila stok
 * kurang, seksi tampil lebih sedikit, bukan dobel).
 *
 * @param int   $count Jumlah pos.
 * @param int[] $used  Id yang sudah tampil (diperbarui fungsi ini).
 * @param array $args  Argumen WP_Query tambahan.
 * @return WP_Post[]
 */
function garuda_mag_bottom_section_posts( $count, array &$used, array $args = array() ) {
	$query = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'posts_per_page'      => $count,
				'post__not_in'        => $used,
			),
			$args
		)
	);
	foreach ( $query->posts as $post ) {
		$used[] = $post->ID;
	}
	return $query->posts;
}

/**
 * Seksi bawah artikel final: sesudah
 * Previous/Next — RELATED POSTS (paling relevan kluster/kategori),
 * RECENT POST (terbaru umum), YOU MIGHT ALSO LIKE (populer, didahulukan
 * se-kategori), EDITOR PICK (tag editor-pick/featured). Tidak ada
 * related kedua; isi antar-seksi tidak dobel sebisa mungkin dan tidak
 * mengulang artikel saat ini. Dihitung sekali (cache statis) dan
 * daftar id terpakai disimpan global agar sidebar tidak mengulang.
 *
 * @return array{related:WP_Post[],recent:WP_Post[],also:WP_Post[],editor:WP_Post[]}
 */
function garuda_mag_article_bottom_sections() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}
	$current_id = get_the_ID();
	// Previous/Next + header sudah tampil: jangan diulang seksi bawah.
	$used = array_merge( array( $current_id ), garuda_mag_page_used_ids() );
	foreach ( array( get_previous_post(), get_next_post() ) as $gb_nav_post ) {
		if ( $gb_nav_post ) {
			$used[] = $gb_nav_post->ID;
		}
	}
	$used = array_values( array_unique( array_map( 'intval', $used ) ) );

	$related = garuda_mag_related_posts( 6 );
	foreach ( $related as $post ) {
		$used[] = $post->ID;
	}

	$recent = garuda_mag_bottom_section_posts( 6, $used, array( 'orderby' => 'date', 'order' => 'DESC' ) );

	// You Might Also Like: populer (komentar terbanyak), se-kategori dulu.
	$also      = array();
	$cat_ids   = array_map( 'intval', (array) wp_get_post_categories( $current_id ) );
	if ( $cat_ids ) {
		$also = garuda_mag_bottom_section_posts(
			3,
			$used,
			array( 'category__in' => $cat_ids, 'orderby' => 'comment_count', 'order' => 'DESC' )
		);
	}
	if ( count( $also ) < 3 ) {
		$also = array_merge(
			$also,
			garuda_mag_bottom_section_posts(
				3 - count( $also ),
				$used,
				array( 'orderby' => 'comment_count', 'order' => 'DESC' )
			)
		);
	}

	// Editor Pick: tag editor-pick, lalu featured, lalu pos lengket,
	// terakhir terbaru — semuanya tanpa mengulang seksi di atasnya.
	$editor = array();
	foreach ( array( 'editor-pick', 'featured' ) as $tag_slug ) {
		if ( count( $editor ) >= 3 ) {
			break;
		}
		if ( get_term_by( 'slug', $tag_slug, 'post_tag' ) ) {
			$editor = array_merge(
				$editor,
				garuda_mag_bottom_section_posts( 3 - count( $editor ), $used, array( 'tag' => $tag_slug ) )
			);
		}
	}
	if ( count( $editor ) < 3 ) {
		$sticky = array_values( array_diff( array_map( 'intval', (array) get_option( 'sticky_posts' ) ), $used ) );
		if ( $sticky ) {
			$editor = array_merge(
				$editor,
				garuda_mag_bottom_section_posts(
					3 - count( $editor ),
					$used,
					array( 'post__in' => $sticky, 'ignore_sticky_posts' => false )
				)
			);
		}
	}
	if ( count( $editor ) < 3 ) {
		$editor = array_merge(
			$editor,
			garuda_mag_bottom_section_posts( 3 - count( $editor ), $used, array( 'orderby' => 'date', 'order' => 'DESC' ) )
		);
	}

	$GLOBALS['garuda_mag_bottom_used'] = $used;
	$sections = array(
		'related' => $related,
		'recent'  => $recent,
		'also'    => $also,
		'editor'  => $editor,
	);
	return $sections;
}

/**
 * Recommended for You lebar penuh di single post (pola Garuda Mag): sesudah Editor Pick, sebelum footer. Isi
 * rekomendasi relevan se-kategori (populer dulu, lalu terbaru),
 * tanpa mengulang artikel saat ini, seksi bawah artikel, maupun
 * sidebar — tanpa pengisi pakai-ulang.
 *
 * @param int $count Jumlah kartu.
 * @return WP_Post[]
 */
function garuda_mag_recommended_for_you_posts( $count = 9 ) {
	$used = array( get_the_ID() );
	$used = array_merge( $used, garuda_mag_page_used_ids() );
	foreach ( array( 'garuda_mag_bottom_used', 'garuda_mag_sidebar_used' ) as $global_key ) {
		if ( isset( $GLOBALS[ $global_key ] ) && is_array( $GLOBALS[ $global_key ] ) ) {
			$used = array_merge( $used, array_map( 'intval', $GLOBALS[ $global_key ] ) );
		}
	}
	$used    = array_values( array_unique( $used ) );
	$cat_ids = array_map( 'intval', (array) wp_get_post_categories( get_the_ID() ) );
	// Relevansi kluster dulu: kolam related berskor, saring yang sudah tampil.
	$posts = array();
	foreach ( garuda_mag_related_posts( 36 ) as $candidate ) {
		if ( in_array( $candidate->ID, $used, true ) ) {
			continue;
		}
		$posts[] = $candidate;
		$used[]  = $candidate->ID;
		if ( count( $posts ) >= $count ) {
			break;
		}
	}
	if ( count( $posts ) < $count && $cat_ids ) {
		$posts = array_merge(
			$posts,
			garuda_mag_bottom_section_posts(
				$count - count( $posts ),
				$used,
				array( 'category__in' => $cat_ids, 'orderby' => 'comment_count', 'order' => 'DESC' )
			)
		);
	}
	if ( count( $posts ) < $count && $cat_ids ) {
		$posts = array_merge(
			$posts,
			garuda_mag_bottom_section_posts(
				$count - count( $posts ),
				$used,
				array( 'category__in' => $cat_ids, 'orderby' => 'date', 'order' => 'DESC' )
			)
		);
	}
	if ( count( $posts ) < $count ) {
		$posts = array_merge(
			$posts,
			garuda_mag_bottom_section_posts(
				$count - count( $posts ),
				$used,
				array( 'orderby' => 'date', 'order' => 'DESC' )
			)
		);
	}
	return $posts;
}

/** Nilai atribut HTML mentah (string kosong bila tidak ada). */
function garuda_mag_html_attr( $attrs, $name ) {
	return preg_match( '/\b' . preg_quote( $name, '/' ) . '\s*=\s*(["\'])(.*?)\1/is', $attrs, $m )
		? trim( $m[2] ) : '';
}

/** Nilai properti CSS dari atribut style mentah (string kosong bila tidak ada). */
function garuda_mag_style_prop( $style, $prop ) {
	return preg_match( '/(?:^|;)\s*' . preg_quote( $prop, '/' ) . '\s*:\s*([^;]+)/i', $style, $m )
		? trim( $m[1] ) : '';
}

/** Angka piksel dari nilai dimensi ("720", "720px") atau 0 bila bukan piksel. */
function garuda_mag_dimension_px( $value ) {
	return preg_match( '/^(\d+(?:\.\d+)?)(?:px)?$/i', trim( (string) $value ), $m )
		? (float) $m[1] : 0.0;
}

/** Tambah kelas + deklarasi style penutup (menang atas deklarasi lama se-atribut). */
function garuda_mag_annotate_tag( $tag, $attrs, $class, $style_append = '' ) {
	if ( preg_match( '/\bclass\s*=\s*(["\'])(.*?)\1/is', $attrs, $m ) ) {
		if ( false === strpos( ' ' . $m[2] . ' ', ' ' . $class . ' ' ) ) {
			$attrs = preg_replace(
				'/\bclass\s*=\s*(["\'])(.*?)\1/is',
				'class=$1$2 ' . $class . '$1',
				$attrs,
				1
			);
		}
	} else {
		$attrs .= ' class="' . $class . '"';
	}
	if ( '' !== $style_append ) {
		if ( preg_match( '/\bstyle\s*=\s*(["\'])(.*?)\1/is', $attrs, $m ) ) {
			$separator = '' === trim( $m[2] ) || ';' === substr( trim( $m[2] ), -1 ) ? '' : ';';
			$attrs     = preg_replace(
				'/\bstyle\s*=\s*(["\'])(.*?)\1/is',
				'style=$1$2' . $separator . $style_append . '$1',
				$attrs,
				1
			);
		} else {
			$attrs .= ' style="' . $style_append . '"';
		}
	}
	return '<' . $tag . $attrs . '>';
}

/**
 * Iframe/video semat responsif tanpa memaksa rasio 16/9:
 * - aspect-ratio inline pada iframe/wrapper dihormati apa adanya;
 * - width+height (atribut atau inline piksel) menjadi aspect-ratio asli
 *   + max-width lebar asli, lebar mengikuti kolom (HP tidak terpotong,
 *   desktop tidak melebar melewati ukuran asli);
 * - tinggi tetap saja (motion Penjelajah Data width 100% + height
 *   tertentu) dipertahankan tingginya, aspect-ratio dimatikan;
 * - iframe di dalam pembungkus embed (wp-block-embed__wrapper / wrapper
 *   ber-aspect-ratio/tinggi inline) mengikuti pembungkusnya;
 * - tanpa rasio/tinggi jelas: fallback responsif aman 16/9 (CSS).
 * Isi tersimpan tidak diubah; hanya keluaran the_content yang dianotasi
 * kelas gb-embed--* + style penutup. Idempoten (kelas gb-embed--* yang
 * sudah ada tidak dianotasi ulang).
 */
function garuda_mag_responsive_embeds( $content ) {
	if ( false === stripos( $content, '<iframe' ) && false === stripos( $content, '<video' ) ) {
		return $content;
	}
	$stack                = array(); // array(tag, 'wp'|'generic'|'')
	$wp_wrapper_depth     = 0;
	$generic_wrapper_depth = 0;
	$void_elements = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr' );

	$result = preg_replace_callback(
		'/<!--.*?-->|<(\/?)([a-zA-Z][a-zA-Z0-9-]*)\b([^>]*)>/is',
		static function ( $matches ) use ( &$stack, &$wp_wrapper_depth, &$generic_wrapper_depth, $void_elements ) {
			if ( 0 === strpos( $matches[0], '<!--' ) ) {
				return $matches[0];
			}
			$is_close = '/' === $matches[1];
			$tag      = strtolower( $matches[2] );
			$attrs    = isset( $matches[3] ) ? $matches[3] : '';

			if ( $is_close ) {
				for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
					if ( $stack[ $i ][0] === $tag ) {
						while ( count( $stack ) > $i ) {
							$popped = array_pop( $stack );
							if ( 'wp' === $popped[1] ) {
								$wp_wrapper_depth--;
							} elseif ( 'generic' === $popped[1] ) {
								$generic_wrapper_depth--;
							}
						}
						break;
					}
				}
				return $matches[0];
			}

			$class_attr = garuda_mag_html_attr( $attrs, 'class' );
			$style_attr = garuda_mag_html_attr( $attrs, 'style' );
			$is_void    = in_array( $tag, $void_elements, true )
				|| (bool) preg_match( '/\/\s*$/', $attrs );

			// Pembungkus embed: hormati aspect-ratio/tinggi/padding inline-nya.
			$is_wrapper = (bool) preg_match( '/(?:^|\s)(?:wp-block-embed__wrapper|embed-responsive|responsive-embed)(?:\s|$)/', $class_attr );
			$output     = $matches[0];
			if ( $is_wrapper
				&& ( '' !== garuda_mag_style_prop( $style_attr, 'aspect-ratio' )
					|| '' !== garuda_mag_style_prop( $style_attr, 'height' )
					|| '' !== garuda_mag_style_prop( $style_attr, 'padding-top' ) )
				&& false === strpos( $class_attr, 'gb-embed-wrapper--keep' ) ) {
				$output = garuda_mag_annotate_tag( $tag, $attrs, 'gb-embed-wrapper--keep' );
			}
			if ( ! $is_void && ! in_array( $tag, array( 'iframe', 'video' ), true ) ) {
				// Wrapper generik hanya dianggap mengatur ukuran bila ia
				// sendiri ber-rasio/tinggi/padding inline; kontainer motion
				// (pd-*) tanpa ukuran inline tidak boleh menelan anotasi
				// rasio iframe di dalamnya.
				$generic_wrapper = in_array( $tag, array( 'div', 'figure', 'section' ), true )
					&& ( '' !== garuda_mag_style_prop( $style_attr, 'aspect-ratio' )
						|| '' !== garuda_mag_style_prop( $style_attr, 'height' )
						|| '' !== garuda_mag_style_prop( $style_attr, 'padding-top' ) );
				$wrapper_type = $is_wrapper ? 'wp' : ( $generic_wrapper ? 'generic' : '' );
				$stack[]      = array( $tag, $wrapper_type );
				if ( 'wp' === $wrapper_type ) {
					$wp_wrapper_depth++;
				} elseif ( 'generic' === $wrapper_type ) {
					$generic_wrapper_depth++;
				}
				return $output;
			}
			if ( ! in_array( $tag, array( 'iframe', 'video' ), true ) ) {
				return $output;
			}

			// Iframe/video di dalam pembungkus embed WordPress mengikuti
			// pembungkusnya; di wrapper generik hanya bila iframe memang
			// mengisi wrapper (absolute / height 100%).
			$fills_wrapper = 'absolute' === strtolower( garuda_mag_style_prop( $style_attr, 'position' ) )
				|| '100%' === garuda_mag_style_prop( $style_attr, 'height' );
			if ( $wp_wrapper_depth > 0
				|| ( $generic_wrapper_depth > 0 && $fills_wrapper )
				|| false !== strpos( $class_attr, 'gb-embed--' ) ) {
				return $matches[0];
			}
			$inline_ratio  = garuda_mag_style_prop( $style_attr, 'aspect-ratio' );
			$inline_width  = garuda_mag_dimension_px( garuda_mag_style_prop( $style_attr, 'width' ) );
			$inline_height = garuda_mag_style_prop( $style_attr, 'height' );
			$inline_h_px   = garuda_mag_dimension_px( $inline_height );
			$attr_width    = garuda_mag_dimension_px( garuda_mag_html_attr( $attrs, 'width' ) );
			$attr_height   = garuda_mag_dimension_px( garuda_mag_html_attr( $attrs, 'height' ) );
			$width         = $inline_width > 0 ? $inline_width : $attr_width;
			$height        = $inline_h_px > 0 ? $inline_h_px : $attr_height;
			$fmt           = static function ( $number ) {
				return rtrim( rtrim( number_format( $number, 2, '.', '' ), '0' ), '.' );
			};

			if ( '' !== $inline_ratio ) {
				return garuda_mag_annotate_tag( $tag, $attrs, 'gb-embed--ratio' );
			}
			if ( $width > 0 && $height > 0 ) {
				return garuda_mag_annotate_tag(
					$tag,
					$attrs,
					'gb-embed--ratio',
					'width:100%;height:auto;max-width:' . $fmt( $width ) . 'px;aspect-ratio:'
						. $fmt( $width ) . '/' . $fmt( $height )
				);
			}
			if ( '' !== $inline_height && 'auto' !== strtolower( $inline_height ) ) {
				// Tinggi asli (px/vh/%) dipertahankan; lebar mengikuti kolom.
				return garuda_mag_annotate_tag(
					$tag,
					$attrs,
					'gb-embed--fixed-height',
					'width:100%;aspect-ratio:auto'
				);
			}
			if ( $attr_height > 0 ) {
				return garuda_mag_annotate_tag(
					$tag,
					$attrs,
					'gb-embed--fixed-height',
					'width:100%;height:' . $fmt( $attr_height ) . 'px;aspect-ratio:auto'
				);
			}
			if ( $width > 0 ) {
				return garuda_mag_annotate_tag(
					$tag,
					$attrs,
					'gb-embed--fallback',
					'width:100%;height:auto;max-width:' . $fmt( $width ) . 'px'
				);
			}
			return garuda_mag_annotate_tag( $tag, $attrs, 'gb-embed--fallback' );
		},
		$content
	);
	return null === $result ? $content : $result;
}
add_filter( 'the_content', 'garuda_mag_responsive_embeds', 30 );

/**
 * Gambar isi artikel: lengkapi width/height, loading lazy, decoding
 * async, dan srcset/sizes dari lampiran WordPress (kelas wp-image-{id})
 * agar tidak eager tanpa dimensi (risiko CLS + unduhan varian besar).
 * Isi tersimpan tidak diubah. Gambar dengan gaya ukuran inline,
 * fetchpriority high, atau di dalam embed/motion tidak disentuh.
 */
function garuda_mag_content_images( $content ) {
	if ( false === stripos( $content, '<img' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<img\b([^>]*)>#is',
		static function ( $m ) {
			$attrs = rtrim( $m[1] );
			if ( '/' === substr( $attrs, -1 ) ) {
				$attrs = rtrim( substr( $attrs, 0, -1 ) );
			}
			$class = garuda_mag_html_attr( $attrs, 'class' );
			$style = garuda_mag_html_attr( $attrs, 'style' );
			if ( preg_match( '/\bfetchpriority\s*=\s*["\']high["\']/i', $attrs )
				|| preg_match( '/(?:^|\s)(?:pd-|gb-embed|wp-block-embed)/', $class )
				|| '' !== garuda_mag_style_prop( $style, 'width' )
				|| '' !== garuda_mag_style_prop( $style, 'height' ) ) {
				return $m[0];
			}
			$add = '';
			$attachment_id = 0;
			if ( preg_match( '/(?:^|\s)wp-image-(\d+)(?:\s|$)/', $class, $id_match ) ) {
				$attachment_id = (int) $id_match[1];
			} else {
				$src_url = garuda_mag_html_attr( $attrs, 'src' );
				if ( $src_url && false !== strpos( $src_url, '/wp-content/uploads/' ) ) {
					$attachment_id = (int) attachment_url_to_postid( $src_url );
				}
			}
			if ( $attachment_id ) {
				$meta = wp_get_attachment_metadata( $attachment_id );
				if ( is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
					if ( ! preg_match( '/\bwidth\s*=/i', $attrs ) ) {
						$add .= ' width="' . (int) $meta['width'] . '"';
					}
					if ( ! preg_match( '/\bheight\s*=/i', $attrs ) ) {
						$add .= ' height="' . (int) $meta['height'] . '"';
					}
				}
				if ( ! preg_match( '/\bsrcset\s*=/i', $attrs ) ) {
					$srcset = wp_get_attachment_image_srcset( $attachment_id, 'large' );
					if ( $srcset ) {
						$wide = (bool) preg_match( '/(?:^|\s)align(?:full|wide)(?:\s|$)/', $class );
						$sizes = $wide
							? '(max-width: 900px) 100vw, 1400px'
							: '(max-width: 768px) calc(100vw - 48px), 720px';
						$add .= ' srcset="' . esc_attr( $srcset ) . '"';
						if ( ! preg_match( '/\bsizes\s*=/i', $attrs ) ) {
							$add .= ' sizes="' . esc_attr( $sizes ) . '"';
						}
					}
				}
			}
			if ( ! preg_match( '/\bloading\s*=/i', $attrs ) ) {
				$add .= ' loading="lazy"';
			}
			if ( ! preg_match( '/\bdecoding\s*=/i', $attrs ) ) {
				$add .= ' decoding="async"';
			}
			return '' === $add ? $m[0] : '<img' . $attrs . $add . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'garuda_mag_content_images', 25 );

/**
 * Satu Daftar Isi saja: TOC otomatis tema yang tampil.
 * Nav Table of Contents dari plugin SEO (sseo-toc) dibuang dari keluaran
 * isi artikel di server, tanpa mengubah isi tersimpan. Rollback: hapus
 * filter ini (dan aturan CSS .sseo-toc) lalu aktifkan lagi fitur plugin.
 */
function garuda_mag_strip_plugin_toc( $content ) {
	return preg_replace( '#<nav class="sseo-toc">.*?</nav>#s', '', $content );
}
add_filter( 'the_content', 'garuda_mag_strip_plugin_toc', 999 );

/**
 * Label aksesibel textarea kotak semat readonly di isi artikel:
 * PageSpeed menandai "Form elements do not have associated labels"
 * untuk kotak semat infografik (tombol "Salin kode semat") maupun
 * div.pd-embed. Tema menambahkan aria-label pada keluaran isi, tanpa
 * mengubah isi tersimpan maupun fungsi salin. Textarea yang sudah
 * berlabel (aria-label/aria-labelledby/label for=id) tidak disentuh.
 */
function garuda_mag_label_embed_textarea( $content ) {
	if ( false === stripos( $content, '<textarea' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<textarea\b([^>]*)>#is',
		static function ( $m ) use ( $content ) {
			$attrs = $m[1];
			if ( ! preg_match( '/\breadonly\b/i', $attrs ) ) {
				return $m[0];
			}
			if ( preg_match( '/\baria-label(ledby)?\s*=/i', $attrs ) ) {
				return $m[0];
			}
			if ( preg_match( '/\bid\s*=\s*["\']([^"\']+)["\']/i', $attrs, $id_match )
				&& preg_match( '/<label\b[^>]*\bfor\s*=\s*["\']' . preg_quote( $id_match[1], '/' ) . '["\']/i', $content ) ) {
				return $m[0];
			}
			return '<textarea aria-label="' . esc_attr__( 'Kode semat artikel', 'garuda-mag' ) . '"' . $attrs . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'garuda_mag_label_embed_textarea', 1000 );

/**
 * Kotak bio penulis (plugin Simple Author Box, .saboxplugin-wrap) dicabut
 * dari akhir isi artikel agar single.php dapat mencetaknya di bawah tombol
 * Tambah Komentar (template-parts/article-bottom.php), sebelum formulir
 * komentar. Isi tersimpan tidak diubah; bila markup plugin berubah dan
 * ekstraksi gagal, isi dikembalikan utuh dan main.js memindahkan nodenya.
 *
 * @param string $content Isi artikel tersaring the_content (diubah di tempat).
 * @return string HTML kotak bio, atau string kosong bila tidak ada.
 */
function garuda_mag_extract_author_box( &$content ) {
	$start = stripos( $content, '<div class="saboxplugin-wrap"' );
	if ( false === $start ) {
		return '';
	}
	// Pindai penyeimbang <div>/</div> dari awal kotak bio.
	$depth = 0;
	$pos   = $start;
	$len   = strlen( $content );
	while ( $pos < $len ) {
		$open  = stripos( $content, '<div', $pos );
		$close = stripos( $content, '</div>', $pos );
		if ( false === $close ) {
			return '';
		}
		if ( false !== $open && $open < $close ) {
			++$depth;
			$pos = $open + 4;
		} else {
			--$depth;
			$pos = $close + 6;
			if ( 0 === $depth ) {
				$box     = substr( $content, $start, $pos - $start );
				$content = substr( $content, 0, $start ) . substr( $content, $pos );
				return $box;
			}
		}
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Kualitas gambar kartu q75 (Garuda Mag 1.0.40): hanya turunan ukuran tema garuda-card/compact/hero
 * yang dibuat ulang pada kualitas 75. Gambar asli/unggulan dan
 * ukuran isi (medium/large/content) TIDAK disentuh. Filter kualitas
 * WordPress tidak menerima nama ukuran, jadi filter dipasang hanya
 * sesaat selama pembuatan turunan kartu lalu dilepas lagi.
 * ---------------------------------------------------------------------- */

function garuda_mag_card_quality() {
	return 75;
}

function garuda_mag_make_card_size( $file, $size_name, $sizes ) {
	if ( empty( $sizes[ $size_name ] ) ) {
		return false;
	}
	$size = $sizes[ $size_name ];
	add_filter( 'jpeg_quality', 'garuda_mag_card_quality', 99 );
	add_filter( 'wp_editor_set_quality', 'garuda_mag_card_quality', 99 );
	$result = image_make_intermediate_size(
		$file,
		(int) $size['width'],
		(int) $size['height'],
		! empty( $size['crop'] )
	);
	remove_filter( 'jpeg_quality', 'garuda_mag_card_quality', 99 );
	remove_filter( 'wp_editor_set_quality', 'garuda_mag_card_quality', 99 );
	return $result;
}

/**
 * Unggahan baru: turunan kartu yang dibuat WordPress pada kualitas
 * bawaan dibuat ulang q75; ukuran lain dan berkas asli tetap utuh.
 */
function garuda_mag_card_quality_on_upload( $metadata, $attachment_id ) {
	if ( ! is_array( $metadata ) || empty( $metadata['sizes'] ) || ! is_array( $metadata['sizes'] ) ) {
		return $metadata;
	}
	$wanted = array( 'garuda-card', 'garuda-compact', 'garuda-hero' );
	$has    = false;
	foreach ( $wanted as $size_name ) {
		if ( ! empty( $metadata['sizes'][ $size_name ]['file'] ) ) {
			$has = true;
			break;
		}
	}
	if ( ! $has ) {
		return $metadata;
	}
	$file = get_attached_file( $attachment_id );
	if ( ! $file || ! file_exists( $file ) ) {
		return $metadata;
	}
	$sizes = wp_get_registered_image_subsizes();
	foreach ( $wanted as $size_name ) {
		if ( empty( $metadata['sizes'][ $size_name ]['file'] ) ) {
			continue;
		}
		$result = garuda_mag_make_card_size( $file, $size_name, $sizes );
		if ( $result && ! empty( $result['file'] ) ) {
			$metadata['sizes'][ $size_name ] = $result;
		}
	}
	return $metadata;
}
add_filter( 'wp_generate_attachment_metadata', 'garuda_mag_card_quality_on_upload', 20, 2 );

/**
 * Kategori dua seksi sidebar kanan bernomor: pengaturan per situs,
 * tidak dikunci di tema. Bawaan:
 * news,algoritma. Situs menyesuaikan lewat Customizer
 * (Garuda Mag > Sidebar Kanan) atau opsi REST
 * garuda_random_right_categories, mis. berita,statistik.
 */
function garuda_mag_sanitize_category_slugs( $value ) {
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) $value ) ) );
	return implode( ',', array_unique( $slugs ) );
}

function garuda_mag_register_random_right_setting() {
	register_setting(
		'general',
		'garuda_random_right_categories',
		array(
			'type'              => 'string',
			'default'           => 'news,algoritma',
			'sanitize_callback' => 'garuda_mag_sanitize_category_slugs',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'garuda_mag_register_random_right_setting' );

function garuda_mag_random_right_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'garuda_sidebar_kanan',
		array(
			'title'       => __( 'Garuda Mag: Sidebar Kanan', 'garuda-mag' ),
			'description' => __( 'Dua kategori seksi sidebar kanan beranda (tab pilihan), per situs.', 'garuda-mag' ),
			'priority'    => 160,
		)
	);
	$wp_customize->add_setting(
		'garuda_random_right_categories',
		array(
			'type'              => 'option',
			'default'           => 'news,algoritma',
			'sanitize_callback' => 'garuda_mag_sanitize_category_slugs',
			'capability'        => 'edit_theme_options',
		)
	);
	$wp_customize->add_control(
		'garuda_random_right_categories',
		array(
			'section'     => 'garuda_sidebar_kanan',
			'label'       => __( 'Slug kategori sidebar kanan (pisah koma, dua pertama jadi tab)', 'garuda-mag' ),
			'description' => __( 'Contoh: news,algoritma.', 'garuda-mag' ),
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'garuda_mag_random_right_customizer' );

/** Daftar slug kategori seksi sidebar kanan situs ini. */
function garuda_mag_random_right_category_slugs() {
	$value = garuda_mag_sanitize_category_slugs( get_option( 'garuda_random_right_categories', 'news,algoritma' ) );
	if ( '' === $value ) {
		$value = 'news,algoritma';
	}
	return explode( ',', $value );
}

/* Seksi Top of the Week: bila markup daftar bernomor belum membawa
   thumbnail, sisipkan thumbnail artikelnya agar baris tetap seimbang. */
add_action('template_redirect', function () {
    if (is_admin() || (!is_front_page() && !is_home())) {
        return;
    }
    ob_start(function ($html) {
        if (strpos($html, 'gb-section--top-week') === false || strpos($html, 'class="gb-top-week__media"') !== false) {
            return $html;
        }
        $pattern = '/(<li class="gb-numbered-list__item">\s*)(<span class="gb-numbered-list__number"[^>]*>\d+<\/span>)((?:(?!<\/li>).)*?<a class="gb-numbered-list__title-link" href="([^"]+)">)/s';
        return preg_replace_callback($pattern, function ($m) {
            $url = html_entity_decode($m[4], ENT_QUOTES, 'UTF-8');
            $post_id = url_to_postid($url);
            if (!$post_id || !has_post_thumbnail($post_id)) {
                return $m[0];
            }
            $thumb_id = get_post_thumbnail_id($post_id);
            $src = wp_get_attachment_image_url($thumb_id, 'full');
            if (!$src) {
                return $m[0];
            }
            $alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
            $img = '<img src="' . esc_url($src) . '" class="gb-top-week__img wp-post-image" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async" />';
            $media = '<a class="gb-top-week__media" href="' . esc_url($url) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>';
            return $m[1] . $media . $m[2] . $m[3];
        }, $html);
    });
}, 99);

// Komentar ramping: avatar inisial CSS tanpa
// Gravatar, markup ringkas, tautan komentar nofollow ugc.
function garuda_mag_slim_comment( $comment, $args, $depth ) {
	$author = get_comment_author( $comment );
	$initial = function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( trim( $author ), 0, 1 ) ) : strtoupper( substr( trim( $author ), 0, 1 ) );
	$url = get_comment_author_url( $comment );
	?>
	<li <?php comment_class( 'gb-c', $comment ); ?> id="comment-<?php comment_ID(); ?>">
		<span class="gb-c__ava" aria-hidden="true"><?php echo esc_html( $initial ); ?></span>
		<div class="gb-c__body">
			<p class="gb-c__meta">
				<?php if ( $url ) : ?>
					<a class="gb-c__author" href="<?php echo esc_url( $url ); ?>" rel="nofollow ugc"><?php echo esc_html( $author ); ?></a>
				<?php else : ?>
					<span class="gb-c__author"><?php echo esc_html( $author ); ?></span>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_comment_date( 'c', $comment ) ); ?>"><?php echo esc_html( get_comment_date( '', $comment ) ); ?></time>
			</p>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="gb-c__held"><?php esc_html_e( 'Komentar menunggu moderasi.', 'garuda-mag' ); ?></p>
			<?php endif; ?>
			<div class="gb-c__text"><?php comment_text( $comment ); ?></div>
			<?php
			comment_reply_link( array_merge( $args, array(
				'depth'     => $depth,
				'max_depth' => $args['max_depth'],
				'before'    => '<p class="gb-c__reply">',
				'after'     => '</p>',
			) ), $comment );
			?>
		</div>
	<?php
}
add_filter( 'comment_text', function ( $text ) {
	return preg_replace_callback( '/<a\b([^>]*?)>/i', function ( $m ) {
		if ( preg_match( '/\brel\s*=/i', $m[1] ) ) {
			return '<a' . preg_replace( '/\brel\s*=\s*(["\'])(.*?)\1/i', 'rel="$2 nofollow ugc"', $m[1] ) . '>';
		}
		return '<a' . $m[1] . ' rel="nofollow ugc">';
	}, $text );
} );
