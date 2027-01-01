<?php
/**
 * Kartu besar non-overlay: gambar, judul di bawah gambar,
 * excerpt (opsional), garis halus, lalu meta.
 * Varian 'hero-center': judul 40px rata tengah + excerpt + meta rata tengah
 * (kartu tengah hero beranda; di HP menjadi overlay lewat CSS).
 *
 * $args: variant ''|'hero-center', size, lcp (bool), excerpt (bool), heading.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_variant     = isset( $args['variant'] ) ? $args['variant'] : '';
$garuda_mag_is_hero     = 'hero-center' === $garuda_mag_variant;
$garuda_mag_size        = isset( $args['size'] ) ? $args['size'] : ( $garuda_mag_is_hero ? 'garuda-mag-hero' : 'garuda-mag-card' );
$garuda_mag_lcp         = ! empty( $args['lcp'] );
$garuda_mag_show_excerpt = isset( $args['excerpt'] ) ? (bool) $args['excerpt'] : $garuda_mag_is_hero;
$garuda_mag_heading     = isset( $args['heading'] ) && 'h3' === $args['heading'] ? 'h3' : 'h2';

$garuda_mag_classes = 'gb-card gb-card--large';
if ( $garuda_mag_variant ) {
	$garuda_mag_classes .= ' gb-card--' . $garuda_mag_variant;
}
?>
<article <?php post_class( $garuda_mag_classes ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		garuda_mag_thumbnail(
			$garuda_mag_size,
			array(
				'alt'           => '',
				'loading'       => $garuda_mag_lcp ? 'eager' : 'lazy',
				'fetchpriority' => $garuda_mag_lcp ? 'high' : '',
				'sizes'         => isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 900px) calc(100vw - 48px), 677px',
			)
		);
		?>
	</a>
	<div class="gb-card__body">
		<<?php echo esc_html( $garuda_mag_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $garuda_mag_heading ); ?>>
		<?php if ( $garuda_mag_show_excerpt ) : ?>
			<p class="gb-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '&hellip;' ) ); ?></p>
		<?php endif; ?>
		<hr class="gb-card__rule">
		<?php garuda_mag_post_meta( array( 'variant' => $garuda_mag_is_hero ? 'center' : '' ) ); ?>
	</div>
</article>
