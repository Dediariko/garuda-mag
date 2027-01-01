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

$gb_variant     = isset( $args['variant'] ) ? $args['variant'] : '';
$gb_is_hero     = 'hero-center' === $gb_variant;
$gb_size        = isset( $args['size'] ) ? $args['size'] : ( $gb_is_hero ? 'garuda-hero' : 'garuda-card' );
$gb_lcp         = ! empty( $args['lcp'] );
$gb_show_excerpt = isset( $args['excerpt'] ) ? (bool) $args['excerpt'] : $gb_is_hero;
$gb_heading     = isset( $args['heading'] ) && 'h3' === $args['heading'] ? 'h3' : 'h2';

$gb_classes = 'gb-card gb-card--large';
if ( $gb_variant ) {
	$gb_classes .= ' gb-card--' . $gb_variant;
}
?>
<article <?php post_class( $gb_classes ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>">
		<?php
		garuda_mag_thumbnail(
			$gb_size,
			array(
				'loading'       => $gb_lcp ? 'eager' : 'lazy',
				'fetchpriority' => $gb_lcp ? 'high' : '',
				'sizes'         => isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 900px) calc(100vw - 48px), 677px',
			)
		);
		?>
	</a>
	<div class="gb-card__body">
		<<?php echo esc_html( $gb_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $gb_heading ); ?>>
		<?php if ( $gb_show_excerpt ) : ?>
			<p class="gb-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '&hellip;' ) ); ?></p>
		<?php endif; ?>
		<hr class="gb-card__rule">
		<?php garuda_mag_post_meta( array( 'variant' => $gb_is_hero ? 'center' : '' ) ); ?>
	</div>
</article>
