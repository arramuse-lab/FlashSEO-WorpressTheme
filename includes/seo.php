<?php
/**
 * Technical SEO, social metadata, Schema.org @graph JSON-LD and
 * WooCommerce MerchantReturnPolicy enrichment.
 *
 * Automatically yields whenever Yoast SEO, Rank Math, All in One SEO,
 * SEOPress or The SEO Framework is active so there are never duplicate
 * meta tags or conflicting structured data.
 *
 * @package FlashSEOCompanion
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Checks whether a dedicated third-party SEO plugin is active.
 *
 * @return bool
 */
function flash_seo_companion_has_seo_plugin() {
	$detected = (
		defined( 'WPSEO_VERSION' ) ||
		class_exists( 'WPSEO_Frontend', false ) ||
		defined( 'RANK_MATH_VERSION' ) ||
		class_exists( 'RankMath', false ) ||
		defined( 'AIOSEO_VERSION' ) ||
		function_exists( 'aioseo' ) ||
		defined( 'SEOPRESS_VERSION' ) ||
		function_exists( 'seopress_init' ) ||
		defined( 'THE_SEO_FRAMEWORK_VERSION' ) ||
		function_exists( 'the_seo_framework' )
	);

	/**
	 * Filters whether Flash SEO detected an active third-party SEO plugin.
	 *
	 * @param bool $detected True when a supported SEO plugin is active.
	 */
	return (bool) apply_filters( 'flash_seo_companion_has_seo_plugin', $detected );
}

/**
 * Determines whether the theme's built-in Technical SEO output should run.
 *
 * @return bool
 */
function flash_seo_companion_seo_is_enabled() {
	$opts    = function_exists( 'flash_seo_companion_get_options' ) ? flash_seo_companion_get_options() : array( 'seo_enabled' => 1 );
	$enabled = ! empty( $opts['seo_enabled'] ) && ! flash_seo_companion_has_seo_plugin();

	/**
	 * Filters whether Flash SEO outputs meta tags, robots, social cards and JSON-LD.
	 *
	 * @param bool $enabled Default true when enabled in Theme Settings and no supported SEO plugin is active.
	 */
	return (bool) apply_filters( 'flash_seo_companion_enable_seo', $enabled );
}

/**
 * Normalises and trims text to a clean meta description length.
 *
 * @param string $text   Raw text or HTML.
 * @param int    $length Maximum character length.
 * @return string
 */
function flash_seo_companion_trim_meta_text( $text, $length = 160 ) {
	if ( ! is_string( $text ) || '' === trim( $text ) ) {
		return '';
	}

	$text = strip_shortcodes( $text );
	if ( function_exists( 'excerpt_remove_blocks' ) ) {
		$text = excerpt_remove_blocks( $text );
	}
	$text = wp_strip_all_tags( $text );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$text = (string) preg_replace( '/\s+/u', ' ', $text );
	$text = trim( $text );

	if ( '' === $text ) {
		return '';
	}

	$str_len = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	if ( $str_len <= $length ) {
		return $text;
	}

	$cut = function_exists( 'mb_substr' )
		? mb_substr( $text, 0, $length - 1, 'UTF-8' )
		: substr( $text, 0, $length - 1 );

	$last_space = function_exists( 'mb_strrpos' )
		? mb_strrpos( $cut, ' ', 0, 'UTF-8' )
		: strrpos( $cut, ' ' );

	if ( false !== $last_space && $last_space > (int) ( $length * 0.6 ) ) {
		$cut = function_exists( 'mb_substr' )
			? mb_substr( $cut, 0, $last_space, 'UTF-8' )
			: substr( $cut, 0, $last_space );
	}

	return rtrim( $cut, " \t\n\r\0\x0B.,;:!?" ) . '…';
}

/**
 * Returns the canonical URL for the current view.
 *
 * Returns an empty string on search results and 404 pages.
 *
 * @return string
 */
