<?php
/**
 * Bagikan di bawah artikel saja (varian bottom: Facebook, X, Telegram,
 * salin tautan).
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_share_variant = isset( $args['variant'] ) ? $args['variant'] : '';
$gb_share_url   = rawurlencode( get_permalink() );
$gb_share_title = rawurlencode( get_the_title() );

$gb_share_links = array(
	array(
		'label' => 'Facebook',
		'class' => 'facebook',
		'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $gb_share_url,
		'icon'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
	),
	array(
		'label' => 'X',
		'class' => 'x',
		'url'   => 'https://twitter.com/intent/tweet?url=' . $gb_share_url . '&text=' . $gb_share_title,
		'icon'  => '<path d="M4 4l16 16M20 4L4 20"/>',
	),
	array(
		'label' => 'WhatsApp',
		'class' => 'whatsapp',
		'url'   => 'https://wa.me/?text=' . $gb_share_title . '%20' . $gb_share_url,
		'icon'  => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
	),
	array(
		'label' => 'Telegram',
		'class' => 'telegram',
		'url'   => 'https://t.me/share/url?url=' . $gb_share_url . '&text=' . $gb_share_title,
		'icon'  => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
	),
);
if ( 'bottom' === $gb_share_variant ) {
	// Bawah artikel pola Garuda: Facebook, X, Telegram, salin tautan.
	$gb_share_links = array_values(
		array_filter(
			$gb_share_links,
			static function ( $gb_link ) {
				return 'whatsapp' !== $gb_link['class'];
			}
		)
	);
}
?>
<div class="gb-share<?php echo 'bottom' === $gb_share_variant ? ' gb-share--bottom' : ''; ?>" role="group" aria-label="<?php esc_attr_e( 'Bagikan artikel ini', 'garuda-mag' ); ?>">
	<span class="gb-share__label"><?php esc_html_e( 'Bagikan', 'garuda-mag' ); ?></span>
	<ul class="gb-share__list">
		<?php foreach ( $gb_share_links as $gb_link ) : ?>
			<li class="gb-share__item">
				<a class="gb-share__btn gb-share__btn--<?php echo esc_attr( $gb_link['class'] ); ?>" href="<?php echo esc_url( $gb_link['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: nama platform. */ __( 'Bagikan ke %s', 'garuda-mag' ), $gb_link['label'] ) ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo $gb_link['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- path SVG statis dari tema. ?></svg>
				</a>
			</li>
		<?php endforeach; ?>
		<li class="gb-share__item">
			<button type="button" class="gb-share__btn gb-share__btn--copy" data-gb-copy-link="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Salin tautan artikel', 'garuda-mag' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
			</button>
		</li>
	</ul>
</div>
