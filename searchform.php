<?php
/**
 * Formulir pencarian tema (dipakai get_search_form() di semua lokasi).
 *
 * Varian lewat argumen get_search_form(): 'gb_variant' => 'overlay' untuk
 * panel pencarian header, 'archive' untuk sidebar arsip, bawaan untuk
 * halaman 404/pencarian/widget. 'gb_label' mengganti teks label.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_variant = isset( $args['gb_variant'] ) ? (string) $args['gb_variant'] : '';
$gb_label   = isset( $args['gb_label'] ) && '' !== $args['gb_label']
	? (string) $args['gb_label']
	: __( 'Cari artikel', 'garuda-mag' );
$gb_input_id = wp_unique_id( 'gb-search-input-' );
$gb_is_id    = garuda_mag_is_indonesian();

if ( 'overlay' === $gb_variant ) :
	?>
	<form class="gb-search-overlay__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="gb-sr-only" for="<?php echo esc_attr( $gb_input_id ); ?>"><?php echo esc_html( $gb_label ); ?></label>
		<div class="gb-search-overlay__row">
			<input class="gb-search-overlay__input" id="<?php echo esc_attr( $gb_input_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $gb_is_id ? 'Cari' : 'Search' ); ?>" autocomplete="off">
			<button class="gb-search-overlay__submit" type="submit" aria-label="<?php esc_attr_e( 'Cari', 'garuda-mag' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
		</div>
	</form>
	<?php
else :
	$gb_form_class = 'archive' === $gb_variant
		? 'gb-search-form gb-archive-side__search'
		: 'gb-search-form';
	?>
	<form class="<?php echo esc_attr( $gb_form_class ); ?>" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="gb-search-form__label" for="<?php echo esc_attr( $gb_input_id ); ?>"><?php echo esc_html( $gb_label ); ?></label>
		<div class="gb-search-form__row">
			<input class="gb-search-form__input" id="<?php echo esc_attr( $gb_input_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Ketik kata kunci…', 'garuda-mag' ); ?>">
			<button class="gb-search-form__submit" type="submit"><?php esc_html_e( 'Cari', 'garuda-mag' ); ?></button>
		</div>
	</form>
	<?php
endif;
