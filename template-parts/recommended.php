<?php
/**
 * Recommended for You lebar penuh di single post (pola Garuda Mag): seksi sesudah Editor Pick, sebelum footer.
 * Kartu overlay berjajar dengan panah geser kiri/kanan; judul di atas
 * badan gambar; meta di dalam gambar bagian bawah: chip kategori +
 * by penulis + ikon/angka komentar (tanpa tanggal, seperti tangkapan).
 * Isi rekomendasi relevan tanpa dobel antar-seksi/sidebar
 * (garuda_mag_recommended_for_you_posts).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$garuda_mag_recommended_full = garuda_mag_recommended_for_you_posts( 9 );
if ( empty( $garuda_mag_recommended_full ) ) {
	return;
}
?>
<section class="gb-recommended-full" aria-label="<?php esc_attr_e( 'Recommended for You', 'garuda-mag' ); ?>">
	<?php
	get_template_part(
		'template-parts/section-head',
		null,
		array(
			'title'    => __( 'Recommended for You', 'garuda-mag' ),
			'carousel' => 'gb-recommended-full-track',
		)
	);
	?>
	<div class="gb-recommended-full__track" id="gb-recommended-full-track" data-gb-carousel-track>
		<?php foreach ( $garuda_mag_recommended_full as $garuda_mag_post ) : ?>
			<?php
			garuda_mag_render_card(
				$garuda_mag_post,
				'card-overlay',
				array(
					'heading'     => 'h3',
					'show_author' => true,
					'show_date'   => false,
					'sizes'       => '(max-width: 640px) 86vw, (max-width: 1024px) calc((100vw - 72px) / 2), 400px',
				)
			);
			?>
		<?php endforeach; ?>
	</div>
</section>