function flash_seo_companion_get_current_canonical_url() {
	if ( is_search() || is_404() ) {
		return '';
	}

	$canonical = '';
	$paged     = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	if ( is_singular() ) {
		$canonical = wp_get_canonical_url();
		if ( ! $canonical ) {
			$canonical = get_permalink();
		}
	} elseif ( is_front_page() ) {
		$canonical = ( $paged > 1 ) ? get_pagenum_link( $paged ) : home_url( '/' );
	} elseif ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $paged > 1 ) {
			$canonical = get_pagenum_link( $paged );
		} elseif ( $posts_page > 0 ) {
			$canonical = get_permalink( $posts_page );
		} else {
			$canonical = home_url( '/' );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$canonical = ( $paged > 1 ) ? get_pagenum_link( $paged ) : $link;
			}
		}
	} elseif ( is_author() ) {
		$author_id = get_queried_object_id();
		if ( $author_id ) {
			$canonical = ( $paged > 1 ) ? get_pagenum_link( $paged ) : get_author_posts_url( $author_id );
		}
	} elseif ( is_date() ) {
		if ( $paged > 1 ) {
			$canonical = get_pagenum_link( $paged );
		} elseif ( is_day() ) {
			$canonical = get_day_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ) );
		} elseif ( is_month() ) {
			$canonical = get_month_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ) );
		} elseif ( is_year() ) {
			$canonical = get_year_link( (int) get_query_var( 'year' ) );
		}
	} elseif ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		$link = $post_type ? get_post_type_archive_link( $post_type ) : '';
		if ( $link ) {
			$canonical = ( $paged > 1 ) ? get_pagenum_link( $paged ) : $link;
		}
	}

	/**
	 * Filters the computed canonical URL.
	 *
	 * @param string $canonical Canonical URL or empty string.
	 */
	return (string) apply_filters( 'flash_seo_companion_canonical_url', $canonical );
}

/**
 * Resolves a contextual meta description for the current view.
 *
 * @return string
 */
function flash_seo_companion_get_meta_description() {
	if ( is_404() || is_search() ) {
		return '';
	}

	$description = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$raw         = ! empty( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content;
			$description = flash_seo_companion_trim_meta_text( $raw, 160 );
		}
	} elseif ( is_front_page() || is_home() ) {
		$description = flash_seo_companion_trim_meta_text( get_bloginfo( 'description' ), 160 );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$description = flash_seo_companion_trim_meta_text( term_description( $term ), 160 );
			if ( '' === $description ) {
				$description = flash_seo_companion_trim_meta_text(
					sprintf(
						/* translators: 1: Term name, 2: Site name. */
						__( 'Explore articles filed under %1$s on %2$s.', 'flash-seo-companion' ),
						$term->name,
						get_bloginfo( 'name' )
					),
					160
				);
			}
		}
	} elseif ( is_author() ) {
		$author_id   = get_queried_object_id();
		$description = flash_seo_companion_trim_meta_text( (string) get_the_author_meta( 'description', $author_id ), 160 );
		if ( '' === $description && $author_id ) {
			$description = flash_seo_companion_trim_meta_text(
				sprintf(
					/* translators: 1: Author display name, 2: Site name. */
					__( 'Articles written by %1$s on %2$s.', 'flash-seo-companion' ),
					get_the_author_meta( 'display_name', $author_id ),
					get_bloginfo( 'name' )
				),
				160
			);
		}
	} elseif ( is_post_type_archive() ) {
		$description = flash_seo_companion_trim_meta_text( get_the_post_type_description(), 160 );
	}

	if ( '' === $description ) {
		$description = flash_seo_companion_trim_meta_text( get_bloginfo( 'description' ), 160 );
	}

	/**
	 * Filters the meta description output by Flash SEO.
	 *
	 * @param string $description Meta description text.
	 */
	return (string) apply_filters( 'flash_seo_companion_meta_description', $description );
}

/**
 * Returns metadata for the primary representative image of the current view.
 *
 * @return array{url:string,width:int,height:int,alt:string}|array{}
 */
