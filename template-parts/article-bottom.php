<?php
/**
 * Bagian bawah artikel pola Garuda Mag: baris akhir mengalir alami —
 * breadcrumb judul utuh menyambung langsung teks UPDATE polos +
 * tanggal (tanpa kotak, tanpa pemisah / sesudah UPDATE) +
 * by penulis dalam aliran inline yang sama (boleh turun baris, tanpa
 * elipsis), tag-tag artikel menyatu mengalir sesudahnya — lalu tombol
 * komentar lebar kuning, komentar (formulir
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

$garuda_mag_prev_post = get_previous_post();
$garuda_mag_next_post = get_next_post();

// Tag menyatu dengan meta: mengalir inline menyambung breadcrumb /
// UPDATE / penulis, membungkus per tag di HP. Bukan blok terpisah, bukan satu baris dipaksa.
$garuda_mag_tags = get_the_tags();

// Seksi bawah artikel: Related Posts (relevan kluster), Recent Post
// (terbaru), You Might Also Like (populer), Editor Pick — dihitung
// sekali, isi antar-seksi tidak dobel (garuda_mag_article_bottom_sections).
$garuda_mag_bottom_sections = garuda_mag_article_bottom_sections();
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
		<?php if ( $garuda_mag_tags ) : ?>
			<span class="gb-endline__sep" aria-hidden="true">/</span>
			<span class="gb-endline__tags">
				<span class="gb-endline__tags-label"><?php esc_html_e( 'Tag:', 'garuda-mag' ); ?></span>
				<?php foreach ( $garuda_mag_tags as $garuda_mag_tag_index => $garuda_mag_tag ) : ?>
					<?php
					$garuda_mag_tag_link = get_tag_link( $garuda_mag_tag->term_id );
					if ( is_wp_error( $garuda_mag_tag_link ) ) {
						continue;
					}
					?>
					<?php if ( $garuda_mag_tag_index > 0 ) : ?><span class="gb-endline__sep gb-endline__sep--tag" aria-hidden="true">/</span><?php endif; ?>
					<a class="gb-endline__tag" href="<?php echo esc_url( $garuda_mag_tag_link ); ?>"><?php echo esc_html( $garuda_mag_tag->name ); ?></a>
				<?php endforeach; ?>
			</span>
		<?php endif; ?>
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
	$garuda_mag_author_id   = (int) get_the_author_meta( 'ID' );
	$garuda_mag_author_name = get_the_author();
	$garuda_mag_author_bio  = get_the_author_meta( 'description', $garuda_mag_author_id );
	$garuda_mag_id_lang     = garuda_mag_is_indonesian();
	?>
	<aside class="gb-author-card" aria-label="<?php echo esc_attr( $garuda_mag_id_lang ? __( 'Tentang Penulis', 'garuda-mag' ) : __( 'About the author', 'garuda-mag' ) ); ?>">
		<?php echo get_avatar( $garuda_mag_author_id, 104, '', $garuda_mag_author_name, array( 'class' => 'gb-author-card__avatar', 'loading' => 'lazy' ) ); ?>
		<div class="gb-author-card__body">
			<span class="gb-author-card__label"><?php echo esc_html( $garuda_mag_id_lang ? __( 'Tentang Penulis', 'garuda-mag' ) : __( 'About the author', 'garuda-mag' ) ); ?></span>
			<h3 class="gb-author-card__name"><?php echo esc_html( $garuda_mag_author_name ); ?></h3>
			<?php if ( $garuda_mag_author_bio ) : ?>
				<p class="gb-author-card__bio"><?php echo esc_html( $garuda_mag_author_bio ); ?></p>
			<?php endif; ?>
			<a class="gb-author-card__more" href="<?php echo esc_url( get_author_posts_url( $garuda_mag_author_id ) ); ?>"><?php echo esc_html( $garuda_mag_id_lang ? sprintf( __( 'Lihat semua artikel %s', 'garuda-mag' ), $garuda_mag_author_name ) : sprintf( __( 'View all posts by %s', 'garuda-mag' ), $garuda_mag_author_name ) ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
	</aside>

	<?php if ( $garuda_mag_prev_post || $garuda_mag_next_post ) : ?>
		<nav class="gb-prev-next" aria-label="<?php esc_attr_e( 'Artikel sebelum dan sesudah', 'garuda-mag' ); ?>">
			<?php
			foreach ( array(
				array( __( 'Previous Post', 'garuda-mag' ), $garuda_mag_prev_post ),
				array( __( 'Next Post', 'garuda-mag' ), $garuda_mag_next_post ),
			) as $garuda_mag_nav_item ) :
				$garuda_mag_nav_label = $garuda_mag_nav_item[0];
				$garuda_mag_nav_post  = $garuda_mag_nav_item[1];
				?>
				<div class="gb-prev-next__item">
					<?php if ( $garuda_mag_nav_post ) : ?>
						<span class="gb-prev-next__label"><?php echo esc_html( $garuda_mag_nav_label ); ?></span>
						<h3 class="gb-prev-next__title">
							<a href="<?php echo esc_url( get_permalink( $garuda_mag_nav_post ) ); ?>"><?php echo esc_html( get_the_title( $garuda_mag_nav_post ) ); ?></a>
						</h3>
						<?php
						$garuda_mag_nav_categories = get_the_category( $garuda_mag_nav_post->ID );
						$garuda_mag_nav_cat_link   = ! empty( $garuda_mag_nav_categories ) ? get_category_link( $garuda_mag_nav_categories[0]->term_id ) : '';
						if ( ! empty( $garuda_mag_nav_categories ) && ! is_wp_error( $garuda_mag_nav_cat_link ) ) :
							?>
							<a class="gb-meta__chip" href="<?php echo esc_url( $garuda_mag_nav_cat_link ); ?>"><?php echo esc_html( $garuda_mag_nav_categories[0]->name ); ?></a>
						<?php endif; ?>
						<time class="gb-prev-next__date" datetime="<?php echo esc_attr( get_the_date( 'c', $garuda_mag_nav_post ) ); ?>"><?php echo esc_html( garuda_mag_date_id( $garuda_mag_nav_post->ID ) ); ?></time>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php
	$garuda_mag_bottom_section_defs = array(
		array( 'related', __( 'Related Posts', 'garuda-mag' ), __( 'Artikel terkait', 'garuda-mag' ) ),
		array( 'recent', __( 'Recent Post', 'garuda-mag' ), __( 'Artikel terbaru', 'garuda-mag' ) ),
		array( 'also', __( 'You Might Also Like', 'garuda-mag' ), __( 'Anda mungkin juga suka', 'garuda-mag' ) ),
		array( 'editor', __( 'Editor Pick', 'garuda-mag' ), __( 'Pilihan editor', 'garuda-mag' ) ),
	);
	foreach ( $garuda_mag_bottom_section_defs as $garuda_mag_section_def ) :
		$garuda_mag_section_posts = isset( $garuda_mag_bottom_sections[ $garuda_mag_section_def[0] ] ) && is_array( $garuda_mag_bottom_sections[ $garuda_mag_section_def[0] ] )
			? $garuda_mag_bottom_sections[ $garuda_mag_section_def[0] ]
			: array();
		if ( empty( $garuda_mag_section_posts ) ) {
			continue;
		}
		?>
		<section class="gb-related gb-bottom-section gb-bottom-section--<?php echo esc_attr( $garuda_mag_section_def[0] ); ?>" aria-label="<?php echo esc_attr( $garuda_mag_section_def[2] ); ?>">
			<?php get_template_part( 'template-parts/section-head', null, array( 'title' => $garuda_mag_section_def[1] ) ); ?>
			<div class="gb-related__grid">
				<?php foreach ( $garuda_mag_section_posts as $garuda_mag_section_post ) : ?>
					<?php garuda_mag_render_card( $garuda_mag_section_post, 'card-grid', array( 'heading' => 'h3', 'sizes' => '(max-width: 640px) calc(100vw - 48px), (max-width: 900px) calc((100vw - 72px) / 2), 253px' ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>
