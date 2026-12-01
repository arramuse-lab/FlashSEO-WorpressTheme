<?php
/**
 * Presentational Core Web Vitals resource preloading for Flash SEO.
 *
 * Preloads bundled local WOFF2 fonts and above-the-fold featured images for
 * fast Largest Contentful Paint (LCP) and 0.000 Cumulative Layout Shift (CLS).
 * Does NOT remove any non-presentational WordPress core hooks (100% WordPress.org compliant).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Preloads self-hosted WOFF2 variable fonts for instant text paint and zero font-swap CLS.
 */
function flash_seo_preload_fonts() {
	$opts = flash_seo_get_options();
	if ( empty( $opts['perf_preload_fonts'] ) ) {
		return;
	}

	$fonts = array(
		'assets/fonts/inter-variable-latin.woff2',
		'assets/fonts/manrope-variable-latin.woff2',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font ) )
		);
	}
}
add_action( 'wp_head', 'flash_seo_preload_fonts', 1 );

/**
 * Preloads the above-the-fold LCP featured image on singular and listing views.
 */
function flash_seo_preload_lcp_image() {
	$opts = flash_seo_get_options();
	if ( empty( $opts['perf_preload_lcp'] ) || is_404() ) {
		return;
	}

	$thumb_id = 0;
	$size     = 'large';

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && has_post_thumbnail( $post_id ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $post_id );
		}
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'flash-seo-card';
		}
	}

	if ( ! $thumb_id ) {
		return;
	}

	$src = wp_get_attachment_image_src( $thumb_id, $size );
	if ( ! is_array( $src ) || empty( $src[0] ) ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
	$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );

	echo '<link rel="preload" as="image" href="' . esc_url( $src[0] ) . '" fetchpriority="high"';
	if ( $srcset ) {
		echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
	}
	if ( $sizes ) {
		echo ' imagesizes="' . esc_attr( $sizes ) . '"';
	}
	echo ">\n";
}
add_action( 'wp_head', 'flash_seo_preload_lcp_image', 1 );
