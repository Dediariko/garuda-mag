<?php
/**
 * Sidebar arsip (kategori/tag/penulis/tanggal): pencarian, kategori
 * terpopuler, artikel paling banyak dibahas, topik populer, widget
 * wp-admin bila diatur, lalu kotak layanan lengket (sticky) di akhir
 * agar kolom kanan tidak kosong panjang saat daftar kartu di-scroll.
 * Artikel populer tidak mengulang kartu yang tampil di grid arsip.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_archive_used = isset( $args['exclude'] ) && is_array( $args['exclude'] )
	? array_values( array_unique( array_map( 'intval', $args['exclude'] ) ) )
	: array();
$gb_archive_used = array_values( array_unique( array_merge( $gb_archive_used, garuda_mag_page_used_ids() ) ) );

// Paling banyak dibahas: urut jumlah komentar, tanpa duplikat grid.
$gb_archive_popular = garuda_mag_fetch_posts(
	5,
	$gb_archive_used,
	array(
		'orderby' => 'comment_count',
		'order'   => 'DESC',
	)
);

$gb_archive_categories = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 7,
	)
);
$gb_archive_current_cat = is_category() ? (int) get_queried_object_id() : 0;

$gb_archive_tags = get_tags(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
	)
);
?>
<aside class="gb-sidebar gb-archive-side" aria-label="<?php esc_attr_e( 'Sidebar arsip', 'garuda-mag' ); ?>">

	<section class="gb-widget gb-widget--archive-search">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Cari Artikel', 'garuda-mag' ); ?></h2>
		<?php get_search_form( array( 'gb_variant' => 'archive' ) ); ?>
	</section>

	<?php if ( ! empty( $gb_archive_categories ) ) : ?>
	<section class="gb-widget gb-widget--archive-categories">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Kategori', 'garuda-mag' ); ?></h2>
		<ul class="gb-archive-side__cats">
			<?php foreach ( $gb_archive_categories as $gb_category ) : ?>
			<li>
				<a href="<?php echo esc_url( get_category_link( $gb_category->term_id ) ); ?>"<?php echo (int) $gb_category->term_id === $gb_archive_current_cat ? ' class="is-current" aria-current="page"' : ''; ?>>
					<span><?php echo esc_html( $gb_category->name ); ?></span>
					<span class="gb-archive-side__count"><?php echo esc_html( number_format_i18n( $gb_category->count ) ); ?></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $gb_archive_popular ) ) : ?>
	<section class="gb-widget gb-widget--archive-popular">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Paling Banyak Dibahas', 'garuda-mag' ); ?></h2>
		<ol class="gb-side-list gb-archive-side__list">
			<?php foreach ( $gb_archive_popular as $gb_index => $gb_post ) : ?>
			<li class="gb-side-list__item">
				<a class="gb-side-list__media" href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>" tabindex="-1" aria-label="<?php echo esc_attr( get_the_title( $gb_post ) ); ?>">
					<?php
					$GLOBALS['post'] = $gb_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
					setup_postdata( $gb_post );
					garuda_mag_thumbnail( 'garuda-compact', array( 'sizes' => '84px' ) );
					wp_reset_postdata();
					?>
					<span class="gb-side-list__number" aria-hidden="true"><?php echo esc_html( $gb_index + 1 ); ?></span>
				</a>
				<div class="gb-side-list__body">
					<h3 class="gb-side-list__title"><a href="<?php echo esc_url( get_permalink( $gb_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_post ) ); ?></a></h3>
					<div class="gb-side-list__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c', $gb_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $gb_post->ID ) ); ?></time>
						<?php if ( (int) $gb_post->comment_count > 0 ) : ?>
						<span class="gb-archive-side__comments"><?php echo garuda_mag_comment_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis tema. ?><?php echo esc_html( number_format_i18n( $gb_post->comment_count ) ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $gb_archive_tags ) ) : ?>
	<section class="gb-widget gb-widget--archive-tags">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Topik Populer', 'garuda-mag' ); ?></h2>
		<ul class="gb-archive-side__tags">
			<?php foreach ( $gb_archive_tags as $gb_tag ) : ?>
			<li><a href="<?php echo esc_url( get_tag_link( $gb_tag->term_id ) ); ?>"><?php echo esc_html( $gb_tag->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>

	<?php if ( garuda_mag_is_garuda_site() ) : ?>
	<div class="gb-archive-side__sticky">
		<section class="gb-archive-side__cta">
			<p class="gb-archive-side__cta-kicker"><?php esc_html_e( 'Garuda Website', 'garuda-mag' ); ?></p>
			<h2 class="gb-archive-side__cta-title"><?php esc_html_e( 'Butuh bantuan SEO?', 'garuda-mag' ); ?></h2>
			<p class="gb-archive-side__cta-text"><?php esc_html_e( 'Audit, strategi, dan eksekusi SEO yang diukur dari data — bukan janji peringkat.', 'garuda-mag' ); ?></p>
			<a class="gb-archive-side__cta-btn" href="https://www.garuda.website/jasa-seo/"><?php esc_html_e( 'Lihat Layanan SEO', 'garuda-mag' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</section>
	</div>
	<?php endif; ?>
</aside>
