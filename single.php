<?php
/**
 * Artikel tunggal: kepala dua kolom (label in Kategori + judul + excerpt
 * subtitle + meta di kiri, gambar utama + caption Ilustrasi di kanan),
 * garis halus, isi artikel (daftar isi pola Garuda Lite:
tombol tab tepi kanan + panel di HP/tablet, daftar di sidebar desktop) (Ringkasan/Referensi adalah bagian
 * isi, tidak dibuat ulang; tanpa baris bagikan di kepala artikel —
 * bagikan hanya di bawah artikel), aliran akhir artikel
 * (template-parts/article-bottom.php: breadcrumb judul utuh / Update /
 * tanggal / by penulis / tag satu baris), Previous/Next, Related
 * Posts, Recent Post, You Might Also Like, Editor Pick, lalu
 * Recommended for You lebar penuh sebelum footer, sidebar.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="gb-main gb-single" id="gb-main">
	<div class="gb-container">
		<?php
		while ( have_posts() ) :
			the_post();

			// Saring isi lebih dulu agar id heading + daftar TOC siap
			// sebelum template-parts/toc.php dicetak.
			$gb_content = apply_filters( 'the_content', get_the_content() );
			$gb_content = str_replace( ']]>', ']]&gt;', $gb_content );
			// Snapshot daftar isi artikel ini; dipulihkan sebelum TOC
			// dicetak agar saringan konten seksi bawah tidak menimpanya.
			$gb_toc_snapshot = garuda_mag_toc_items();
			// Bio penulis dicabut dari isi; dicetak di bawah tombol komentar.
			$gb_author_box = garuda_mag_extract_author_box( $gb_content );

			$gb_categories = get_the_category();
			$gb_caption    = has_post_thumbnail() ? wp_get_attachment_caption( get_post_thumbnail_id() ) : '';
			if ( ! $gb_caption ) {
				$gb_caption = apply_filters( 'garuda_mag_featured_caption', __( 'Ilustrasi', 'garuda-mag' ) );
			}
			?>
			<article <?php post_class( 'gb-article' ); ?>>
				<header class="gb-article__head">
					<div class="gb-article__intro">
						<?php if ( ! empty( $gb_categories ) ) : ?>
							<p class="gb-article__inlabel"><span class="gb-article__inlabel-line" aria-hidden="true"></span><em>in</em> <a href="<?php echo esc_url( get_category_link( $gb_categories[0]->term_id ) ); ?>"><?php echo esc_html( $gb_categories[0]->name ); ?></a></p>
						<?php endif; ?>
						<h1 class="gb-article__title"><?php the_title(); ?></h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="gb-article__subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
						<?php
						// Ikon komentar menempel di pojok atas gambar unggulan;
						// tanpa gambar unggulan, ikon tetap di baris meta.
						garuda_mag_post_meta(
							array(
								'variant'       => 'article',
								'show_comments' => ! has_post_thumbnail(),
							)
						);
						?>
					</div>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="gb-article__featured">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'         => 'gb-article__featured-img',
									'loading'       => 'eager',
									'fetchpriority' => 'high',
									'decoding'      => 'async',
									'sizes'         => '(max-width: 900px) 100vw, 1400px',
								)
							);
							?>
							<a class="gb-article__comments-badge" href="<?php echo esc_url( get_comments_link() ); ?>" aria-label="<?php echo esc_attr( garuda_mag_comments_link_label() ); ?>">
								<?php echo garuda_mag_comment_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema. ?>
								<span><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?></span>
							</a>
							<figcaption class="gb-article__caption"><?php echo esc_html( $gb_caption ); ?></figcaption>
						</figure>
					<?php endif; ?>
				</header>

				<hr class="gb-rule gb-article__rule">

				<div class="gb-article__layout">
					<div class="gb-article__main">
						<div class="gb-article__columns">
							<div class="gb-article__body">
									<div class="gb-article__content">
									<?php echo $gb_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- isi artikel tersaring the_content. ?>
								</div>

								<?php
								wp_link_pages(
									array(
										'before' => '<nav class="gb-page-links" aria-label="' . esc_attr__( 'Halaman artikel', 'garuda-mag' ) . '">',
										'after'  => '</nav>',
									)
								);
								?>

							</div>
						</div>

						<?php /* Bawah artikel memuat Previous/Next, Related Posts,
						         Recent Post, You Might Also Like, Editor Pick
						         (satu related saja, tanpa dobel antar-seksi). */ ?>
						<?php get_template_part( 'template-parts/article-bottom', null, array( 'author_box' => $gb_author_box ) ); ?>
					</div>

					<?php $GLOBALS['garuda_mag_toc_items'] = $gb_toc_snapshot; ?>
					<?php get_sidebar(); ?>
				</div>

				<?php /* Recommended for You pola Garuda Mag: kartu overlay
				         berjajar + panah geser, sesudah Editor Pick,
				         lebar penuh sebelum footer. */ ?>
				<?php get_template_part( 'template-parts/recommended' ); ?>
			</article>
			<?php /* Daftar isi pola Garuda Lite: tombol tab tepi kanan + panel (HP/tablet); desktop di sidebar. */ ?>
			<?php $GLOBALS['garuda_mag_toc_items'] = $gb_toc_snapshot; ?>
			<?php get_template_part( 'template-parts/toc', null, array( 'variant' => 'panel' ) ); ?>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
