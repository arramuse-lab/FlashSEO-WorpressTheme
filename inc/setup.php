<?php
/**
 * Theme setup, menus, widgets, assets and presentational helpers.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports, navigation menus, editor styles and image sizes.
 */
function flash_seo_setup() {
	load_theme_textdomain( 'flash-seo', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 320,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'edf0f5',
		)
	);
	add_theme_support( 'woocommerce' );

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'flash-seo-card', 640, 480, true );
	add_image_size( 'flash-seo-story', 540, 640, true );
	add_image_size( 'flash-seo-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'flash-seo' ),
			'social'  => __( 'Social Links Menu', 'flash-seo' ),
			'footer'  => __( 'Footer Links', 'flash-seo' ),
		)
	);
}
add_action( 'after_setup_theme', 'flash_seo_setup' );

/**
 * Sets the content width for embeds and media.
 */
function flash_seo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'flash_seo_content_width', 820 );
}
add_action( 'after_setup_theme', 'flash_seo_content_width', 0 );

/**
 * Registers the optional sidebar widget area.
 */
function flash_seo_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Main Sidebar', 'flash-seo' ),
			'id'            => 'flash-seo-sidebar',
			'description'   => __( 'Optional extra widgets rendered inside the sidebar when enabled in Flash SEO Settings.', 'flash-seo' ),
			'before_widget' => '<section id="%1$s" class="wp-seo-widget wp-seo-glass %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="wp-seo-section-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'flash_seo_widgets_init' );

/**
 * Enqueues front-end stylesheet and lightweight deferred navigation script.
 */
function flash_seo_enqueue_assets() {
	wp_enqueue_style(
		'flash-seo-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		FLASH_SEO_VERSION
	);

	wp_add_inline_style( 'flash-seo-theme', flash_seo_build_dynamic_css() );

	wp_enqueue_script(
		'flash-seo-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		FLASH_SEO_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'flash_seo_enqueue_assets' );

/**
 * Adds semantic design and layout classes to <body>.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function flash_seo_body_classes( $classes ) {
	$opts = flash_seo_get_options();

	$classes[] = 'wp-seo-body';
	$classes[] = 'wp-seo-preset-' . sanitize_html_class( $opts['design_preset'] );
	$classes[] = 'wp-seo-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'wp-seo-borderless';
	}

	if ( ! empty( $opts['ambient_glow'] ) && in_array( $opts['design_preset'], array( 'liquid-glass', 'midnight-glass' ), true ) ) {
		$classes[] = 'wp-seo-ambient-glow';
	}

	return $classes;
}
add_filter( 'body_class', 'flash_seo_body_classes' );

/**
 * Estimates reading time for a post in minutes.
 *
 * @param int|WP_Post|null $post Optional post object or ID.
 * @return string
 */
function flash_seo_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}

	$content    = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$word_count = str_word_count( $content );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );

	/* translators: %d: Estimated reading time in minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'flash-seo' ), $minutes );
}

/**
 * Returns a post's title or a translatable fallback for untitled posts
 * so links remain accessible and clickable (WordPress.org Theme Unit Test).
 *
 * @param int|WP_Post|null $post Optional post object or ID.
 * @return string
 */
function flash_seo_get_post_title( $post = 0 ) {
	$title = get_the_title( $post );
	if ( '' === trim( wp_strip_all_tags( (string) $title ) ) ) {
		return __( '(Untitled)', 'flash-seo' );
	}

	return $title;
}

/**
 * Returns the allowed SVG tag map for wp_kses() escaping of inline icons.
 *
 * @return array<string,array<string,bool>>
 */
