<?php
/**
 * Main blog index template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="wp-seo-main" class="wp-seo-main" role="main" tabindex="-1">
	<div class="wp-seo-container wp-seo-layout">
		<div class="wp-seo-content">
			<?php if ( is_home() && ( is_paged() || ! is_front_page() ) ) : ?>
				<header class="wp-seo-archive-header wp-seo-glass">
					<h1 class="wp-seo-archive-title">
						<?php
						$flash_seo_blog_title = ! is_front_page() ? single_post_title( '', false ) : get_bloginfo( 'name' );
						if ( '' === trim( (string) $flash_seo_blog_title ) ) {
							$flash_seo_blog_title = get_bloginfo( 'name' );
						}
						if ( is_paged() ) {
							printf(
								/* translators: 1: Blog title, 2: Page number. */
								esc_html__( '%1$s — Page %2$d', 'flash-seo' ),
								esc_html( $flash_seo_blog_title ),
								(int) max( 1, get_query_var( 'paged' ) )
							);
						} else {
							echo esc_html( $flash_seo_blog_title );
						}
						?>
					</h1>
				</header>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="wp-seo-post-list">
					<?php
					$flash_seo_idx = 0;
					while ( have_posts() ) :
						the_post();
						get_template_part(
							'template-parts/post-card',
							null,
							array( 'is_lcp' => ( 0 === $flash_seo_idx ) )
						);
						++$flash_seo_idx;
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 2,
						'prev_text'          => __( 'Previous', 'flash-seo' ),
						'next_text'          => __( 'Next', 'flash-seo' ),
						'screen_reader_text' => __( 'Posts navigation', 'flash-seo' ),
						'class'              => 'wp-seo-pagination',
					)
				);
				?>
			<?php else : ?>
				<section class="wp-seo-empty wp-seo-glass">
					<h2><?php esc_html_e( 'No posts published yet', 'flash-seo' ); ?></h2>
					<p><?php esc_html_e( 'Publish your first article to populate this feed.', 'flash-seo' ); ?></p>
				</section>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>

	<?php get_template_part( 'template-parts/more-stories' ); ?>
</main>
<?php
get_footer();
