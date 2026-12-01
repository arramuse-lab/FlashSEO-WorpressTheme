<?php
/**
 * Presentational breadcrumb trail builder for templates.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds an ordered list of breadcrumb trail items for the current view.
 *
 * @return array<int,array{name:string,item?:string}>
 */
function flash_seo_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'flash-seo' ),
			'item' => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$post_id    = get_queried_object_id();
		$categories = get_the_category( $post_id );
		if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
			$primary   = $categories[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category', 'taxonomy' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor instanceof WP_Term ) {
					$link = get_term_link( $ancestor );
					if ( ! is_wp_error( $link ) ) {
						$items[] = array(
							'name' => $ancestor->name,
							'item' => $link,
						);
					}
				}
			}
			$primary_link = get_term_link( $primary );
			if ( ! is_wp_error( $primary_link ) ) {
				$items[] = array(
					'name' => $primary->name,
					'item' => $primary_link,
				);
			}
		}

		$items[] = array(
			'name' => wp_strip_all_tags( flash_seo_get_post_title( $post_id ) ),
			'item' => get_permalink( $post_id ),
		);
	} elseif ( is_page() ) {
		$page_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $page_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'name' => wp_strip_all_tags( flash_seo_get_post_title( $ancestor_id ) ),
				'item' => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'name' => wp_strip_all_tags( flash_seo_get_post_title( $page_id ) ),
			'item' => get_permalink( $page_id ),
		);
	} elseif ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$post_type = get_post_type( $post_id );
		$pto       = $post_type ? get_post_type_object( $post_type ) : null;
		if ( $pto && ! empty( $pto->has_archive ) ) {
			$archive_link = get_post_type_archive_link( $post_type );
			if ( $archive_link ) {
				$items[] = array(
					'name' => $pto->labels->name,
					'item' => $archive_link,
				);
			}
		}
		$items[] = array(
			'name' => wp_strip_all_tags( flash_seo_get_post_title( $post_id ) ),
			'item' => get_permalink( $post_id ),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				if ( $ancestor instanceof WP_Term ) {
					$link = get_term_link( $ancestor );
					if ( ! is_wp_error( $link ) ) {
						$items[] = array(
							'name' => $ancestor->name,
							'item' => $link,
						);
					}
				}
			}
			$link    = get_term_link( $term );
			$items[] = array(
				'name' => $term->name,
				'item' => ! is_wp_error( $link ) ? $link : '',
			);
		}
	} elseif ( is_author() ) {
		$author_id = get_queried_object_id();
		$items[]   = array(
			'name' => get_the_author_meta( 'display_name', $author_id ),
			'item' => get_author_posts_url( $author_id ),
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'name' => sprintf(
				/* translators: %s: Search query. */
				__( 'Search: %s', 'flash-seo' ),
				get_search_query()
			),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_archive_title() ),
		);
	}

	return $items;
}
