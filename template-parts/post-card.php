<?php
/**
 * Horizontal editorial post card (LCP-aware: post #0 loads eagerly with fetchpriority="high").
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flashseo_is_lcp     = ! empty( $args['is_lcp'] );
$flashseo_has_thumb  = has_post_thumbnail();
$flashseo_categories = get_the_category();
$flashseo_author_id  = (int) get_the_author_meta( 'ID' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-seo-card wp-seo-glass' . ( $flashseo_has_thumb ? '' : ' wp-seo-card-no-media' ) ); ?>>
	<?php if ( $flashseo_has_thumb ) : ?>
		<a class="wp-seo-card-media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<?php
			$flashseo_img_attrs = array(
				'class'    => 'wp-seo-card-img',
				'loading'  => $flashseo_is_lcp ? 'eager' : 'lazy',
				'decoding' => $flashseo_is_lcp ? 'sync' : 'async',
			);
			if ( $flashseo_is_lcp ) {
				$flashseo_img_attrs['fetchpriority'] = 'high';
			}
			the_post_thumbnail( 'flashseo-card', $flashseo_img_attrs );
			?>
		</a>
	<?php endif; ?>

	<div class="wp-seo-card-body">
		<?php if ( ! empty( $flashseo_categories ) && ! is_wp_error( $flashseo_categories ) ) : ?>
			<div class="wp-seo-pills">
				<a class="wp-seo-pill" href="<?php echo esc_url( get_category_link( $flashseo_categories[0]->term_id ) ); ?>">
					<?php echo esc_html( $flashseo_categories[0]->name ); ?>
				</a>
			</div>
		<?php endif; ?>

		<h2 class="wp-seo-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="wp-seo-card-excerpt">
			<?php
			$flashseo_excerpt = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 22, '…' );
			echo esc_html( $flashseo_excerpt );
			?>
		</p>

		<div class="wp-seo-meta">
			<?php
			$flashseo_author_name = $flashseo_author_id > 0 ? get_the_author_meta( 'display_name', $flashseo_author_id ) : '';
			if ( $flashseo_author_id > 0 && '' !== $flashseo_author_name ) :
				?>
				<a class="wp-seo-meta-author" href="<?php echo esc_url( get_author_posts_url( $flashseo_author_id ) ); ?>">
					<?php
					echo get_avatar(
						$flashseo_author_id,
						28,
						'',
						'',
						array(
							'class'      => 'wp-seo-meta-avatar',
							'extra_attr' => 'loading="lazy" decoding="async" aria-hidden="true"',
						)
					);
					?>
					<span><?php echo esc_html( $flashseo_author_name ); ?></span>
				</a>
			<?php endif; ?>
			<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
			<span class="wp-seo-read-time"><?php echo esc_html( flashseo_reading_time() ); ?></span>
		</div>
	</div>
</article>
