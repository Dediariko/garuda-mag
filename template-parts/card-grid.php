<?php
/**
 * Kartu grid (Latest Posts, arsip, terkait): gambar, judul 24px di bawah,
 * garis halus, meta. Excerpt opsional.
 *
 * $args: excerpt (bool, bawaan false), heading ('h2'|'h3').
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_show_excerpt = ! empty( $args['excerpt'] );
$garuda_mag_heading      = isset( $args['heading'] ) && 'h3' === $args['heading'] ? 'h3' : 'h2';
?>
<article <?php post_class( 'gb-card gb-card--grid' ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php garuda_mag_thumbnail( 'garuda-mag-card', array( 'alt' => '', 'sizes' => isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 640px) calc(100vw - 48px), (max-width: 1024px) calc((100vw - 72px) / 2), 400px' ) ); ?>
	</a>
	<div class="gb-card__body">
		<<?php echo esc_html( $garuda_mag_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $garuda_mag_heading ); ?>>
		<?php if ( $garuda_mag_show_excerpt ) : ?>
			<p class="gb-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '&hellip;' ) ); ?></p>
		<?php endif; ?>
		<hr class="gb-card__rule">
		<?php garuda_mag_post_meta(); ?>
	</div>
</article>
