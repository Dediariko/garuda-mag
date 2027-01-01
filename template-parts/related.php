<?php
/**
 * Related Posts: artikel paling relevan kluster/kategori (grid 6 kartu).
 * Dipakai article-bottom.php sebagai satu-satunya seksi related;
 * hasil garuda_mag_related_posts() dihitung sekali dan di-cache.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_related = garuda_mag_related_posts( 6 );
if ( empty( $gb_related ) ) {
	return;
}
?>
<section class="gb-related" aria-label="<?php esc_attr_e( 'Artikel terkait', 'garuda-mag' ); ?>">
	<?php get_template_part( 'template-parts/section-head', null, array( 'title' => __( 'Related Posts', 'garuda-mag' ) ) ); ?>
	<div class="gb-related__grid">
		<?php foreach ( $gb_related as $gb_related_post ) : ?>
			<?php garuda_mag_render_card( $gb_related_post, 'card-grid', array( 'heading' => 'h3', 'sizes' => '(max-width: 640px) calc(100vw - 48px), (max-width: 900px) calc((100vw - 72px) / 2), 253px' ) ); ?>
		<?php endforeach; ?>
	</div>
</section>
