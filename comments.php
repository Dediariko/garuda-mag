<?php
/**
 * Komentar bawaan WordPress, tampilan sederhana sejalan tema.
 *
 * @package Garuda_Mag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<?php $garuda_mag_id_lang = garuda_mag_is_indonesian(); ?>
<section class="gb-comments" id="comments" aria-label="<?php echo esc_attr( $garuda_mag_id_lang ? __( 'Komentar', 'garuda-mag' ) : __( 'Comments', 'garuda-mag' ) ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="gb-comments__title">
			<?php
			printf(
				/* translators: %s: jumlah komentar. */
				esc_html( $garuda_mag_id_lang
					? _n( '%s Komentar', '%s Komentar', get_comments_number(), 'garuda-mag' )
					: _n( '%s Comment', '%s Comments', get_comments_number(), 'garuda-mag' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="gb-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 0,
					'callback'    => 'garuda_mag_slim_comment',
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => $garuda_mag_id_lang ? __( '&larr; Sebelumnya', 'garuda-mag' ) : __( '&larr; Previous', 'garuda-mag' ),
				'next_text' => $garuda_mag_id_lang ? __( 'Berikutnya &rarr;', 'garuda-mag' ) : __( 'Next &rarr;', 'garuda-mag' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="gb-comments__closed"><?php echo esc_html( $garuda_mag_id_lang ? __( 'Komentar ditutup.', 'garuda-mag' ) : __( 'Comments are closed.', 'garuda-mag' ) ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'   => 'gb-comment-form',
			'class_submit' => 'gb-comment-form__submit',
			'title_reply'  => $garuda_mag_id_lang ? __( 'Tinggalkan Komentar', 'garuda-mag' ) : __( 'Leave a Comment', 'garuda-mag' ),
			'label_submit' => $garuda_mag_id_lang ? __( 'Kirim Komentar', 'garuda-mag' ) : __( 'Post Comment', 'garuda-mag' ),
		)
	);
	?>
</section>
