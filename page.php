<?php
/**
 * Static page template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="wp-seo-main" class="wp-seo-main" role="main" tabindex="-1">
	<div class="wp-seo-container wp-seo-page-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-seo-article wp-seo-glass-strong' ); ?>>
				<header class="wp-seo-article-header">
					<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
					<h1 class="wp-seo-article-title"><?php echo esc_html( flash_seo_get_post_title() ); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="wp-seo-featured-media">
						<?php
						the_post_thumbnail(
							'large',
							array(
								'class'         => 'wp-seo-featured-img',
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="wp-seo-entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="wp-seo-page-links" aria-label="' . esc_attr__( 'Page navigation', 'flash-seo' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
