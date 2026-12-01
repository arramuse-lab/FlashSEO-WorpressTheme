<?php
/**
 * Dynamic /llms.txt Markdown endpoint for Lighthouse Agentic Browsing readiness.
 *
 * @package FlashSEOCompanion
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Intercepts requests to /llms.txt cleanly across any permalink structure.
 */
function flash_seo_companion_serve_llms_txt() {
	$opts = flash_seo_companion_get_options();
	if ( empty( $opts['agentic_llms_txt'] ) ) {
		return;
	}

	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$request_path = wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
	$home_path    = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$expected     = trailingslashit( is_string( $home_path ) ? $home_path : '/' ) . 'llms.txt';

	if ( $request_path !== $expected ) {
		return;
	}

	// Yield if a physical llms.txt file exists in the web root.
	if ( defined( 'ABSPATH' ) && file_exists( ABSPATH . 'llms.txt' ) ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );

	echo flash_seo_companion_generate_llms_txt_content(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain-text Markdown endpoint built from sanitised site data.
	exit;
}
add_action( 'parse_request', 'flash_seo_companion_serve_llms_txt', 1 );

/**
 * Builds the structured llms.txt Markdown payload.
 *
 * @return string
 */
function flash_seo_companion_generate_llms_txt_content() {
	$decode    = static function ( $text ) {
		return trim( html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) );
	};
	$site_name = $decode( get_bloginfo( 'name' ) );
	$site_desc = $decode( get_bloginfo( 'description' ) );
	$lines     = array(
		'# ' . $site_name,
		'',
	);

	if ( '' !== $site_desc ) {
		$lines[] = '> ' . $site_desc;
		$lines[] = '';
	}

	$lines[] = 'Home: ' . home_url( '/' );
	$lines[] = 'RSS Feed: ' . get_bloginfo( 'rss2_url' );
	$lines[] = '';

	$pages = get_pages(
		array(
			'number'      => 10,
			'sort_column' => 'menu_order,post_title',
		)
	);
	if ( ! empty( $pages ) ) {
		$lines[] = '## Pages';
		foreach ( $pages as $page ) {
			$summary = function_exists( 'flash_seo_companion_trim_meta_text' )
				? flash_seo_companion_trim_meta_text( ! empty( $page->post_excerpt ) ? $page->post_excerpt : $page->post_content, 120 )
				: '';
			$line    = '- [' . $decode( $page->post_title ) . '](' . esc_url_raw( get_permalink( $page->ID ) ) . ')';
			if ( '' !== $summary ) {
				$line .= ': ' . $summary;
			}
			$lines[] = $line;
		}
		$lines[] = '';
	}

	$categories = get_categories(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 12,
			'hide_empty' => true,
		)
	);
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		$lines[] = '## Topics';
		foreach ( $categories as $cat ) {
			$link = get_category_link( $cat->term_id );
			if ( ! is_wp_error( $link ) ) {
				$line = '- [' . $decode( $cat->name ) . '](' . esc_url_raw( $link ) . ')';
				if ( ! empty( $cat->description ) ) {
					$line .= ': ' . $decode( $cat->description );
				}
				$lines[] = $line;
			}
		}
		$lines[] = '';
	}

	$posts = get_posts(
		array(
			'numberposts' => 20,
			'post_status' => 'publish',
			'post_type'   => 'post',
		)
	);
	if ( ! empty( $posts ) ) {
		$lines[] = '## Latest Articles';
		foreach ( $posts as $post ) {
			$summary = function_exists( 'flash_seo_companion_trim_meta_text' )
				? flash_seo_companion_trim_meta_text( ! empty( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content, 130 )
				: '';
			$line    = '- [' . $decode( $post->post_title ) . '](' . esc_url_raw( get_permalink( $post->ID ) ) . ')';
			if ( '' !== $summary ) {
				$line .= ': ' . $summary;
			}
			$lines[] = $line;
		}
		$lines[] = '';
	}

	$content = implode( "\n", $lines );

	/**
	 * Filters the generated llms.txt plain-text Markdown content.
	 *
	 * @param string $content Markdown content.
	 */
	return (string) apply_filters( 'flash_seo_companion_llms_txt_content', $content );
}
