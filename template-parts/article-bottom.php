<?php
/**
 * Bagian bawah artikel pola Garuda Mag: baris akhir mengalir alami —
 * breadcrumb judul utuh menyambung langsung teks UPDATE polos +
 * tanggal (tanpa kotak, tanpa pemisah / sesudah UPDATE) +
 * by penulis dalam aliran inline yang sama (boleh turun baris, tanpa
 * elipsis), tag-tag artikel menyatu mengalir sesudahnya — lalu ikon
 * bagikan, tombol komentar lebar kuning, komentar (formulir
 * tersembunyi sampai tombol ditekan), bio penulis di bawah kolom
 * komentar, Previous/Next Post
 * dua kolom rata kiri bergaris halus + pemisah tengah, lalu RELATED
 * POSTS, RECENT POST, YOU MIGHT ALSO LIKE, EDITOR PICK (satu related
 * saja, isi antar-seksi tidak dobel), lalu sidebar.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_prev_post = get_previous_post();
$gb_next_post = get_next_post();

// Tag menyatu dengan meta: mengalir inline menyambung breadcrumb /
// UPDATE / penulis, membungkus per tag di HP. Bukan blok terpisah, bukan satu baris dipaksa.
$gb_tags = get_the_tags();

// Seksi bawah artikel: Related Posts (relevan kluster), Recent Post
// (terbaru), You Might Also Like (populer), Editor Pick — dihitung
// sekali, isi antar-seksi tidak dobel (garuda_mag_article_bottom_sections).
$gb_bottom_sections = garuda_mag_article_bottom_sections();
?>
<div class="gb-article-bottom">
	<div class="gb-article-bottom__endline">
		<?php garuda_mag_breadcrumb(); ?>
		<span class="gb-endline__sep" aria-hidden="true">/</span>
		<?php
		garuda_mag_post_meta(
			array(
				'variant'       => 'bottom',
				'show_comments' => false,
			)
		);
		?>
		<?php if ( $gb_tags ) : ?>
			<span class="gb-endline__sep" aria-hidden="true">/</span>
			<span class="gb-endline__tags">
				<span class="gb-endline__tags-label"><?php esc_html_e( 'Tag:', 'garuda-mag' ); ?></span>
				<?php foreach ( $gb_tags as $gb_tag_index => $gb_tag ) : ?>
					<?php if ( $gb_tag_index > 0 ) : ?><span class="gb-endline__sep gb-endline__sep--tag" aria-hidden="true">/</span><?php endif; ?>
					<a class="gb-endline__tag" href="<?php echo esc_url( get_tag_link( $gb_tag->term_id ) ); ?>"><?php echo esc_html( $gb_tag->name ); ?></a>
				<?php endforeach; ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="gb-article-bottom__share">
		<?php get_template_part( 'template-parts/share', null, array( 'variant' => 'bottom' ) ); ?>
	</div>

	<?php if ( comments_open() ) : ?>
		<button type="button" class="gb-article-bottom__comment-btn" data-gb-comment-toggle aria-expanded="false" aria-controls="respond">
			<?php echo esc_html( garuda_mag_is_indonesian() ? __( 'Tulis komentar', 'garuda-mag' ) : __( 'Add a comment', 'garuda-mag' ) ); ?>
		</button>
	<?php else : ?>
		<a class="gb-article-bottom__comment-btn" href="<?php echo esc_url( get_comments_link() ); ?>">
			<?php echo esc_html( garuda_mag_is_indonesian() ? __( 'Tulis komentar', 'garuda-mag' ) : __( 'Add a comment', 'garuda-mag' ) ); ?>
		</a>
	<?php endif; ?>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>

	<?php
	// Bio penulis gaya Wow Japan (kartu membulat): label aksen kapital,
	// foto lingkaran berbingkai aksen, nama besar, bio, tautan semua
	// artikel. Dirender tema dari data penulis; kotak plugin lama sudah
	// dicabut dari isi di single.php agar tidak dobel.
	$gb_author_id   = (int) get_the_author_meta( 'ID' );
	$gb_author_name = get_the_author();
	$gb_author_bio  = get_the_author_meta( 'description', $gb_author_id );
	$gb_id_lang     = garuda_mag_is_indonesian();
	?>
	<aside class="gb-author-card" aria-label="<?php echo esc_attr( $gb_id_lang ? __( 'Tentang Penulis', 'garuda-mag' ) : __( 'About the author', 'garuda-mag' ) ); ?>">
		<?php echo get_avatar( $gb_author_id, 104, '', $gb_author_name, array( 'class' => 'gb-author-card__avatar', 'loading' => 'lazy' ) ); ?>
		<div class="gb-author-card__body">
			<span class="gb-author-card__label"><?php echo esc_html( $gb_id_lang ? __( 'Tentang Penulis', 'garuda-mag' ) : __( 'About the author', 'garuda-mag' ) ); ?></span>
			<h3 class="gb-author-card__name"><?php echo esc_html( $gb_author_name ); ?></h3>
			<?php if ( $gb_author_bio ) : ?>
				<p class="gb-author-card__bio"><?php echo esc_html( $gb_author_bio ); ?></p>
			<?php endif; ?>
			<a class="gb-author-card__more" href="<?php echo esc_url( get_author_posts_url( $gb_author_id ) ); ?>"><?php echo esc_html( $gb_id_lang ? sprintf( __( 'Lihat semua artikel %s', 'garuda-mag' ), $gb_author_name ) : sprintf( __( 'View all posts by %s', 'garuda-mag' ), $gb_author_name ) ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
	</aside>

	<?php if ( $gb_prev_post || $gb_next_post ) : ?>
		<nav class="gb-prev-next" aria-label="<?php esc_attr_e( 'Artikel sebelum dan sesudah', 'garuda-mag' ); ?>">
			<?php
			foreach ( array(
				array( __( 'Previous Post', 'garuda-mag' ), $gb_prev_post ),
				array( __( 'Next Post', 'garuda-mag' ), $gb_next_post ),
			) as $gb_nav_item ) :
				$gb_nav_label = $gb_nav_item[0];
				$gb_nav_post  = $gb_nav_item[1];
				?>
				<div class="gb-prev-next__item">
					<?php if ( $gb_nav_post ) : ?>
						<span class="gb-prev-next__label"><?php echo esc_html( $gb_nav_label ); ?></span>
						<h3 class="gb-prev-next__title">
							<a href="<?php echo esc_url( get_permalink( $gb_nav_post ) ); ?>"><?php echo esc_html( get_the_title( $gb_nav_post ) ); ?></a>
						</h3>
						<?php
						$gb_nav_categories = get_the_category( $gb_nav_post->ID );
						if ( ! empty( $gb_nav_categories ) ) :
							?>
							<a class="gb-meta__chip" href="<?php echo esc_url( get_category_link( $gb_nav_categories[0]->term_id ) ); ?>"><?php echo esc_html( $gb_nav_categories[0]->name ); ?></a>
						<?php endif; ?>
						<time class="gb-prev-next__date" datetime="<?php echo esc_attr( get_the_date( 'c', $gb_nav_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $gb_nav_post->ID ) ); ?></time>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php
	$gb_bottom_section_defs = array(
		array( 'related', __( 'Related Posts', 'garuda-mag' ), __( 'Artikel terkait', 'garuda-mag' ) ),
		array( 'recent', __( 'Recent Post', 'garuda-mag' ), __( 'Artikel terbaru', 'garuda-mag' ) ),
		array( 'also', __( 'You Might Also Like', 'garuda-mag' ), __( 'Anda mungkin juga suka', 'garuda-mag' ) ),
		array( 'editor', __( 'Editor Pick', 'garuda-mag' ), __( 'Pilihan editor', 'garuda-mag' ) ),
	);
	foreach ( $gb_bottom_section_defs as $gb_section_def ) :
		$gb_section_posts = $gb_bottom_sections[ $gb_section_def[0] ];
		if ( empty( $gb_section_posts ) ) {
			continue;
		}
		?>
		<section class="gb-related gb-bottom-section gb-bottom-section--<?php echo esc_attr( $gb_section_def[0] ); ?>" aria-label="<?php echo esc_attr( $gb_section_def[2] ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => $gb_section_def[1] ) ); ?>
			<div class="gb-related__grid">
				<?php foreach ( $gb_section_posts as $gb_section_post ) : ?>
					<?php garuda_mag_render_card( $gb_section_post, 'card-grid', array( 'heading' => 'h3', 'sizes' => '(max-width: 640px) calc(100vw - 48px), (max-width: 900px) calc((100vw - 72px) / 2), 253px' ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>
