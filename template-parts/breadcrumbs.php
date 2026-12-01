<?php
/**
 * Semantic accessible breadcrumbs matching the Schema.org BreadcrumbList trail.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'flash_seo_get_breadcrumb_items' ) ) {
	return;
}

$flash_seo_crumbs = flash_seo_get_breadcrumb_items();
if ( empty( $flash_seo_crumbs ) ) {
	return;
}
$flash_seo_last_index = count( $flash_seo_crumbs ) - 1;
?>
<nav class="wp-seo-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'flash-seo' ); ?>">
	<ol class="wp-seo-breadcrumbs-list">
		<?php foreach ( $flash_seo_crumbs as $flash_seo_index => $flash_seo_crumb ) : ?>
			<li class="wp-seo-breadcrumbs-item">
				<?php if ( $flash_seo_index === $flash_seo_last_index || empty( $flash_seo_crumb['item'] ) ) : ?>
					<span aria-current="page"><?php echo esc_html( $flash_seo_crumb['name'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $flash_seo_crumb['item'] ); ?>"><?php echo esc_html( $flash_seo_crumb['name'] ); ?></a>
					<span class="wp-seo-breadcrumbs-sep" aria-hidden="true">/</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
