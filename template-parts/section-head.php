<?php
/**
 * Kepala seksi: garis hitam 2px di atas + judul Oswald 20px.
 * Opsional panah carousel (Top of the Week) dan tautan "lihat semua".
 *
 * $args: title (wajib), link (url), link_label, carousel (id target trek).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_title    = isset( $args['title'] ) ? $args['title'] : '';
$gb_link     = isset( $args['link'] ) ? $args['link'] : '';
$gb_carousel = isset( $args['carousel'] ) ? $args['carousel'] : '';
if ( '' === $gb_title ) {
	return;
}
?>
<div class="gb-section-head">
	<h2 class="gb-section-head__title"><?php echo esc_html( $gb_title ); ?></h2>
	<?php if ( $gb_carousel ) : ?>
		<div class="gb-section-head__arrows">
			<button type="button" class="gb-carousel-btn" data-gb-carousel-prev="<?php echo esc_attr( $gb_carousel ); ?>" aria-label="<?php esc_attr_e( 'Sebelumnya', 'garuda-mag' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>
			</button>
			<button type="button" class="gb-carousel-btn" data-gb-carousel-next="<?php echo esc_attr( $gb_carousel ); ?>" aria-label="<?php esc_attr_e( 'Berikutnya', 'garuda-mag' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>
			</button>
		</div>
	<?php elseif ( $gb_link ) : ?>
		<a class="gb-section-head__link" href="<?php echo esc_url( $gb_link ); ?>">
			<?php echo esc_html( isset( $args['link_label'] ) ? $args['link_label'] : __( 'Lihat Semua', 'garuda-mag' ) ); ?>
		</a>
	<?php endif; ?>
</div>
