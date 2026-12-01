<?php
/**
 * Accessible comments template (100% wp-seo-* classes).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="wp-seo-comments wp-seo-glass" aria-label="<?php esc_attr_e( 'Comments', 'flash-seo' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="wp-seo-comments-title">
			<?php
			$flash_seo_comment_count = (int) get_comments_number();
			printf(
				/* translators: 1: Comment count, 2: Post title. */
				esc_html( _n( '%1$s Comment on “%2$s”', '%1$s Comments on “%2$s”', $flash_seo_comment_count, 'flash-seo' ) ),
				esc_html( number_format_i18n( $flash_seo_comment_count ) ),
				esc_html( get_the_title() )
			);
			?>
		</h2>

		<ol class="wp-seo-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => __( 'Older Comments', 'flash-seo' ),
				'next_text' => __( 'Newer Comments', 'flash-seo' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="wp-seo-comments-closed"><?php esc_html_e( 'Comments are closed.', 'flash-seo' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h2 id="reply-title" class="wp-seo-reply-title">',
			'title_reply_after'  => '</h2>',
			'class_submit'       => 'wp-seo-btn',
		)
	);
	?>
</section>
