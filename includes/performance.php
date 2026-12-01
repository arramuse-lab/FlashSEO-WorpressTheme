<?php
/**
 * Optional head/bloat trimming & non-singular core block CSS unloading
 * moved into Flash SEO Companion so the theme complies 100% with WordPress.org rules.
 *
 * @package FlashSEOCompanion
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Optionally trims WordPress emoji scripts and extra head links.
 */
function flash_seo_companion_trim_head_bloat() {
	$opts = flash_seo_companion_get_options();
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
add_action( 'init', 'flash_seo_companion_trim_head_bloat' );

/**
 * Optionally unloads unused Gutenberg CSS on non-singular views.
 */
function flash_seo_companion_dequeue_unused_block_styles() {
	$opts = flash_seo_companion_get_options();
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
add_action( 'wp_enqueue_scripts', 'flash_seo_companion_dequeue_unused_block_styles', 100 );
