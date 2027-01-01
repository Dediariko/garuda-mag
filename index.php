<?php
/**
 * Template cadangan: daftar pos grid + paginasi.
 * Beranda memakai front-page.php; arsip memakai archive.php.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="gb-main gb-index" id="gb-main" tabindex="-1">
	<div class="gb-container">
		<?php
		$garuda_mag_index_title = get_bloginfo( 'name' );
		if ( is_home() && ! is_front_page() ) {
			$garuda_mag_posts_page_id = (int) get_option( 'page_for_posts' );
			if ( $garuda_mag_posts_page_id ) {
				$garuda_mag_index_title = get_the_title( $garuda_mag_posts_page_id );
			}
		}
		?>
		<h1 class="gb-sr-only"><?php echo esc_html( $garuda_mag_index_title ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="gb-card-grid gb-card-grid--archive">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-grid', null, array( 'excerpt' => true ) );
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
				<p class="gb-empty__text"><?php esc_html_e( 'Belum ada artikel.', 'garuda-mag' ); ?></p>
				<a class="gb-empty__btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'garuda-mag' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
