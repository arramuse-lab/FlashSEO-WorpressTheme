<?php
/**
 * Horizontal editorial post card (LCP-aware: post #0 loads eagerly with fetchpriority="high").
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_is_lcp     = ! empty( $args['is_lcp'] );
$flash_seo_has_thumb  = has_post_thumbnail();
$flash_seo_categories = get_the_category();
$flash_seo_author_id  = (int) get_the_author_meta( 'ID' );
$flash_seo_post_title = flash_seo_get_post_title();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-seo-card wp-seo-glass' . ( $flash_seo_has_thumb ? '' : ' wp-seo-card-no-media' ) ); ?>>
	<?php if ( $flash_seo_has_thumb ) : ?>
		<a class="wp-seo-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $flash_seo_post_title ); ?>">
			<?php
			$flash_seo_img_attrs = array(
				'class'    => 'wp-seo-card-img',
				'loading'  => $flash_seo_is_lcp ? 'eager' : 'lazy',
				'decoding' => $flash_seo_is_lcp ? 'sync' : 'async',
			);
			if ( $flash_seo_is_lcp ) {
				$flash_seo_img_attrs['fetchpriority'] = 'high';
			}
			the_post_thumbnail( 'flash-seo-card', $flash_seo_img_attrs );
			?>
		</a>
	<?php endif; ?>

	<div class="wp-seo-card-body">
		<?php if ( is_sticky() || ( ! empty( $flash_seo_categories ) && ! is_wp_error( $flash_seo_categories ) ) ) : ?>
			<div class="wp-seo-pills">
				<?php if ( is_sticky() ) : ?>
					<span class="wp-seo-pill wp-seo-pill-sticky"><?php esc_html_e( 'Featured', 'flash-seo' ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $flash_seo_categories ) && ! is_wp_error( $flash_seo_categories ) ) : ?>
					<a class="wp-seo-pill" href="<?php echo esc_url( get_category_link( $flash_seo_categories[0]->term_id ) ); ?>">
						<?php echo esc_html( $flash_seo_categories[0]->name ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<h2 class="wp-seo-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( $flash_seo_post_title ); ?></a>
		</h2>

		<p class="wp-seo-card-excerpt">
			<?php
			$flash_seo_excerpt = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 22, '…' );
			echo esc_html( $flash_seo_excerpt );
			?>
		</p>

		<div class="wp-seo-meta">
			<?php
			$flash_seo_author_name = $flash_seo_author_id > 0 ? get_the_author_meta( 'display_name', $flash_seo_author_id ) : '';
			if ( $flash_seo_author_id > 0 && '' !== $flash_seo_author_name ) :
				?>
				<a class="wp-seo-meta-author" href="<?php echo esc_url( get_author_posts_url( $flash_seo_author_id ) ); ?>">
					<?php
					echo get_avatar(
						$flash_seo_author_id,
						28,
						'',
						'',
						array(
							'class'      => 'wp-seo-meta-avatar',
							'extra_attr' => 'loading="lazy" decoding="async" aria-hidden="true"',
						)
					);
					?>
					<span><?php echo esc_html( $flash_seo_author_name ); ?></span>
				</a>
			<?php endif; ?>
			<a class="wp-seo-date-link" href="<?php the_permalink(); ?>"><time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time></a>
			<span class="wp-seo-read-time"><?php echo esc_html( flash_seo_reading_time() ); ?></span>
		</div>
	</div>
</article>