function flash_seo_companion_get_primary_image_data() {
	$attachment_id = 0;

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && has_post_thumbnail( $post_id ) ) {
			$attachment_id = (int) get_post_thumbnail_id( $post_id );
		}
	}

	if ( ! $attachment_id ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id > 0 ) {
			$attachment_id = $logo_id;
		}
	}

	if ( ! $attachment_id ) {
		$icon_id = (int) get_option( 'site_icon' );
		if ( $icon_id > 0 ) {
			$attachment_id = $icon_id;
		}
	}

	if ( ! $attachment_id ) {
		return array();
	}

	$src = wp_get_attachment_image_src( $attachment_id, 'full' );
	if ( ! is_array( $src ) || empty( $src[0] ) ) {
		return array();
	}

	$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( '' === $alt ) {
		$alt = get_the_title( $attachment_id );
	}

	return array(
		'url'    => (string) $src[0],
		'width'  => isset( $src[1] ) ? (int) $src[1] : 0,
		'height' => isset( $src[2] ) ? (int) $src[2] : 0,
		'alt'    => trim( $alt ),
	);
}

/**
 * Sets `noindex, follow` on search results and 404 pages via wp_robots.
 *
 * @param array<string,bool|string> $robots Robots directives.
 * @return array<string,bool|string>
 */
