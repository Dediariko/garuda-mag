<?php
/**
 * Sidebar arsip (kategori/tag/penulis/tanggal): pencarian, kategori
 * terpopuler, artikel paling banyak dibahas, topik populer, dan widget
 * wp-admin bila diatur.
 * Artikel populer tidak mengulang kartu yang tampil di grid arsip.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_archive_used = isset( $args['exclude'] ) && is_array( $args['exclude'] )
	? array_values( array_unique( array_map( 'intval', $args['exclude'] ) ) )
	: array();
$garuda_mag_archive_used = array_values( array_unique( array_merge( $garuda_mag_archive_used, garuda_mag_page_used_ids() ) ) );

// Paling banyak dibahas: urut jumlah komentar, tanpa duplikat grid.
$garuda_mag_archive_popular = garuda_mag_fetch_posts(
	5,
	$garuda_mag_archive_used,
	array(
		'orderby' => 'comment_count',
		'order'   => 'DESC',
	)
);

$garuda_mag_archive_categories = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 7,
	)
);
$garuda_mag_archive_current_cat = is_category() ? (int) get_queried_object_id() : 0;

$garuda_mag_archive_tags = get_tags(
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
		<?php get_search_form( array( 'garuda_mag_variant' => 'archive' ) ); ?>
	</section>

	<?php if ( ! empty( $garuda_mag_archive_categories ) ) : ?>
	<section class="gb-widget gb-widget--archive-categories">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Kategori', 'garuda-mag' ); ?></h2>
		<ul class="gb-archive-side__cats">
			<?php foreach ( $garuda_mag_archive_categories as $garuda_mag_category ) : ?>
			<?php
			$garuda_mag_category_link = get_category_link( $garuda_mag_category->term_id );
			if ( is_wp_error( $garuda_mag_category_link ) ) {
				continue;
			}
			?>
			<li>
				<a href="<?php echo esc_url( $garuda_mag_category_link ); ?>"<?php echo (int) $garuda_mag_category->term_id === $garuda_mag_archive_current_cat ? ' class="is-current" aria-current="page"' : ''; ?>>
					<span><?php echo esc_html( $garuda_mag_category->name ); ?></span>
					<span class="gb-archive-side__count"><?php echo esc_html( number_format_i18n( $garuda_mag_category->count ) ); ?></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $garuda_mag_archive_popular ) ) : ?>
	<section class="gb-widget gb-widget--archive-popular">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Paling Banyak Dibahas', 'garuda-mag' ); ?></h2>
		<ol class="gb-side-list gb-archive-side__list">
			<?php foreach ( $garuda_mag_archive_popular as $garuda_mag_index => $garuda_mag_post ) : ?>
			<li class="gb-side-list__item">
				<a class="gb-side-list__media" href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>" tabindex="-1" aria-hidden="true">
					<?php
					$GLOBALS['post'] = $garuda_mag_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
					setup_postdata( $garuda_mag_post );
					garuda_mag_thumbnail( 'garuda-mag-compact', array( 'alt' => '', 'sizes' => '84px' ) );
					wp_reset_postdata();
					?>
					<span class="gb-side-list__number" aria-hidden="true"><?php echo esc_html( $garuda_mag_index + 1 ); ?></span>
				</a>
				<div class="gb-side-list__body">
					<h3 class="gb-side-list__title"><a href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_post ) ); ?></a></h3>
					<div class="gb-side-list__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_post->ID ) ); ?></time>
						<?php if ( (int) $garuda_mag_post->comment_count > 0 ) : ?>
						<span class="gb-archive-side__comments"><?php echo garuda_mag_comment_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis tema. ?><?php echo esc_html( number_format_i18n( $garuda_mag_post->comment_count ) ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $garuda_mag_archive_tags ) ) : ?>
	<section class="gb-widget gb-widget--archive-tags">
		<h2 class="gb-widget__title"><?php esc_html_e( 'Topik Populer', 'garuda-mag' ); ?></h2>
		<ul class="gb-archive-side__tags">
			<?php foreach ( $garuda_mag_archive_tags as $garuda_mag_tag ) : ?>
			<?php
			$garuda_mag_tag_link = get_tag_link( $garuda_mag_tag->term_id );
			if ( is_wp_error( $garuda_mag_tag_link ) ) {
				continue;
			}
			?>
			<li><a href="<?php echo esc_url( $garuda_mag_tag_link ); ?>"><?php echo esc_html( $garuda_mag_tag->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>

</aside>
