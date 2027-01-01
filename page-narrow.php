<?php
/**
 * Template Name: Narrow (Medium)
 * Template Post Type: page
 *
 * Halaman sempit satu kolom tengah pola Medium: breadcrumb, judul,
 * subjudul, gambar utama, dan isi sejajar dalam kolom baca 720px;
 * sidebar turun ke bawah isi, bukan di samping. Untuk halaman alat
 * dan halaman baca fokus (mis. Simulasi BEP).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="gb-main gb-page gb-page--narrow" id="gb-main" tabindex="-1">
	<div class="gb-container gb-container--narrow">
		<?php garuda_mag_breadcrumb(); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			$garuda_mag_content = apply_filters( 'the_content', get_the_content() );
			$garuda_mag_content = str_replace( ']]>', ']]&gt;', $garuda_mag_content );
			?>
			<article <?php post_class( 'gb-article gb-article--page' ); ?>>
				<header class="gb-page__head">
					<h1 class="gb-page__title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="gb-page__subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="gb-page__featured">
						<?php
						the_post_thumbnail(
							'garuda-mag-hero',
							array(
								'class'         => 'gb-page__featured-img',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'decoding'      => 'async',
								'sizes'         => '(max-width: 768px) 100vw, 720px',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="gb-article__layout">
					<div class="gb-article__main">
						<?php get_template_part( 'template-parts/toc' ); ?>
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
