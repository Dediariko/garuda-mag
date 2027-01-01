<?php
/**
 * Halaman tidak ditemukan: pesan, form pencarian, artikel terbaru.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$garuda_mag_404_used   = array();
$garuda_mag_404_latest = garuda_mag_fetch_posts( 3, $garuda_mag_404_used );
?>

<main class="gb-main gb-404" id="gb-main" tabindex="-1">
	<div class="gb-container">
		<?php garuda_mag_breadcrumb(); ?>

		<div class="gb-404__head">
			<p class="gb-404__code" aria-hidden="true">404</p>
			<h1 class="gb-404__title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'garuda-mag' ); ?></h1>
			<p class="gb-404__text"><?php esc_html_e( 'Alamat yang Anda tuju tidak ada atau sudah dipindahkan. Cari artikel lain di bawah ini.', 'garuda-mag' ); ?></p>
			<?php get_search_form( array( 'garuda_mag_label' => __( 'Cari artikel', 'garuda-mag' ) ) ); ?>
			<a class="gb-empty__btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'garuda-mag' ); ?></a>
		</div>

		<?php if ( ! empty( $garuda_mag_404_latest ) ) : ?>
			<section class="gb-section gb-section--404-latest" aria-label="<?php esc_attr_e( 'Artikel terbaru', 'garuda-mag' ); ?>">
				<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Artikel Terbaru', 'garuda-mag' ) ) ); ?>
				<div class="gb-card-grid">
					<?php foreach ( $garuda_mag_404_latest as $garuda_mag_post ) : ?>
						<?php garuda_mag_render_card( $garuda_mag_post, 'card-grid', array( 'heading' => 'h3' ) ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
