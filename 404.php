<?php
/**
 * 404 Not Found template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="wp-seo-main" class="wp-seo-main" role="main" tabindex="-1">
	<div class="wp-seo-container wp-seo-404-wrap">
		<section class="wp-seo-404 wp-seo-glass" aria-labelledby="wp-seo-404-title">
			<p class="wp-seo-404-code" aria-hidden="true">404</p>
			<h1 id="wp-seo-404-title" class="wp-seo-404-title"><?php esc_html_e( 'Page not found', 'flash-seo' ); ?></h1>
			<p class="wp-seo-404-desc"><?php esc_html_e( 'The page you requested may have been moved, removed or never existed. Try searching below or return to the homepage.', 'flash-seo' ); ?></p>
			<div class="wp-seo-404-search">
				<?php get_search_form(); ?>
			</div>
			<a class="wp-seo-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to Home', 'flash-seo' ); ?>
			</a>
		</section>
	</div>
</main>
<?php
get_footer();