function flash_seo_companion_filter_wp_robots( $robots ) {
	if ( ! flash_seo_companion_seo_is_enabled() ) {
		return $robots;
	}

	if ( is_search() || is_404() ) {
		unset( $robots['index'], $robots['nofollow'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'flash_seo_companion_filter_wp_robots', 20 );

/**
 * Outputs meta description, non-singular canonical, Open Graph and Twitter Cards.
 */
function flash_seo_companion_output_meta_tags() {
	if ( ! flash_seo_companion_seo_is_enabled() ) {
		return;
	}

	$description = flash_seo_companion_get_meta_description();
	$canonical   = flash_seo_companion_get_current_canonical_url();

	if ( '' !== $description ) {
		printf(
			"<meta name=\"description\" content=\"%s\" />\n",
			esc_attr( $description )
		);
	}

	// WordPress core already outputs rel="canonical" on singular views via rel_canonical().
	if ( ! is_singular() && '' !== $canonical ) {
		printf(
			"<link rel=\"canonical\" href=\"%s\" />\n",
			esc_url( $canonical )
		);
	}

	if ( is_404() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$title     = wp_get_document_title();
	$og_type   = 'website';

	if ( function_exists( 'is_product' ) && is_product() ) {
		$og_type = 'product';
	} elseif ( is_singular( 'post' ) ) {
		$og_type = 'article';
	} elseif ( is_author() ) {
		$og_type = 'profile';
	}

	$og_tags = array(
		'og:locale'      => get_locale(),
		'og:type'        => $og_type,
		'og:site_name'   => $site_name,
		'og:title'       => $title,
		'og:description' => $description,
		'og:url'         => $canonical,
	);

	foreach ( $og_tags as $property => $content ) {
		if ( '' !== $content ) {
			printf(
				"<meta property=\"%s\" content=\"%s\" />\n",
				esc_attr( $property ),
				esc_attr( $content )
			);
		}
	}

	if ( is_singular( 'post' ) ) {
		$post_id   = get_queried_object_id();
		$published = get_the_date( DATE_W3C, $post_id );
		$modified  = get_the_modified_date( DATE_W3C, $post_id );

		if ( $published ) {
			printf( "<meta property=\"article:published_time\" content=\"%s\" />\n", esc_attr( $published ) );
		}
		if ( $modified ) {
			printf( "<meta property=\"article:modified_time\" content=\"%s\" />\n", esc_attr( $modified ) );
		}

		$categories = get_the_category( $post_id );
		if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
			printf( "<meta property=\"article:section\" content=\"%s\" />\n", esc_attr( $categories[0]->name ) );
		}

		$tags = get_the_tags( $post_id );
		if ( is_array( $tags ) ) {
			foreach ( $tags as $tag ) {
				printf( "<meta property=\"article:tag\" content=\"%s\" />\n", esc_attr( $tag->name ) );
			}
		}
	}

	$image = flash_seo_companion_get_primary_image_data();
	if ( ! empty( $image['url'] ) ) {
		printf( "<meta property=\"og:image\" content=\"%s\" />\n", esc_url( $image['url'] ) );
		if ( ! empty( $image['width'] ) ) {
			printf( "<meta property=\"og:image:width\" content=\"%d\" />\n", (int) $image['width'] );
		}
		if ( ! empty( $image['height'] ) ) {
			printf( "<meta property=\"og:image:height\" content=\"%d\" />\n", (int) $image['height'] );
		}
		if ( ! empty( $image['alt'] ) ) {
			printf( "<meta property=\"og:image:alt\" content=\"%s\" />\n", esc_attr( $image['alt'] ) );
		}
	}

	$twitter_card = ! empty( $image['url'] ) ? 'summary_large_image' : 'summary';
	printf( "<meta name=\"twitter:card\" content=\"%s\" />\n", esc_attr( $twitter_card ) );
	if ( '' !== $title ) {
		printf( "<meta name=\"twitter:title\" content=\"%s\" />\n", esc_attr( $title ) );
	}
	if ( '' !== $description ) {
		printf( "<meta name=\"twitter:description\" content=\"%s\" />\n", esc_attr( $description ) );
	}
	if ( ! empty( $image['url'] ) ) {
		printf( "<meta name=\"twitter:image\" content=\"%s\" />\n", esc_url( $image['url'] ) );
		if ( ! empty( $image['alt'] ) ) {
			printf( "<meta name=\"twitter:image:alt\" content=\"%s\" />\n", esc_attr( $image['alt'] ) );
		}
	}
}
add_action( 'wp_head', 'flash_seo_companion_output_meta_tags', 2 );

/**
 * Builds structured breadcrumb trail items for Schema.org BreadcrumbList.
 *
 * @return array<int,array{name:string,item?:string}>
 */
function flash_seo_companion_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'flash-seo-companion' ),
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
			'name' => wp_strip_all_tags( get_the_title( $post_id ) ),
			'item' => get_permalink( $post_id ),
		);
	} elseif ( is_page() ) {
		$page_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $page_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'name' => wp_strip_all_tags( get_the_title( $ancestor_id ) ),
				'item' => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_title( $page_id ) ),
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
			'name' => wp_strip_all_tags( get_the_title( $post_id ) ),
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
				__( 'Search: %s', 'flash-seo-companion' ),
				get_search_query()
			),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_archive_title() ),
			'item' => flash_seo_companion_get_current_canonical_url(),
		);
	}

	return $items;
}

/**
 * Builds the WooCommerce MerchantReturnPolicy structured data object.
 *
 * @return array<string,mixed>
 */
