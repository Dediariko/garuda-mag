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

$garuda_mag_variant       = isset( $args['variant'] ) ? $args['variant'] : '';
$garuda_mag_is_overlay    = 'overlay' === $garuda_mag_variant;
$garuda_mag_is_bottom     = 'bottom' === $garuda_mag_variant;
$garuda_mag_is_compact    = 'compact' === $garuda_mag_variant;
$garuda_mag_show_category = isset( $args['show_category'] ) ? (bool) $args['show_category'] : true;
$garuda_mag_show_date     = isset( $args['show_date'] ) ? (bool) $args['show_date'] : true;
$garuda_mag_show_author   = isset( $args['show_author'] ) ? (bool) $args['show_author'] : ! $garuda_mag_is_overlay && ! $garuda_mag_is_compact;
$garuda_mag_show_comments = isset( $args['show_comments'] ) ? (bool) $args['show_comments'] : ! $garuda_mag_is_compact;

$garuda_mag_classes = 'gb-meta';
if ( $garuda_mag_variant ) {
	$garuda_mag_classes .= ' gb-meta--' . $garuda_mag_variant;
}

$garuda_mag_categories    = get_the_category();
$garuda_mag_category_link = ! empty( $garuda_mag_categories ) ? get_category_link( $garuda_mag_categories[0]->term_id ) : '';
$garuda_mag_is_update = 'article' === $garuda_mag_variant || 'bottom' === $garuda_mag_variant;
?>
<div class="<?php echo esc_attr( $garuda_mag_classes ); ?>">
	<?php if ( 'bottom' === $garuda_mag_variant ) : ?>
		<span class="gb-meta__update"><?php esc_html_e( 'UPDATE', 'garuda-mag' ); ?></span>
	<?php elseif ( 'article' === $garuda_mag_variant ) : ?>
		<span class="gb-meta__chip"><?php esc_html_e( 'Update', 'garuda-mag' ); ?></span>
	<?php elseif ( $garuda_mag_show_category && ! empty( $garuda_mag_categories ) && ! is_wp_error( $garuda_mag_category_link ) ) : ?>
		<a class="gb-meta__chip" href="<?php echo esc_url( $garuda_mag_category_link ); ?>"><?php echo esc_html( $garuda_mag_categories[0]->name ); ?></a>
	<?php endif; ?>

	<?php if ( $garuda_mag_show_date ) : ?>
		<?php // Aliran akhir: sesudah UPDATE langsung tanggal, tanpa pemisah /. ?>
		<time class="gb-meta__date" datetime="<?php echo esc_attr( $garuda_mag_is_update ? get_the_modified_date( 'c' ) : get_the_date( 'c' ) ); ?>"><?php echo esc_html( $garuda_mag_is_update ? garuda_mag_modified_date_id() : garuda_mag_date_id() ); ?></time>
	<?php endif; ?>

	<?php if ( $garuda_mag_show_author ) : ?>
		<?php if ( $garuda_mag_is_bottom ) : ?><span class="gb-endline__sep" aria-hidden="true">/</span><?php endif; ?>
		<span class="gb-meta__author">
			<?php esc_html_e( 'by', 'garuda-mag' ); ?>
			<a class="gb-meta__author-link" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
		</span>
	<?php endif; ?>

	<?php if ( $garuda_mag_show_comments ) : ?>
		<a class="gb-meta__comments" href="<?php echo esc_url( get_comments_link() ); ?>" aria-label="<?php echo esc_attr( garuda_mag_comments_link_label() ); ?>">
			<?php echo garuda_mag_comment_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG statis dari tema. ?>
			<span class="gb-meta__comment-count"><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?></span>
		</a>
	<?php endif; ?>
</div>
