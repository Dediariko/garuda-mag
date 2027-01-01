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

$gb_variant = isset( $args['variant'] ) ? $args['variant'] : '';
$gb_is_wide = 'wide' === $gb_variant;
$gb_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';

$gb_classes = 'gb-card gb-card--compact';
if ( $gb_variant ) {
	$gb_classes .= ' gb-card--compact-' . $gb_variant;
}
?>
<article <?php post_class( $gb_classes ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>">
		<?php
		garuda_mag_thumbnail(
			$gb_is_wide ? 'garuda-card' : 'garuda-compact',
			array( 'sizes' => $gb_is_wide ? '(max-width: 900px) 128px, 300px' : '95px' )
		);
		?>
	</a>
	<div class="gb-card__body">
		<<?php echo esc_html( $gb_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $gb_heading ); ?>>
		<?php if ( $gb_is_wide ) : ?>
			<p class="gb-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '&hellip;' ) ); ?></p>
			<?php garuda_mag_post_meta(); ?>
		<?php else : ?>
			<?php garuda_mag_post_meta( array( 'variant' => 'compact' ) ); ?>
		<?php endif; ?>
	</div>
</article>
