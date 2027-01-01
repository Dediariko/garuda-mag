<?php
/**
 * Sidebar artikel pola Garuda Mag: Recommended for You (kartu overlay
 * geser), Random Post (bernombor lingkaran kuning), Editor Pick
 * (thumbnail + chip Featured + oleh penulis + tanggal), lalu widget
 * wp-admin bila diatur. Desktop di sidebar, HP bertumpuk sesudah artikel.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Jangan mengulang artikel yang sudah tampil di seksi bawah artikel.
$garuda_mag_sidebar_used = isset( $GLOBALS['garuda_mag_bottom_used'] ) && is_array( $GLOBALS['garuda_mag_bottom_used'] )
	? $GLOBALS['garuda_mag_bottom_used']
	: array( get_the_ID() );
$garuda_mag_sidebar_used = array_values( array_unique( array_merge( $garuda_mag_sidebar_used, garuda_mag_page_used_ids() ) ) );

// Recommended for You: relevan kategori artikel ini, fallback terbaru.
$garuda_mag_current_cats = wp_get_post_categories( get_the_ID() );
$garuda_mag_recommended  = garuda_mag_fetch_posts(
	3,
	$garuda_mag_sidebar_used,
	$garuda_mag_current_cats ? array( 'category__in' => $garuda_mag_current_cats ) : array()
);

// Random Post: acak.
$garuda_mag_random = garuda_mag_fetch_posts(
	5,
	$garuda_mag_sidebar_used,
	array( 'orderby' => 'rand' )
);

// Editor Pick: tag editor-pick/featured bila ada, fallback terbaru.
$garuda_mag_editor_args = array();
if ( get_term_by( 'slug', 'editor-pick', 'post_tag' ) ) {
	$garuda_mag_editor_args = array( 'tag' => 'editor-pick' );
} elseif ( get_term_by( 'slug', 'featured', 'post_tag' ) ) {
	$garuda_mag_editor_args = array( 'tag' => 'featured' );
}
$garuda_mag_editor = garuda_mag_fetch_posts( 4, $garuda_mag_sidebar_used, $garuda_mag_editor_args );

// Seksi Recommended for You lebar penuh tidak mengulang sidebar.
$GLOBALS['garuda_mag_sidebar_used'] = $garuda_mag_sidebar_used;
?>
<aside class="gb-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'garuda-mag' ); ?>">

	<?php get_template_part( 'template-parts/toc', null, array( 'variant' => 'side' ) ); ?>

	<?php if ( ! empty( $garuda_mag_recommended ) ) : ?>
	<section class="gb-widget gb-widget--recommended">
		<div class="gb-widget__head">
			<h3 class="gb-widget__title"><?php esc_html_e( 'Recommended for You', 'garuda-mag' ); ?></h3>
			<div class="gb-widget__arrows">
				<button type="button" class="gb-carousel-btn" data-gb-carousel-prev="gb-recommended-track" aria-label="<?php esc_attr_e( 'Sebelumnya', 'garuda-mag' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>
				</button>
				<button type="button" class="gb-carousel-btn" data-gb-carousel-next="gb-recommended-track" aria-label="<?php esc_attr_e( 'Berikutnya', 'garuda-mag' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>
				</button>
			</div>
		</div>
		<div class="gb-recommended-track" id="gb-recommended-track" data-gb-carousel-track>
			<?php foreach ( $garuda_mag_recommended as $garuda_mag_post ) : ?>
				<?php garuda_mag_render_card( $garuda_mag_post, 'card-overlay' ); ?>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $garuda_mag_random ) ) : ?>
	<section class="gb-widget gb-widget--random">
		<h3 class="gb-widget__title"><?php esc_html_e( 'Random Post', 'garuda-mag' ); ?></h3>
		<ol class="gb-side-list">
			<?php foreach ( $garuda_mag_random as $garuda_mag_index => $garuda_mag_post ) : ?>
				<?php $garuda_mag_cats = get_the_category( $garuda_mag_post->ID ); ?>
				<li class="gb-side-list__item">
					<a class="gb-side-list__media" href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>" tabindex="-1" aria-hidden="true">
						<?php
						$GLOBALS['post'] = $garuda_mag_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
						setup_postdata( $garuda_mag_post );
						garuda_mag_thumbnail( 'garuda-mag-compact', array( 'alt' => '', 'sizes' => '95px' ) );
						wp_reset_postdata();
						?>
						<span class="gb-side-list__number" aria-hidden="true"><?php echo esc_html( $garuda_mag_index + 1 ); ?></span>
					</a>
					<div class="gb-side-list__body">
						<h4 class="gb-side-list__title"><a href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_post ) ); ?></a></h4>
						<?php $garuda_mag_cat_link = ! empty( $garuda_mag_cats ) ? get_category_link( $garuda_mag_cats[0]->term_id ) : ''; ?>
						<?php if ( ! empty( $garuda_mag_cats ) && ! is_wp_error( $garuda_mag_cat_link ) ) : ?>
							<a class="gb-meta__chip" href="<?php echo esc_url( $garuda_mag_cat_link ); ?>"><?php echo esc_html( $garuda_mag_cats[0]->name ); ?></a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>
	<?php endif; ?>

	<?php if ( ! empty( $garuda_mag_editor ) ) : ?>
	<section class="gb-widget gb-widget--editor-pick">
		<h3 class="gb-widget__title"><?php esc_html_e( 'Editor Pick', 'garuda-mag' ); ?></h3>
		<div class="gb-side-list">
			<?php foreach ( $garuda_mag_editor as $garuda_mag_post ) : ?>
				<div class="gb-side-list__item">
					<a class="gb-side-list__media" href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>" tabindex="-1" aria-hidden="true">
						<?php
						$GLOBALS['post'] = $garuda_mag_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- setup thumbnail.
						setup_postdata( $garuda_mag_post );
						garuda_mag_thumbnail( 'garuda-mag-compact', array( 'alt' => '', 'sizes' => '95px' ) );
						wp_reset_postdata();
						?>
					</a>
					<div class="gb-side-list__body">
						<h4 class="gb-side-list__title"><a href="<?php echo esc_url( get_permalink( $garuda_mag_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_post ) ); ?></a></h4>
						<div class="gb-side-list__meta">
							<span class="gb-meta__chip"><?php esc_html_e( 'Featured', 'garuda-mag' ); ?></span>
							<span><?php esc_html_e( 'oleh', 'garuda-mag' ); ?> <?php echo esc_html( get_the_author_meta( 'display_name', $garuda_mag_post->post_author ) ); ?></span>
						</div>
						<time class="gb-meta__date" datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_post->ID ) ); ?></time>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>
</aside>
