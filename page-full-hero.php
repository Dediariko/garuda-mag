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

<main class="gb-main gb-page gb-page--narrow gb-page--full-hero" id="gb-main">
	<div class="gb-container gb-container--narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			$gb_content = apply_filters( 'the_content', get_the_content() );
			$gb_content = str_replace( ']]>', ']]&gt;', $gb_content );
			?>
			<article <?php post_class( 'gb-article gb-article--page' ); ?>>
				<h1 class="gb-sr-only"><?php the_title(); ?></h1>
				<div class="gb-article__layout">
					<div class="gb-article__main">
						<div class="gb-article__content">
							<?php echo $gb_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- isi halaman tersaring the_content. ?>
						</div>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="gb-page-links" aria-label="' . esc_attr__( 'Halaman', 'garuda-mag' ) . '">',
								'after'  => '</nav>',
							)
						);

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