function flash_seo_companion_get_wc_merchant_return_policy() {
	$opts    = function_exists( 'flash_seo_companion_get_options' ) ? flash_seo_companion_get_options() : array();
	$country = ! empty( $opts['wc_return_country'] ) ? (string) $opts['wc_return_country'] : '';

	if ( '' === $country ) {
		$country = 'US';
		if ( function_exists( 'WC' ) && WC() && isset( WC()->countries ) && method_exists( WC()->countries, 'get_base_country' ) ) {
			$base = WC()->countries->get_base_country();
			if ( is_string( $base ) && '' !== $base ) {
				$country = $base;
			}
		} elseif ( function_exists( 'wc_get_base_location' ) ) {
			$location = wc_get_base_location();
			if ( ! empty( $location['country'] ) ) {
				$country = (string) $location['country'];
			}
		}
	}

	$return_days   = isset( $opts['wc_return_days'] ) ? (int) $opts['wc_return_days'] : 30;
	$return_method = ! empty( $opts['wc_return_method'] ) ? (string) $opts['wc_return_method'] : 'https://schema.org/ReturnByMail';
	$return_fees   = ! empty( $opts['wc_return_fees'] ) ? (string) $opts['wc_return_fees'] : 'https://schema.org/FreeReturn';

	$policy = array(
		'@type'                => 'MerchantReturnPolicy',
		'@id'                  => trailingslashit( home_url( '/' ) ) . '#merchant-return-policy',
		'applicableCountry'    => $country,
		'returnPolicyCategory' => ( $return_days > 0 )
			? 'https://schema.org/MerchantReturnFiniteReturnWindow'
			: 'https://schema.org/MerchantReturnNotPermitted',
		'returnMethod'         => $return_method,
		'returnFees'           => $return_fees,
	);

	if ( $return_days > 0 ) {
		$policy['merchantReturnDays'] = $return_days;
	}

	$policy_url = ! empty( $opts['wc_return_url'] ) ? (string) $opts['wc_return_url'] : '';
	if ( '' === $policy_url && function_exists( 'wc_terms_and_conditions_page_id' ) ) {
		$terms_id = (int) wc_terms_and_conditions_page_id();
		if ( $terms_id > 0 ) {
			$policy_url = (string) get_permalink( $terms_id );
		}
	}
	if ( '' === $policy_url && function_exists( 'get_privacy_policy_url' ) ) {
		$policy_url = (string) get_privacy_policy_url();
	}
	if ( '' !== $policy_url ) {
		$policy['merchantReturnLink'] = $policy_url;
	}

	/**
	 * Filters the WooCommerce MerchantReturnPolicy Schema.org object.
	 *
	 * @param array<string,mixed> $policy MerchantReturnPolicy array.
	 */
	return (array) apply_filters( 'flash_seo_companion_wc_merchant_return_policy', $policy );
}

/**
 * Enriches WooCommerce individual product Offer structured data with MerchantReturnPolicy.
 *
 * @param array<string,mixed> $markup  Structured data markup for the offer.
 * @param mixed               $product WC_Product instance.
 * @return array<string,mixed>
 */
