<?php
/**
 * Theme setup, menus, widgets, assets and template helpers.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports, navigation menus and image sizes.
 */
function flashseo_setup() {
	load_theme_textdomain( 'flashseo', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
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
	add_theme_support( 'woocommerce' );
	remove_theme_support( 'widgets-block-editor' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'flashseo-card', 640, 480, true );
	add_image_size( 'flashseo-story', 540, 640, true );
	add_image_size( 'flashseo-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'flashseo' ),
			'footer'  => __( 'Footer Links', 'flashseo' ),
		)
	);
}
add_action( 'after_setup_theme', 'flashseo_setup' );

/**
 * Sets the content width for embeds and media.
 */
function flashseo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'flashseo_content_width', 820 );
}
add_action( 'after_setup_theme', 'flashseo_content_width', 0 );

/**
 * Registers the optional sidebar widget area.
 */
function flashseo_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Main Sidebar', 'flashseo' ),
			'id'            => 'flashseo-sidebar',
			'description'   => __( 'Optional extra widgets rendered inside the sidebar.', 'flashseo' ),
			'before_widget' => '<section id="%1$s" class="wp-seo-widget wp-seo-glass %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="wp-seo-section-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'flashseo_widgets_init' );

/**
 * Enqueues front-end stylesheet and lightweight deferred navigation script.
 */
function flashseo_enqueue_assets() {
	wp_enqueue_style(
		'flashseo-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		FLASHSEO_VERSION
	);

	wp_add_inline_style( 'flashseo-theme', flashseo_build_dynamic_css() );

	wp_enqueue_script(
		'flashseo-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		FLASHSEO_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'flashseo_enqueue_assets' );

/**
 * Adds semantic design and layout classes to <body>.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function flashseo_body_classes( $classes ) {
	$opts = flashseo_get_options();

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
add_filter( 'body_class', 'flashseo_body_classes' );

/**
 * Estimates reading time for a post in minutes.
 *
 * @param int|WP_Post|null $post Optional post object or ID.
 * @return string
 */
function flashseo_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}

	$content    = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$word_count = str_word_count( $content );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );

	/* translators: %d: Estimated reading time in minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'flashseo' ), $minutes );
}

/**
 * Returns crisp inline SVG icons with zero external requests.
 *
 * @param string $name Icon key.
 * @return string
 */
function flashseo_icon_svg( $name ) {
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
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Fallback menu listing published pages cleanly when no menu is assigned.
 */
function flashseo_fallback_nav() {
	$pages = get_pages(
		array(
			'number'      => 6,
			'sort_column' => 'menu_order,post_title',
		)
	);

	echo '<ul class="wp-seo-nav-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'flashseo' ) . '</a></li>';
	foreach ( $pages as $page ) {
		echo '<li><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $page->post_title ) . '</a></li>';
	}
	echo '</ul>';
}
