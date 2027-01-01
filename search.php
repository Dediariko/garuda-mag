<?php
/**
 * Hasil pencarian: judul + form cari ulang + daftar kartu kompak lebar.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="gb-main gb-search" id="gb-main" tabindex="-1">
	<div class="gb-container">
		<?php garuda_mag_breadcrumb(); ?>

		<header class="gb-archive__head">
			<h1 class="gb-archive__title">
				<?php
				printf(
					/* translators: %s: kata kunci pencarian. */
					esc_html__( 'Hasil pencarian: %s', 'garuda-mag' ),
					'<span class="gb-search__query">' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
			<?php get_search_form( array( 'garuda_mag_label' => __( 'Cari artikel lain', 'garuda-mag' ) ) ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="gb-search__list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-compact', null, array( 'variant' => 'wide', 'heading' => 'h2' ) );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => __( '&larr; Sebelumnya', 'garuda-mag' ),
					'next_text' => __( 'Berikutnya &rarr;', 'garuda-mag' ),
					'class'     => 'gb-pagination',
				)
			);
			?>
		<?php else : ?>
			<div class="gb-empty">
				<p class="gb-empty__text"><?php esc_html_e( 'Tidak ada artikel yang cocok. Coba kata kunci lain.', 'garuda-mag' ); ?></p>
				<a class="gb-empty__btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'garuda-mag' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
