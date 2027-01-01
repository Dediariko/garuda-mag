<?php
/**
 * Baris meta kartu/artikel: chip kategori, tanggal Indonesia,
 * "by penulis", dan ikon + angka komentar (biru).
 *
 * $args: variant ''|'overlay'|'center'|'compact'|'article'|'bottom'
 *        ('article': chip Update; 'bottom': teks UPDATE polos tanpa
 *        kotak dan tanpa pemisah / sebelum tanggal; bukan nama kategori),
 *        show_category, show_date, show_author, show_comments (bool).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_variant       = isset( $args['variant'] ) ? $args['variant'] : '';
$gb_is_overlay    = 'overlay' === $gb_variant;
$gb_is_bottom     = 'bottom' === $gb_variant;
$gb_is_compact    = 'compact' === $gb_variant;
$gb_show_category = isset( $args['show_category'] ) ? (bool) $args['show_category'] : true;
$gb_show_date     = isset( $args['show_date'] ) ? (bool) $args['show_date'] : true;
$gb_show_author   = isset( $args['show_author'] ) ? (bool) $args['show_author'] : ! $gb_is_overlay && ! $gb_is_compact;
$gb_show_comments = isset( $args['show_comments'] ) ? (bool) $args['show_comments'] : ! $gb_is_compact;

$gb_classes = 'gb-meta';
if ( $gb_variant ) {
	$gb_classes .= ' gb-meta--' . $gb_variant;
}

$gb_categories = get_the_category();
$gb_is_update = 'article' === $gb_variant || 'bottom' === $gb_variant;
?>
<div class="<?php echo esc_attr( $gb_classes ); ?>">
	<?php if ( 'bottom' === $gb_variant ) : ?>
		<span class="gb-meta__update"><?php esc_html_e( 'UPDATE', 'garuda-mag' ); ?></span>
	<?php elseif ( 'article' === $gb_variant ) : ?>
		<span class="gb-meta__chip"><?php esc_html_e( 'Update', 'garuda-mag' ); ?></span>
	<?php elseif ( $gb_show_category && ! empty( $gb_categories ) ) : ?>
		<a class="gb-meta__chip" href="<?php echo esc_url( get_category_link( $gb_categories[0]->term_id ) ); ?>"><?php echo esc_html( $gb_categories[0]->name ); ?></a>
	<?php endif; ?>

	<?php if ( $gb_show_date ) : ?>
		<?php // Aliran akhir: sesudah UPDATE langsung tanggal, tanpa pemisah /. ?>
		<time class="gb-meta__date" datetime="<?php echo esc_attr( $gb_is_update ? get_the_modified_date( 'c' ) : get_the_date( 'c' ) ); ?>"><?php echo esc_html( $gb_is_update ? garuda_mag_modified_date_id() : garuda_mag_date_id() ); ?></time>
	<?php endif; ?>

	<?php if ( $gb_show_author ) : ?>
		<?php if ( $gb_is_bottom ) : ?><span class="gb-endline__sep" aria-hidden="true">/</span><?php endif; ?>
		<span class="gb-meta__author">
			<?php esc_html_e( 'by', 'garuda-mag' ); ?>
			<a class="gb-meta__author-link" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
		</span>
	<?php endif; ?>

	<?php if ( $gb_show_comments ) : ?>
		<a class="gb-meta__comments" href="<?php echo esc_url( get_comments_link() ); ?>" aria-label="<?php echo esc_attr( garuda_mag_comments_link_label() ); ?>">
			<?php echo garuda_mag_comment_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema. ?>
			<span class="gb-meta__comment-count"><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?></span>
		</a>
	<?php endif; ?>
</div>
