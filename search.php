<?php
/**
 * Search results template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="wp-seo-main" class="wp-seo-main" role="main">
	<div class="wp-seo-container">
		<header class="wp-seo-archive-header wp-seo-glass">
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<h1 class="wp-seo-archive-title">
				<?php
				printf(
					/* translators: %s: Search query. */
					esc_html__( 'Search results for: “%s”', 'flashseo' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<div class="wp-seo-archive-search">
				<?php get_search_form(); ?>
			</div>
		</header>
	</div>

	<div class="wp-seo-container wp-seo-layout">
		<div class="wp-seo-content">
			<?php if ( have_posts() ) : ?>
				<div class="wp-seo-post-list">
					<?php
					$flashseo_idx = 0;
					while ( have_posts() ) :
						the_post();
						get_template_part(
							'template-parts/post-card',
							null,
							array( 'is_lcp' => ( 0 === $flashseo_idx ) )
						);
						++$flashseo_idx;
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 2,
						'prev_text'          => __( 'Previous', 'flashseo' ),
						'next_text'          => __( 'Next', 'flashseo' ),
						'screen_reader_text' => __( 'Search results navigation', 'flashseo' ),
						'class'              => 'wp-seo-pagination',
					)
				);
				?>
			<?php else : ?>
				<section class="wp-seo-empty wp-seo-glass">
					<h2><?php esc_html_e( 'No matching articles found', 'flashseo' ); ?></h2>
					<p><?php esc_html_e( 'Try another keyword or explore the latest stories in the sidebar.', 'flashseo' ); ?></p>
				</section>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
