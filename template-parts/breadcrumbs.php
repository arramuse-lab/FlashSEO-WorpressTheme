<?php
/**
 * Semantic accessible breadcrumbs matching the Schema.org BreadcrumbList trail.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'flashseo_get_breadcrumb_items' ) ) {
	return;
}

$flashseo_crumbs = flashseo_get_breadcrumb_items();
if ( empty( $flashseo_crumbs ) ) {
	return;
}
$flashseo_last_index = count( $flashseo_crumbs ) - 1;
?>
<nav class="wp-seo-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'flashseo' ); ?>">
	<ol class="wp-seo-breadcrumbs-list">
		<?php foreach ( $flashseo_crumbs as $index => $crumb ) : ?>
			<li class="wp-seo-breadcrumbs-item">
				<?php if ( $index === $flashseo_last_index || empty( $crumb['item'] ) ) : ?>
					<span aria-current="page"><?php echo esc_html( $crumb['name'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $crumb['item'] ); ?>"><?php echo esc_html( $crumb['name'] ); ?></a>
					<span class="wp-seo-breadcrumbs-sep" aria-hidden="true">/</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
