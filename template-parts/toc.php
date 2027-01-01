<?php
/**
 * Daftar isi pola Garuda Lite.
 *
 * - Desktop (>=1025px): daftar "Daftar Isi" di atas sidebar kanan
 *   (varian 'side', dipanggil sidebar.php), penanda aktif scrollspy.
 * - HP/tablet (<=1024px): tombol tab menempel di tepi kanan layar
 *   (tengah vertikal) + panel meluncur dari kanan berisi daftar yang
 *   sama (varian 'panel', dipanggil single.php sesudah artikel).
 *   Daftar panel dirender server-side di dalam slot, tidak menunggu
 *   clone JavaScript saat tombol diklik (panel kosong, 30 Des 2026).
 * Daftar dibangun server-side dari H2/H3 struktur artikel
 * (garuda_mag_toc_items; heading embed/FAQ tidak masuk), penomoran
 * hierarkis ala Garuda Lite: H2 = 1. 2. 3. ...; H3 = 4.1, 4.2, ...
 * Tampil bila minimal 2 heading.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_toc_items = garuda_mag_toc_items();
if ( count( $gb_toc_items ) < 2 ) {
	return;
}
$gb_toc_variant = isset( $args['variant'] ) ? $args['variant'] : 'panel';

// Penomoran hierarkis.
$gb_toc_main = 0;
$gb_toc_sub  = 0;
foreach ( $gb_toc_items as $gb_i => $gb_item ) {
	if ( 3 === (int) $gb_item['level'] ) {
		$gb_toc_sub++;
		$gb_toc_items[ $gb_i ]['num'] = $gb_toc_main > 0
			? $gb_toc_main . '.' . $gb_toc_sub
			: $gb_toc_sub . '.';
	} else {
		$gb_toc_main++;
		$gb_toc_sub                   = 0;
		$gb_toc_items[ $gb_i ]['num'] = $gb_toc_main . '.';
	}
	// Judul yang sudah bernomor manual ("1. Indra...") tidak didobel
	// nomor daftar isi; teks tampilan saja, heading asli tidak berubah.
	$gb_toc_items[ $gb_i ]['text'] = preg_replace( '/^\d+[.)]\s+/', '', $gb_toc_items[ $gb_i ]['text'] );
}

if ( 'side' === $gb_toc_variant ) :
	?>
	<nav class="gb-toc-side" aria-label="<?php esc_attr_e( 'Daftar isi artikel', 'garuda-mag' ); ?>">
		<p class="gb-toc-side__title"><?php esc_html_e( 'Daftar Isi', 'garuda-mag' ); ?></p>
		<ol class="gb-toc-list">
			<?php foreach ( $gb_toc_items as $gb_item ) : ?>
				<li class="gb-toc-list__item<?php echo 3 === (int) $gb_item['level'] ? ' gb-toc-list__item--sub' : ''; ?>">
					<a class="gb-toc-list__link" data-gb-toc-link href="#<?php echo esc_attr( $gb_item['id'] ); ?>"><span class="gb-toc-list__num" aria-hidden="true"><?php echo esc_html( $gb_item['num'] ); ?></span><span><?php echo esc_html( $gb_item['text'] ); ?></span></a>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
	return;
endif;
?>
<button type="button" class="gb-toc-btn" data-gb-toc-open aria-label="<?php esc_attr_e( 'Buka daftar isi', 'garuda-mag' ); ?>" aria-expanded="false" aria-controls="gb-toc-panel">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M8 6h13M8 12h13M8 18h13"/><circle cx="3.5" cy="6" r="1.3" fill="currentColor" stroke="none"/><circle cx="3.5" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="3.5" cy="18" r="1.3" fill="currentColor" stroke="none"/></svg>
</button>
<div class="gb-toc-overlay" data-gb-toc-overlay></div>
<div class="gb-toc-panel" id="gb-toc-panel" data-gb-toc-panel role="navigation" aria-label="<?php esc_attr_e( 'Daftar isi artikel', 'garuda-mag' ); ?>" inert>
	<div class="gb-toc-panel__head">
		<p class="gb-toc-panel__title"><?php esc_html_e( 'Daftar Isi', 'garuda-mag' ); ?></p>
		<button type="button" class="gb-toc-panel__close" data-gb-toc-close aria-label="<?php esc_attr_e( 'Tutup daftar isi', 'garuda-mag' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>
		</button>
	</div>
	<div data-gb-toc-slot>
		<ol class="gb-toc-list">
			<?php foreach ( $gb_toc_items as $gb_item ) : ?>
				<li class="gb-toc-list__item<?php echo 3 === (int) $gb_item['level'] ? ' gb-toc-list__item--sub' : ''; ?>">
					<a class="gb-toc-list__link" data-gb-toc-link href="#<?php echo esc_attr( $gb_item['id'] ); ?>"><span class="gb-toc-list__num" aria-hidden="true"><?php echo esc_html( $gb_item['num'] ); ?></span><span><?php echo esc_html( $gb_item['text'] ); ?></span></a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</div>
