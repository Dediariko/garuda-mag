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

$gb_size    = isset( $args['size'] ) ? $args['size'] : 'garuda-card';
$gb_lcp     = ! empty( $args['lcp'] );
$gb_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$gb_show_author = ! empty( $args['show_author'] );
$gb_show_date   = ! isset( $args['show_date'] ) || ! empty( $args['show_date'] );
?>
<article <?php post_class( 'gb-card gb-card--overlay' ); ?>>
	<a class="gb-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>">
		<?php
		garuda_mag_thumbnail(
			$gb_size,
			array(
				'loading'       => $gb_lcp ? 'eager' : 'lazy',
				'fetchpriority' => $gb_lcp ? 'high' : '',
				'sizes'         => isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 900px) calc(100vw - 48px), 300px',
			)
		);
		?>
	</a>
	<div class="gb-card__overlay">
		<<?php echo esc_html( $gb_heading ); ?> class="gb-card__title">
			<a class="gb-card__title-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_html( $gb_heading ); ?>>
		<hr class="gb-card__rule">
		<?php
		garuda_mag_post_meta(
			array(
				'variant'     => 'overlay',
				'show_author' => $gb_show_author,
				'show_date'   => $gb_show_date,
			)
		);
		?>
	</div>
</article>
