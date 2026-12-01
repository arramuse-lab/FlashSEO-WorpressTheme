<?php
/**
 * Core Web Vitals & GTmetrix performance optimisations.
 *
 * Implements LCP image preloading + fetchpriority="high", local WOFF2 font
 * preloading, emoji script removal and conditional block stylesheet unloading
 * on non-singular listing views to minimise blocking bytes and DOM work.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Preloads the self-hosted WOFF2 variable fonts for instant text paint and 0 CLS.
 */
function flashseo_preload_fonts() {
	$opts = flashseo_get_options();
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
add_action( 'wp_head', 'flashseo_preload_fonts', 1 );

/**
 * Preloads the above-the-fold LCP featured image on singular and index/archive views.
 */
function flashseo_preload_lcp_image() {
	$opts = flashseo_get_options();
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
			$size     = 'flashseo-card';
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

	$attrs = sprintf(
		'rel="preload" as="image" href="%s" fetchpriority="high"',
		esc_url( $src[0] )
	);

	if ( $srcset ) {
		$attrs .= sprintf( ' imagesrcset="%s"', esc_attr( $srcset ) );
	}
	if ( $sizes ) {
		$attrs .= sprintf( ' imagesizes="%s"', esc_attr( $sizes ) );
	}

	echo '<link ' . $attrs . ">\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each attribute value is escaped above.
}
add_action( 'wp_head', 'flashseo_preload_lcp_image', 1 );

/**
 * Strips unnecessary WordPress emoji assets and noisy head links for leaner requests.
 */
function flashseo_trim_head_bloat() {
	$opts = flashseo_get_options();
	if ( empty( $opts['perf_disable_emojis'] ) ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'flashseo_trim_head_bloat' );

/**
 * Removes unused Gutenberg front-end CSS on archive/index/search/404 views
 * where no block content is rendered, cutting render-blocking CSS payload.
 */
function flashseo_dequeue_unused_block_styles() {
	$opts = flashseo_get_options();
	if ( empty( $opts['perf_trim_block_css'] ) || is_admin() ) {
		return;
	}

	if ( ! is_singular() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'flashseo_dequeue_unused_block_styles', 100 );
