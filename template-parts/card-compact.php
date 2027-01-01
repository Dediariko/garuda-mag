<?php
/**
 * Kartu kompak horizontal: thumbnail 95x95 sejajar atas, judul 20px,
 * chip + tanggal di bawah judul.
 * Varian 'wide': thumbnail lebih besar (kartu horizontal hero tengah & Video),
 * meta lengkap + excerpt singkat.
 *
 * $args: variant ''|'wide', heading ('h2'|'h3').
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_variant = isset( $args['variant'] ) ? $args['variant'] : '';
$garuda_mag_is_wide = 'wide' === $garuda_mag_variant;
$garuda_mag_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';

$garuda_mag_classes = 'gb-card gb-card--compact';
if ( $garuda_mag_variant ) {
	$garuda_mag_classes .= ' gb-card--compact-' . $garuda_mag_variant;
}
?>
<article <?php post_class( $garuda_mag_classes ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		garuda_mag_thumbnail(
			$garuda_mag_is_wide ? 'garuda-mag-card' : 'garuda-mag-compact',
			array( 'alt' => '', 'sizes' => $garuda_mag_is_wide ? '(max-width: 900px) 128px, 300px' : '95px' )
		);
		?>
	</a>
	<div class="gb-card__body">
		<<?php echo esc_html( $garuda_mag_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $garuda_mag_heading ); ?>>
		<?php if ( $garuda_mag_is_wide ) : ?>
			<p class="gb-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '&hellip;' ) ); ?></p>
			<?php garuda_mag_post_meta(); ?>
		<?php else : ?>
			<?php garuda_mag_post_meta( array( 'variant' => 'compact' ) ); ?>
		<?php endif; ?>
	</div>
</article>
