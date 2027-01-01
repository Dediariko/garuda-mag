<?php
/**
 * Kartu overlay: judul putih di atas badan gambar, garis halus putih,
 * meta di dalam gambar bagian bawah (chip putih, tanggal putih,
 * komentar putih di kanan, tanpa penulis).
 *
 * $args: size (ukuran gambar), lcp (bool), heading ('h2'|'h3'),
 *        show_author/show_date (bool, untuk Recommended for You).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_size    = isset( $args['size'] ) ? $args['size'] : 'garuda-mag-card';
$garuda_mag_lcp     = ! empty( $args['lcp'] );
$garuda_mag_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$garuda_mag_show_author = ! empty( $args['show_author'] );
$garuda_mag_show_date   = ! isset( $args['show_date'] ) || ! empty( $args['show_date'] );
?>
<article <?php post_class( 'gb-card gb-card--overlay' ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		garuda_mag_thumbnail(
			$garuda_mag_size,
			array(
				'alt'           => '',
				'loading'       => $garuda_mag_lcp ? 'eager' : 'lazy',
				'fetchpriority' => $garuda_mag_lcp ? 'high' : '',
				'sizes'         => isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 900px) calc(100vw - 48px), 300px',
			)
		);
		?>
	</a>
	<div class="gb-card__overlay">
		<<?php echo esc_html( $garuda_mag_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $garuda_mag_heading ); ?>>
		<hr class="gb-card__rule">
		<?php
		garuda_mag_post_meta(
			array(
				'variant'     => 'overlay',
				'show_author' => $garuda_mag_show_author,
				'show_date'   => $garuda_mag_show_date,
			)
		);
		?>
	</div>
</article>
