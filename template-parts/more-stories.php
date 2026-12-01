<?php
/**
 * 4-column visual story cards above the footer (More Stories).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_opts = flash_seo_get_options();
if ( empty( $flash_seo_opts['show_more_stories'] ) ) {
	return;
}

$flash_seo_stories = get_posts(
	array(
		'numberposts'         => 4,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

if ( empty( $flash_seo_stories ) ) {
	return;
}
?>
<section class="wp-seo-more-stories" aria-labelledby="wp-seo-more-stories-heading">
	<div class="wp-seo-container">
		<h2 id="wp-seo-more-stories-heading" class="wp-seo-section-title"><?php esc_html_e( 'More Stories', 'flash-seo' ); ?></h2>
		<div class="wp-seo-story-grid">
			<?php
			foreach ( $flash_seo_stories as $story ) :
				$story_author_id = (int) $story->post_author;
				?>
				<article class="wp-seo-story-card">
					<?php if ( has_post_thumbnail( $story->ID ) ) : ?>
						<?php
						echo get_the_post_thumbnail(
							$story->ID,
							'flash-seo-story',
							array(
								'class'    => 'wp-seo-story-bg',
								'loading'  => 'lazy',
								'decoding' => 'async',
								'alt'      => esc_attr( get_the_title( $story->ID ) ),
							)
						);
						?>
					<?php endif; ?>
					<div class="wp-seo-story-scrim" aria-hidden="true"></div>
					<div class="wp-seo-story-panel">
						<h3 class="wp-seo-story-title">
							<a href="<?php echo esc_url( get_permalink( $story->ID ) ); ?>"><?php echo esc_html( get_the_title( $story->ID ) ); ?></a>
						</h3>
						<div class="wp-seo-meta">
							<?php
							$story_author_name = $story_author_id > 0 ? get_the_author_meta( 'display_name', $story_author_id ) : '';
							if ( $story_author_id > 0 && '' !== $story_author_name ) :
								?>
								<a class="wp-seo-meta-author" href="<?php echo esc_url( get_author_posts_url( $story_author_id ) ); ?>">
									<?php
									echo get_avatar(
										$story_author_id,
										26,
										'',
										'',
										array(
											'class'      => 'wp-seo-meta-avatar',
											'extra_attr' => 'loading="lazy" decoding="async" aria-hidden="true"',
										)
									);
									?>
									<span><?php echo esc_html( $story_author_name ); ?></span>
								</a>
							<?php endif; ?>
							<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $story->ID ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $story->ID ) ); ?></time>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