function flash_seo_allowed_svg_tags() {
	return array(
		'svg'    => array(
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
		),
		'path'   => array(
			'd'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'circle' => array(
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'line'   => array(
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
		),
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
		),
	);
}

/**
 * Returns crisp inline SVG icons with zero external requests.
 *
 * @param string $name Icon key.
 * @return string
 */
function flash_seo_icon_svg( $name ) {
	$icons = array(
		'search'    => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
		'menu'      => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>',
		'close'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'facebook'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.7v3h2.6v8h3.2z"/></svg>',
		'x'         => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
		'instagram' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
		'youtube'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.5v-7l6.2 3.5-6.2 3.5z"/></svg>',
		'linkedin'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.98 3.5A2.5 2.5 0 1 0 5 8.5a2.5 2.5 0 0 0-.02-5zM3 9h4v12H3zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4.1 0 4.8 2.6 4.8 6.1V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21h-4z"/></svg>',
		'pinterest' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.2 2C6.5 2 3.5 5.8 3.5 9.9c0 2.2 1.2 4.2 3.1 4.9.3.1.5 0 .6-.3l.5-1.9c.1-.3 0-.4-.2-.7-.6-.7-1-1.6-1-2.8 0-3.5 2.6-6.6 6.8-6.6 3.7 0 5.7 2.3 5.7 5.3 0 4-1.8 7.3-4.4 7.3-1.4 0-2.5-1.2-2.2-2.7.4-1.7 1.2-3.6 1.2-4.8 0-1.1-.6-2-1.8-2-1.4 0-2.6 1.5-2.6 3.5 0 1.3.4 2.1.4 2.1l-1.7 7.1c-.5 2.1-.1 4.7 0 5 .1.1.2.2.3.1.1-.2 1.8-2.2 2.4-4.2l.9-3.4c.5.9 1.8 1.6 3.3 1.6 4.3 0 7.2-3.9 7.2-9.2C22 5.3 17.9 2 12.2 2z"/></svg>',
		'github'    => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.54-3.88-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.56-.29-5.25-1.28-5.25-5.7 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.1 11.1 0 0 1 5.79 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.81 1.19 1.84 1.19 3.1 0 4.43-2.69 5.41-5.26 5.69.41.36.78 1.06.78 2.14 0 1.55-.01 2.8-.01 3.18 0 .31.21.68.8.56A11.51 11.51 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5z"/></svg>',
		'link'      => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Infers a social network icon key from a menu item URL.
 *
 * @param string $url Menu link URL.
 * @return string
 */
function flash_seo_detect_social_network( $url ) {
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	$host = strtolower( $host );

	$map = array(
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'x.com'         => 'x',
		'twitter.com'   => 'x',
		'instagram.com' => 'instagram',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'linkedin.com'  => 'linkedin',
		'pinterest.com' => 'pinterest',
		'github.com'    => 'github',
	);

	foreach ( $map as $domain => $network ) {
		if ( false !== strpos( $host, $domain ) ) {
			return $network;
		}
	}

	return 'link';
}

/**
 * Renders the native WordPress "Social Links Menu" (`social` menu location)
 * using inline SVG icons without hardcoded theme-option social URLs.
 *
 * @param string $style      Visual variant: 'orb', 'outline', or 'pill'.
 * @param string $extra_cls  Optional additional class for the <ul>.
 * @param string $aria_label Accessible label for the list.
 */
function flash_seo_render_social_menu( $style = 'orb', $extra_cls = '', $aria_label = '' ) {
	if ( ! has_nav_menu( 'social' ) ) {
		return;
	}

	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( (int) $locations['social'] );
	if ( empty( $items ) || is_wp_error( $items ) ) {
		return;
	}

	$ul_class = ( 'pill' === $style ) ? 'wp-seo-follow-grid' : 'wp-seo-social-list';
	if ( '' !== $extra_cls ) {
		$ul_class .= ' ' . $extra_cls;
	}
	$label = '' !== $aria_label ? $aria_label : __( 'Social Links', 'flash-seo' );
	$svg_allowed = flash_seo_allowed_svg_tags();

	echo '<ul class="' . esc_attr( $ul_class ) . '" aria-label="' . esc_attr( $label ) . '">';
	foreach ( $items as $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}
		$network = flash_seo_detect_social_network( $item->url );
		$title   = '' !== trim( (string) $item->title ) ? $item->title : ucfirst( $network );

		if ( 'outline' === $style ) {
			$link_class = 'wp-seo-social-outline';
		} elseif ( 'pill' === $style ) {
			$link_class = 'wp-seo-follow-pill wp-seo-social-' . sanitize_html_class( $network );
		} else {
			$link_class = 'wp-seo-social-orb wp-seo-social-' . sanitize_html_class( $network );
		}

		echo '<li>';
		echo '<a class="' . esc_attr( $link_class ) . '" href="' . esc_url( $item->url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $title ) . '">';
		echo wp_kses( flash_seo_icon_svg( $network ), $svg_allowed );
		if ( 'pill' === $style ) {
			echo '<span>' . esc_html( $title ) . '</span>';
		}
		echo '</a>';
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Fallback menu listing published pages cleanly when no menu is assigned.
 */
function flash_seo_fallback_nav() {
	$pages = get_pages(
		array(
			'number'      => 6,
			'sort_column' => 'menu_order,post_title',
		)
	);

	echo '<ul class="wp-seo-nav-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'flash-seo' ) . '</a></li>';
	foreach ( $pages as $page ) {
		echo '<li><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $page->post_title ) . '</a></li>';
	}
	echo '</ul>';
}
