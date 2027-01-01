<?php
/**
 * Arsip (kategori/tag/penulis/tanggal): kepala arsip + grid kartu dua
 * kolom di kiri + sidebar lengket di kanan (pencarian, kategori,
 * artikel populer, topik) + paginasi. HP: satu kolom,
 * sidebar turun sesudah daftar kartu.
 * category.php tidak dibuat terpisah; arsip kategori memakai berkas ini.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Id kartu yang tampil di halaman ini, agar sidebar tidak mengulangnya.
$garuda_mag_archive_grid_ids = array();
if ( ! empty( $GLOBALS['wp_query']->posts ) && is_array( $GLOBALS['wp_query']->posts ) ) {
	foreach ( $GLOBALS['wp_query']->posts as $garuda_mag_archive_grid_post ) {
		if ( $garuda_mag_archive_grid_post instanceof WP_Post ) {
			$garuda_mag_archive_grid_ids[] = (int) $garuda_mag_archive_grid_post->ID;
		}
	}
}
?>

<main class="gb-main gb-archive" id="gb-main" tabindex="-1">
	<div class="gb-container">
		<?php garuda_mag_breadcrumb(); ?>

		<header class="gb-archive__head<?php echo is_author() ? ' gb-archive__head--author' : ''; ?>">
			<?php
			if ( is_author() ) {
				$garuda_mag_archive_author = get_queried_object();
				if ( $garuda_mag_archive_author instanceof WP_User ) {
					echo get_avatar( $garuda_mag_archive_author->ID, 120, '', $garuda_mag_archive_author->display_name, array( 'class' => 'gb-archive__author-avatar', 'loading' => 'lazy' ) );
				}
			}
			?>
			<h1 class="gb-archive__title"><?php the_archive_title(); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<div class="gb-archive__description"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</header>

		<div class="gb-archive__layout">
			<div class="gb-archive__main">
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
					<p class="gb-empty__text"><?php esc_html_e( 'Belum ada artikel di arsip ini.', 'garuda-mag' ); ?></p>
					<a class="gb-empty__btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'garuda-mag' ); ?></a>
				</div>
			<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/sidebar-archive', null, array( 'exclude' => $garuda_mag_archive_grid_ids ) ); ?>
		</div>
	</div>
</main>

<?php
get_footer();
