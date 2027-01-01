<?php
/**
 * Template Name: Full Hero (Menyatu Header)
 * Template Post Type: page
 *
 * Halaman alat dengan hero full-width menyatu header: tanpa marquee
 * (header.php), tanpa breadcrumb/judul/featured bawaan, hero isi
 * memakai kelas alignfull bawaan tema selebar viewport menempel
 * header, sisa isi tetap kolom baca narrow 720px di tengah.
 * H1 tetap dirender tersembunyi visual untuk SEO.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="gb-main gb-page gb-page--narrow gb-page--full-hero" id="gb-main" tabindex="-1">
	<div class="gb-container gb-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			$garuda_mag_content = apply_filters( 'the_content', get_the_content() );
			$garuda_mag_content = str_replace( ']]>', ']]&gt;', $garuda_mag_content );
			?>
			<article <?php post_class( 'gb-article gb-article--page' ); ?>>
				<h1 class="gb-sr-only"><?php the_title(); ?></h1>
				<div class="gb-article__layout">
					<div class="gb-article__main">
						<div class="gb-article__content">
							<?php echo $garuda_mag_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- isi halaman tersaring the_content. ?>
						</div>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="gb-page-links" aria-label="' . esc_attr__( 'Halaman', 'garuda-mag' ) . '">',
								'after'  => '</nav>',
							)
						);

						if ( comments_open() ) {
							?>
							<button type="button" class="gb-article-bottom__comment-btn" data-gb-comment-toggle aria-expanded="false" aria-controls="respond">
								<?php echo esc_html( garuda_mag_is_indonesian() ? __( 'Tulis komentar', 'garuda-mag' ) : __( 'Add a comment', 'garuda-mag' ) ); ?>
							</button>
							<?php
						}
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</div>
					<?php get_sidebar(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
