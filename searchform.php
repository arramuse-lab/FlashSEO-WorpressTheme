<?php
/**
 * Accessible & WebMCP-annotated search form template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_search_id = wp_unique_id( 'wp-seo-search-input-' );
?>
<form
	role="search"
	method="get"
	class="wp-seo-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_articles"
	tooldescription="<?php echo esc_attr__( 'Search published articles, tutorials and guides on this website by keyword.', 'flash-seo' ); ?>"
>
	<label class="wp-seo-sr-only" for="<?php echo esc_attr( $flash_seo_search_id ); ?>">
		<?php esc_html_e( 'Search articles', 'flash-seo' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $flash_seo_search_id ); ?>"
		class="wp-seo-search-input"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search articles…', 'flash-seo' ); ?>"
		required
	/>
	<button type="submit" class="wp-seo-btn wp-seo-search-submit">
		<?php esc_html_e( 'Search', 'flash-seo' ); ?>
	</button>
</form>