function flash_seo_companion_enrich_wc_offer_schema( $markup, $product ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	if ( ! flash_seo_companion_seo_is_enabled() || ! is_array( $markup ) ) {
		return $markup;
	}

	if ( empty( $markup['hasMerchantReturnPolicy'] ) ) {
		$markup['hasMerchantReturnPolicy'] = flash_seo_companion_get_wc_merchant_return_policy();
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product_offer', 'flash_seo_companion_enrich_wc_offer_schema', 20, 2 );

/**
 * Ensures product-level offers (including AggregateOffer) include MerchantReturnPolicy.
 *
 * @param array<string,mixed> $markup  Structured data markup for the product.
 * @param mixed               $product WC_Product instance.
 * @return array<string,mixed>
 */
function flash_seo_companion_enrich_wc_product_schema( $markup, $product ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	if ( ! flash_seo_companion_seo_is_enabled() || ! is_array( $markup ) || empty( $markup['offers'] ) ) {
		return $markup;
	}

	$policy = flash_seo_companion_get_wc_merchant_return_policy();

	if ( isset( $markup['offers']['@type'] ) ) {
		if ( empty( $markup['offers']['hasMerchantReturnPolicy'] ) ) {
			$markup['offers']['hasMerchantReturnPolicy'] = $policy;
		}
	} elseif ( is_array( $markup['offers'] ) ) {
		foreach ( $markup['offers'] as $index => $offer ) {
			if ( is_array( $offer ) && empty( $offer['hasMerchantReturnPolicy'] ) ) {
				$markup['offers'][ $index ]['hasMerchantReturnPolicy'] = $policy;
			}
		}
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'flash_seo_companion_enrich_wc_product_schema', 20, 2 );

/**
 * Outputs the connected Schema.org @graph JSON-LD block.
 */
function flash_seo_companion_output_schema_graph() {
	if ( ! flash_seo_companion_seo_is_enabled() ) {
		return;
	}

	$home_url    = trailingslashit( home_url( '/' ) );
	$site_name   = get_bloginfo( 'name' );
	$site_desc   = flash_seo_companion_trim_meta_text( get_bloginfo( 'description' ), 160 );
	$language    = get_bloginfo( 'language' );
	$org_id      = $home_url . '#organization';
	$website_id  = $home_url . '#website';
	$canonical   = flash_seo_companion_get_current_canonical_url();
	$description = flash_seo_companion_get_meta_description();
	$image       = flash_seo_companion_get_primary_image_data();

	$organization = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => $site_name,
		'url'   => $home_url,
	);

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		$logo_id = (int) get_option( 'site_icon' );
	}
	if ( $logo_id > 0 ) {
		$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( is_array( $logo_src ) && ! empty( $logo_src[0] ) ) {
			$logo_obj = array(
				'@type' => 'ImageObject',
				'@id'   => $home_url . '#logo',
				'url'   => (string) $logo_src[0],
			);
			if ( ! empty( $logo_src[1] ) ) {
				$logo_obj['width'] = (int) $logo_src[1];
			}
			if ( ! empty( $logo_src[2] ) ) {
				$logo_obj['height'] = (int) $logo_src[2];
			}
			$organization['logo'] = $logo_obj;
		}
	}

	if ( class_exists( 'WooCommerce', false ) ) {
		$organization['hasMerchantReturnPolicy'] = flash_seo_companion_get_wc_merchant_return_policy();
	}

	$website = array(
		'@type'           => 'WebSite',
		'@id'             => $website_id,
		'url'             => $home_url,
		'name'            => $site_name,
		'inLanguage'      => $language,
		'publisher'       => array( '@id' => $org_id ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home_url . '?s={search_term_string}',
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	if ( '' !== $site_desc ) {
		$website['description'] = $site_desc;
	}

	$graph = array( $organization, $website );

	if ( ! is_404() ) {
		$page_url = '' !== $canonical ? $canonical : $home_url;
		if ( is_search() ) {
			$page_url = get_search_link();
		}

		$webpage_id = $page_url . '#webpage';
		$page_type  = 'WebPage';
		if ( is_search() ) {
			$page_type = 'SearchResultsPage';
		} elseif ( is_author() ) {
			$page_type = 'ProfilePage';
		} elseif ( is_archive() || ( is_home() && ! is_front_page() ) ) {
			$page_type = 'CollectionPage';
		}

		$webpage = array(
			'@type'      => $page_type,
			'@id'        => $webpage_id,
			'url'        => $page_url,
			'name'       => wp_get_document_title(),
			'isPartOf'   => array( '@id' => $website_id ),
			'inLanguage' => $language,
		);

		if ( '' !== $description ) {
			$webpage['description'] = $description;
		}

		if ( ! empty( $image['url'] ) ) {
			$image_id                  = $page_url . '#primaryimage';
			$image_node                = array(
				'@type' => 'ImageObject',
				'@id'   => $image_id,
				'url'   => $image['url'],
			);
			if ( ! empty( $image['width'] ) ) {
				$image_node['width'] = (int) $image['width'];
			}
			if ( ! empty( $image['height'] ) ) {
				$image_node['height'] = (int) $image['height'];
			}
			if ( ! empty( $image['alt'] ) ) {
				$image_node['caption'] = $image['alt'];
			}
			$webpage['primaryImageOfPage'] = array( '@id' => $image_id );
			$graph[]                       = $image_node;
		}

		if ( is_singular() ) {
			$post_id                 = get_queried_object_id();
			$webpage['datePublished'] = get_the_date( DATE_W3C, $post_id );
			$webpage['dateModified']  = get_the_modified_date( DATE_W3C, $post_id );
		}

		$breadcrumbs = flash_seo_companion_get_breadcrumb_items();
		if ( ! empty( $breadcrumbs ) ) {
			$breadcrumb_id         = $page_url . '#breadcrumb';
			$webpage['breadcrumb'] = array( '@id' => $breadcrumb_id );

			$list_elements = array();
			foreach ( $breadcrumbs as $idx => $crumb ) {
				$entry = array(
					'@type'    => 'ListItem',
					'position' => $idx + 1,
					'name'     => $crumb['name'],
				);
				if ( ! empty( $crumb['item'] ) ) {
					$entry['item'] = $crumb['item'];
				}
				$list_elements[] = $entry;
			}

			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $breadcrumb_id,
				'itemListElement' => $list_elements,
			);
		}

		$graph[] = $webpage;

		if ( is_singular( 'post' ) ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				$author_id   = (int) $post->post_author;
				$author_name = $author_id > 0 ? trim( (string) get_the_author_meta( 'display_name', $author_id ) ) : '';
				$has_author  = ( $author_id > 0 && '' !== $author_name );
				$person      = null;
				$author_ref  = array( '@id' => $org_id );

				if ( $has_author ) {
					$author_url = get_author_posts_url( $author_id );
					$person_id  = $author_url . '#person';
					$author_ref = array( '@id' => $person_id );
					$person     = array(
						'@type' => 'Person',
						'@id'   => $person_id,
						'name'  => $author_name,
						'url'   => $author_url,
					);
					$bio        = flash_seo_companion_trim_meta_text( (string) get_the_author_meta( 'description', $author_id ), 240 );
					if ( '' !== $bio ) {
						$person['description'] = $bio;
					}
				}

				$article = array(
					'@type'            => 'BlogPosting',
					'@id'              => $page_url . '#article',
					'isPartOf'         => array( '@id' => $webpage_id ),
					'mainEntityOfPage' => array( '@id' => $webpage_id ),
					'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
					'url'              => $page_url,
					'datePublished'    => get_the_date( DATE_W3C, $post ),
					'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
					'author'           => $author_ref,
					'publisher'        => array( '@id' => $org_id ),
					'inLanguage'       => $language,
				);

				if ( '' !== $description ) {
					$article['description'] = $description;
				}

				if ( ! empty( $image['url'] ) ) {
					$article['image'] = array( '@id' => $page_url . '#primaryimage' );
				}

				$word_count = str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
				if ( $word_count > 0 ) {
					$article['wordCount'] = $word_count;
				}

				$categories = get_the_category( $post->ID );
				if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
					$article['articleSection'] = wp_list_pluck( $categories, 'name' );
				}

				$tags = get_the_tags( $post->ID );
				if ( is_array( $tags ) && ! empty( $tags ) ) {
					$article['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
				}

				$graph[] = $article;
				if ( is_array( $person ) ) {
					$graph[] = $person;
				}
			}
		} elseif ( is_author() ) {
			$author_id  = get_queried_object_id();
			$author_url = get_author_posts_url( $author_id );
			$person     = array(
				'@type'      => 'Person',
				'@id'        => $author_url . '#person',
				'name'       => get_the_author_meta( 'display_name', $author_id ),
				'url'        => $author_url,
				'mainEntityOfPage' => array( '@id' => $webpage_id ),
			);
			$bio        = flash_seo_companion_trim_meta_text( (string) get_the_author_meta( 'description', $author_id ), 240 );
			if ( '' !== $bio ) {
				$person['description'] = $bio;
			}
			$graph[] = $person;
		}
	}

	/**
	 * Filters the Schema.org @graph array before JSON encoding.
	 *
	 * @param array<int,array<string,mixed>> $graph List of Schema.org entities.
	 */
	$graph = (array) apply_filters( 'flash_seo_companion_schema_graph', $graph );

	if ( empty( $graph ) ) {
		return;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => array_values( $graph ),
	);

	$json = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
	if ( ! is_string( $json ) || '' === $json ) {
		return;
	}

	printf( "<script type=\"application/ld+json\" class=\"flash-seo-companion-schema-graph\">%s</script>\n", $json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Encoded safely with wp_json_encode and JSON_HEX_TAG.
}
add_action( 'wp_head', 'flash_seo_companion_output_schema_graph', 5 );
