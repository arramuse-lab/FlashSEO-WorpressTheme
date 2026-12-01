<?php
/**
 * Flash SEO Theme Settings page in the WordPress Dashboard
 * (Appearance -> Flash SEO Settings) plus dynamic CSS custom property generation.
 *
 * Strictly presentational (100% WordPress.org compliant): design presets
 * (Liquid Glass default Non-Border 5px, Default White, Flat Box, Midnight Glass),
 * sidebar layout, border mode, radius/opacity/blur sliders, custom colour palette,
 * header/sidebar/footer layout controls, and font/LCP preload hints.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns default presentational option values for Flash SEO.
 *
 * @return array<string,mixed>
 */
function flash_seo_default_options() {
	return array(
		// Design & Liquid Glass (Default: Crystal-Clear Liquid Glass, Non-Border, 5px radius).
		'design_preset'       => 'liquid-glass',
		'sidebar_position'    => 'right',
		'borderless'          => 1,
		'ambient_glow'        => 1,
		'box_radius'          => 5,
		'glass_opacity'       => 18,
		'glass_blur'          => 18,

		// Custom Colours (WCAG AA compliant contrast on all surfaces).
		'color_canvas'        => '#edf0f5',
		'color_surface'       => '#ffffff',
		'color_accent'        => '#007aff',
		'color_accent_hover'  => '#0056cc',
		'color_heading'       => '#0f172a',
		'color_body'          => '#334155',
		'color_muted'         => '#475569',

		// Header, Sidebar & Footer Presentational Layout.
		'show_header_search'  => 1,
		'show_header_cta'     => 1,
		'header_cta_text'     => __( 'Subscribe', 'flash-seo' ),
		'header_cta_url'      => '#newsletter',
		'show_author_card'    => 1,
		'author_name'         => '',
		'author_role'         => __( 'Editorial Team', 'flash-seo' ),
		'author_avatar'       => '',
		'show_newsletter'     => 1,
		'newsletter_title'    => __( 'Weekly Digest', 'flash-seo' ),
		'newsletter_desc'     => __( 'Curated editorial notes, practical guides and fresh articles delivered directly to your inbox.', 'flash-seo' ),
		'newsletter_btn_text' => __( 'Join Newsletter', 'flash-seo' ),
		'newsletter_btn_url'  => '#',
		'show_more_stories'   => 1,
		'show_extra_widgets'  => 0,
		'footer_about'        => '',
		'footer_copyright'    => '',

		// Presentational Resource Preloading.
		'perf_preload_fonts'  => 1,
		'perf_preload_lcp'    => 1,
	);
}

/**
 * Returns the built-in visual design presets for 1-click switching.
 *
 * @return array<string,array<string,mixed>>
 */
function flash_seo_get_design_presets() {
	return array(
		'liquid-glass'   => array(
			'label'              => __( 'Liquid Glass (iOS Clear)', 'flash-seo' ),
			'desc'               => __( 'Crystal-clear transparent glass lenses, borderless 5px corners and smooth ambient light.', 'flash-seo' ),
			'box_radius'         => 5,
			'glass_opacity'      => 18,
			'glass_blur'         => 18,
			'borderless'         => 1,
			'ambient_glow'       => 1,
			'color_canvas'       => '#edf0f5',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#007aff',
			'color_accent_hover' => '#0056cc',
			'color_heading'      => '#0f172a',
			'color_body'         => '#334155',
			'color_muted'        => '#475569',
		),
		'default-white'  => array(
			'label'              => __( 'Default (White)', 'flash-seo' ),
			'desc'               => __( 'Clean white editorial canvas with crisp cards and soft corners.', 'flash-seo' ),
			'box_radius'         => 12,
			'glass_opacity'      => 100,
			'glass_blur'         => 0,
			'borderless'         => 0,
			'ambient_glow'       => 0,
			'color_canvas'       => '#ffffff',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#0f62fe',
			'color_accent_hover' => '#0043ce',
			'color_heading'      => '#0e1117',
			'color_body'         => '#3b4454',
			'color_muted'        => '#475569',
		),
		'flat-box'       => array(
			'label'              => __( 'Flat Box', 'flash-seo' ),
			'desc'               => __( 'Sharp 0px boxy geometry, flat opaque surfaces, hairline borders and zero blur.', 'flash-seo' ),
			'box_radius'         => 0,
			'glass_opacity'      => 100,
			'glass_blur'         => 0,
			'borderless'         => 0,
			'ambient_glow'       => 0,
			'color_canvas'       => '#f3f5f8',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#0f62fe',
			'color_accent_hover' => '#0043ce',
			'color_heading'      => '#0b1220',
			'color_body'         => '#333d4d',
			'color_muted'        => '#475569',
		),
		'midnight-glass' => array(
			'label'              => __( 'Midnight Glass', 'flash-seo' ),
			'desc'               => __( 'Smoked dark obsidian translucent liquid glass with crisp specular rim.', 'flash-seo' ),
			'box_radius'         => 14,
			'glass_opacity'      => 14,
			'glass_blur'         => 20,
			'borderless'         => 0,
			'ambient_glow'       => 1,
			'color_canvas'       => '#0c111d',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#3b82f6',
			'color_accent_hover' => '#60a5fa',
			'color_heading'      => '#f8fafc',
			'color_body'         => '#cbd5e1',
			'color_muted'        => '#94a3b8',
		),
	);
}

/**
 * Retrieves merged theme options with defaults.
 *
 * @return array<string,mixed>
 */
function flash_seo_get_options() {
	$saved = get_option( 'flash_seo_options', array() );
	$saved = is_array( $saved ) ? $saved : array();

	return wp_parse_args( $saved, flash_seo_default_options() );
}

/**
 * Converts a 3- or 6-digit hex colour into an "r, g, b" string.
 *
 * @param string $hex Hex colour code.
 * @return string
 */
function flash_seo_hex_to_rgb( $hex ) {
	$hex = ltrim( trim( (string) $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
		return '255, 255, 255';
	}

	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );

	return sprintf( '%d, %d, %d', $r, $g, $b );
}

/**
 * Generates self-hosted @font-face rules and dynamic CSS custom properties.
 *
 * @return string
 */
function flash_seo_build_dynamic_css() {
	$opts       = flash_seo_get_options();
	$preset     = $opts['design_preset'];
	$is_dark    = ( 'midnight-glass' === $preset );
	$is_glass   = in_array( $preset, array( 'liquid-glass', 'midnight-glass' ), true );
	$is_flat    = ( 'flat-box' === $preset );
	$borderless = ! empty( $opts['borderless'] );

	$radius       = max( 0, min( 24, (int) $opts['box_radius'] ) );
	$media_radius = $is_flat ? 0 : max( 0, (int) round( $radius * 0.8 ) );
	$thumb_radius = $is_flat ? 0 : min( 10, max( 0, (int) round( $radius * 0.8 ) ) );
	$ctrl_radius  = $is_flat ? 0 : min( 12, max( 0, (int) round( $radius * 0.85 ) ) );
	$blur         = $is_glass ? max( 0, min( 32, (int) $opts['glass_blur'] ) ) : 0;
	$opacity_pct  = max( 5, min( 100, (int) $opts['glass_opacity'] ) );
	$alpha        = $is_glass ? round( $opacity_pct / 100, 3 ) : 1;
	$alpha_low    = $is_glass ? max( 0.04, round( $alpha * 0.48, 3 ) ) : 1;
	$alpha_strong = $is_glass ? min( 0.85, round( $alpha + ( $is_dark ? 0.14 : 0.20 ), 3 ) ) : 1;
	$alpha_header = $is_glass ? min( 0.78, round( $alpha + 0.10, 3 ) ) : 1;
	$alpha_pill   = $is_glass ? min( 0.72, round( $alpha + 0.08, 3 ) ) : 1;

	$surface_rgb  = flash_seo_hex_to_rgb( $opts['color_surface'] );
	$canvas_hex   = sanitize_hex_color( $opts['color_canvas'] ) ? $opts['color_canvas'] : '#edf0f5';
	$accent_hex   = sanitize_hex_color( $opts['color_accent'] ) ? $opts['color_accent'] : '#007aff';
	$accent_h_hex = sanitize_hex_color( $opts['color_accent_hover'] ) ? $opts['color_accent_hover'] : '#0056cc';
	$heading_hex  = sanitize_hex_color( $opts['color_heading'] ) ? $opts['color_heading'] : '#0f172a';
	$body_hex     = sanitize_hex_color( $opts['color_body'] ) ? $opts['color_body'] : '#334155';
	$muted_hex    = sanitize_hex_color( $opts['color_muted'] ) ? $opts['color_muted'] : '#475569';
	$accent_rgb   = flash_seo_hex_to_rgb( $accent_hex );

	if ( $is_glass ) {
		if ( $is_dark ) {
			$glass_bg        = sprintf( 'linear-gradient(145deg, rgba(%1$s, %2$s) 0%%, rgba(%1$s, %3$s) 62%%, rgba(148, 197, 255, %3$s) 100%%)', $surface_rgb, $alpha, $alpha_low );
			$glass_bg_strong = sprintf( 'linear-gradient(148deg, rgba(18, 28, 48, %1$s) 0%%, rgba(12, 19, 34, %2$s) 100%%)', min( 0.86, $alpha_strong + 0.28 ), min( 0.76, $alpha_strong + 0.18 ) );
			$glass_bg_header = sprintf( 'rgba(12, 17, 29, %s)', min( 0.78, $alpha_header + 0.25 ) );
			$glass_bg_footer = sprintf( 'rgba(12, 17, 29, %s)', min( 0.82, $alpha_header + 0.30 ) );
			$glass_bg_panel  = 'linear-gradient(150deg, rgba(14, 22, 38, 0.66) 0%, rgba(10, 16, 28, 0.50) 100%)';
			$glass_bg_pill   = sprintf( 'rgba(%s, %s)', $surface_rgb, min( 0.20, $alpha_pill ) );
			$border_color    = $borderless ? 'transparent' : 'rgba(255, 255, 255, 0.20)';
			$border_subtle   = 'rgba(255, 255, 255, 0.10)';
			$highlight       = $borderless ? 'inset 0 0 0 0 transparent' : 'inset 0 1px 1px rgba(255, 255, 255, 0.24), inset 1px 0 1px rgba(255, 255, 255, 0.12), inset 0 -1px 1px rgba(0, 0, 0, 0.32)';
			$shadow          = '0 12px 32px rgba(0, 0, 0, 0.36), 0 2px 6px rgba(0, 0, 0, 0.22)';
			$shadow_hover    = '0 18px 42px rgba(0, 0, 0, 0.48), 0 4px 12px rgba(' . $accent_rgb . ', 0.22)';
		} else {
			$glass_bg        = sprintf( 'linear-gradient(145deg, rgba(%1$s, %2$s) 0%%, rgba(%1$s, %3$s) 58%%, rgba(%1$s, %4$s) 100%%)', $surface_rgb, min( 0.92, $alpha + 0.12 ), $alpha_low, $alpha );
			$glass_bg_strong = sprintf( 'linear-gradient(148deg, rgba(%1$s, %2$s) 0%%, rgba(%1$s, %3$s) 100%%)', $surface_rgb, min( 0.95, $alpha_strong + 0.14 ), $alpha_strong );
			$glass_bg_header = sprintf( 'rgba(%s, %s)', $surface_rgb, $alpha_header );
			$glass_bg_footer = sprintf( 'linear-gradient(180deg, rgba(%1$s, %2$s) 0%%, rgba(%1$s, %3$s) 100%%)', $surface_rgb, $alpha, min( 0.85, $alpha_header + 0.10 ) );
			$glass_bg_panel  = sprintf( 'linear-gradient(150deg, rgba(%1$s, %2$s) 0%%, rgba(%1$s, %3$s) 100%%)', $surface_rgb, min( 0.92, $alpha + 0.44 ), min( 0.82, $alpha + 0.26 ) );
			$glass_bg_pill   = sprintf( 'rgba(%s, %s)', $surface_rgb, $alpha_pill );
			$border_color    = $borderless ? 'transparent' : 'rgba(255, 255, 255, 0.84)';
			$border_subtle   = 'rgba(15, 23, 42, 0.08)';
			$highlight       = $borderless ? 'inset 0 0 0 0 transparent' : 'inset 0 1px 1px rgba(255, 255, 255, 0.96), inset 1px 0 1px rgba(255, 255, 255, 0.68), inset 0 -1px 1.5px rgba(15, 23, 42, 0.07), inset -1px 0 1px rgba(15, 23, 42, 0.04)';
			$shadow          = '0 10px 30px rgba(15, 23, 42, 0.06), 0 2px 6px rgba(15, 23, 42, 0.03)';
			$shadow_hover    = '0 16px 38px rgba(15, 23, 42, 0.10), 0 3px 10px rgba(' . $accent_rgb . ', 0.10)';
		}
		$backdrop        = sprintf( 'blur(%dpx) saturate(185%%) brightness(%s)', $blur, $is_dark ? '1.02' : '1.03' );
		$backdrop_header = sprintf( 'blur(%dpx) saturate(195%%) brightness(%s)', min( 34, $blur + 4 ), $is_dark ? '1.02' : '1.04' );
		$btn_sheen       = 'linear-gradient(180deg, rgba(255, 255, 255, 0.28) 0%, rgba(255, 255, 255, 0) 60%)';
		$btn_shadow      = 'inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 6px 18px rgba(' . $accent_rgb . ', 0.25)';
	} elseif ( $is_flat ) {
		$glass_bg        = sprintf( 'rgb(%s)', $surface_rgb );
		$glass_bg_strong = $glass_bg;
		$glass_bg_header = $glass_bg;
		$glass_bg_footer = '#e9edf2';
		$glass_bg_panel  = $glass_bg;
		$glass_bg_pill   = $glass_bg;
		$border_color    = $borderless ? 'transparent' : '#cdd5e0';
		$border_subtle   = '#dde3ec';
		$highlight       = 'inset 0 0 0 0 transparent';
		$shadow          = '0 0 0 0 transparent';
		$shadow_hover    = '0 0 0 0 transparent';
		$backdrop        = 'none';
		$backdrop_header = 'none';
		$btn_sheen       = 'none';
		$btn_shadow      = '0 0 0 0 transparent';
	} else {
		$glass_bg        = sprintf( 'rgb(%s)', $surface_rgb );
		$glass_bg_strong = $glass_bg;
		$glass_bg_header = $glass_bg;
		$glass_bg_footer = '#f6f8fb';
		$glass_bg_panel  = 'rgba(255, 255, 255, 0.94)';
		$glass_bg_pill   = $glass_bg;
		$border_color    = $borderless ? 'transparent' : '#e4e8ef';
		$border_subtle   = '#eceff4';
		$highlight       = 'inset 0 0 0 0 transparent';
		$shadow          = $borderless ? '0 8px 24px rgba(15, 23, 42, 0.05)' : '0 4px 16px rgba(15, 23, 42, 0.04)';
		$shadow_hover    = '0 10px 26px rgba(15, 23, 42, 0.08)';
		$backdrop        = 'none';
		$backdrop_header = 'none';
		$btn_sheen       = 'none';
		$btn_shadow      = '0 0 0 0 transparent';
	}

	$manrope_url = esc_url( get_theme_file_uri( 'assets/fonts/manrope-variable-latin.woff2' ) );
	$inter_url   = esc_url( get_theme_file_uri( 'assets/fonts/inter-variable-latin.woff2' ) );

	$css  = "@font-face{font-family:'Manrope';font-style:normal;font-weight:400 800;font-display:swap;src:url('{$manrope_url}') format('woff2');}\n";
	$css .= "@font-face{font-family:'Inter';font-style:normal;font-weight:400 700;font-display:swap;src:url('{$inter_url}') format('woff2');}\n";
	$css .= ":root{\n";
	$css .= "--wp-seo-canvas:{$canvas_hex};\n";
	$css .= "--wp-seo-accent:{$accent_hex};\n";
	$css .= "--wp-seo-accent-hover:{$accent_h_hex};\n";
	$css .= "--wp-seo-accent-rgb:{$accent_rgb};\n";
	$css .= "--wp-seo-heading:{$heading_hex};\n";
	$css .= "--wp-seo-body:{$body_hex};\n";
	$css .= "--wp-seo-muted:{$muted_hex};\n";
	$css .= "--wp-seo-on-accent:#ffffff;\n";
	$css .= "--wp-seo-bg:{$glass_bg};\n";
	$css .= "--wp-seo-bg-strong:{$glass_bg_strong};\n";
	$css .= "--wp-seo-bg-header:{$glass_bg_header};\n";
	$css .= "--wp-seo-bg-footer:{$glass_bg_footer};\n";
	$css .= "--wp-seo-bg-panel:{$glass_bg_panel};\n";
	$css .= "--wp-seo-bg-pill:{$glass_bg_pill};\n";
	$css .= "--wp-seo-border:{$border_color};\n";
	$css .= "--wp-seo-border-subtle:{$border_subtle};\n";
	$css .= "--wp-seo-highlight:{$highlight};\n";
	$css .= "--wp-seo-shadow:{$shadow};\n";
	$css .= "--wp-seo-shadow-hover:{$shadow_hover};\n";
	$css .= "--wp-seo-backdrop:{$backdrop};\n";
	$css .= "--wp-seo-backdrop-header:{$backdrop_header};\n";
	$css .= "--wp-seo-btn-sheen:{$btn_sheen};\n";
	$css .= "--wp-seo-btn-shadow:{$btn_shadow};\n";
	$css .= "--wp-seo-radius:{$radius}px;\n";
	$css .= "--wp-seo-radius-media:{$media_radius}px;\n";
	$css .= "--wp-seo-radius-thumb:{$thumb_radius}px;\n";
	$css .= "--wp-seo-radius-control:{$ctrl_radius}px;\n";
	$css .= "}\n";

	return $css;
}

/**
 * Registers the Appearance -> Flash SEO Settings admin page.
 */
function flash_seo_add_settings_page() {
	add_theme_page(
		__( 'Flash SEO Settings', 'flash-seo' ),
		__( 'Flash SEO Settings', 'flash-seo' ),
		'edit_theme_options',
		'flash-seo-settings',
		'flash_seo_render_settings_page'
	);
}
add_action( 'admin_menu', 'flash_seo_add_settings_page' );

/**
 * Registers the single theme option array and sanitization callback.
 */
function flash_seo_register_settings() {
	register_setting(
		'flash_seo_options_group',
		'flash_seo_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'flash_seo_sanitize_options',
			'default'           => flash_seo_default_options(),
		)
	);
}
add_action( 'admin_init', 'flash_seo_register_settings' );

/**
 * Enqueues Color Picker, Media Uploader and scoped admin assets only on Flash SEO Settings.
 *
 * @param string $hook_suffix Current admin page hook.
 */
function flash_seo_admin_enqueue_assets( $hook_suffix ) {
	if ( 'appearance_page_flash-seo-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'flash-seo-admin',
		get_theme_file_uri( 'assets/css/admin.css' ),
		array( 'wp-color-picker' ),
		FLASH_SEO_VERSION
	);

	wp_enqueue_script(
		'flash-seo-admin',
		get_theme_file_uri( 'assets/js/admin.js' ),
		array( 'jquery', 'wp-color-picker' ),
		FLASH_SEO_VERSION,
		true
	);

	wp_localize_script(
		'flash-seo-admin',
		'flashSeoAdmin',
		array(
			'presets'     => flash_seo_get_design_presets(),
			'mediaTitle'  => __( 'Select Author Avatar', 'flash-seo' ),
			'mediaButton' => __( 'Use as Avatar', 'flash-seo' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'flash_seo_admin_enqueue_assets' );

/**
 * Sanitizes submitted settings values safely.
 *
 * @param mixed $input Raw POST array.
 * @return array<string,mixed>
 */
function flash_seo_sanitize_options( $input ) {
	$defaults = flash_seo_default_options();
	$input    = is_array( $input ) ? $input : array();
	$clean    = array();

	$valid_presets  = array_keys( flash_seo_get_design_presets() );
	$valid_sidebars = array( 'right', 'left', 'none' );

	$clean['design_preset']    = ( isset( $input['design_preset'] ) && in_array( $input['design_preset'], $valid_presets, true ) ) ? $input['design_preset'] : $defaults['design_preset'];
	$clean['sidebar_position'] = ( isset( $input['sidebar_position'] ) && in_array( $input['sidebar_position'], $valid_sidebars, true ) ) ? $input['sidebar_position'] : $defaults['sidebar_position'];

	$clean['box_radius']    = isset( $input['box_radius'] ) ? max( 0, min( 24, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$clean['glass_opacity'] = isset( $input['glass_opacity'] ) ? max( 5, min( 100, (int) $input['glass_opacity'] ) ) : $defaults['glass_opacity'];
	$clean['glass_blur']    = isset( $input['glass_blur'] ) ? max( 0, min( 32, (int) $input['glass_blur'] ) ) : $defaults['glass_blur'];

	$checkboxes = array(
		'borderless',
		'ambient_glow',
		'show_header_search',
		'show_header_cta',
		'show_author_card',
		'show_newsletter',
		'show_more_stories',
		'show_extra_widgets',
		'perf_preload_fonts',
		'perf_preload_lcp',
	);
	foreach ( $checkboxes as $key ) {
		$clean[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
	}

	$colors = array(
		'color_canvas',
		'color_surface',
		'color_accent',
		'color_accent_hover',
		'color_heading',
		'color_body',
		'color_muted',
	);
	foreach ( $colors as $key ) {
		$val           = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
		$clean[ $key ] = $val ? $val : $defaults[ $key ];
	}

	$texts = array(
		'header_cta_text',
		'author_name',
		'author_role',
		'newsletter_title',
		'newsletter_btn_text',
		'footer_copyright',
	);
	foreach ( $texts as $key ) {
		$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : $defaults[ $key ];
	}

	$textareas = array( 'newsletter_desc', 'footer_about' );
	foreach ( $textareas as $key ) {
		$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_textarea_field( $input[ $key ] ) : $defaults[ $key ];
	}

	$urls = array(
		'header_cta_url',
		'author_avatar',
		'newsletter_btn_url',
	);
	foreach ( $urls as $key ) {
		$raw           = isset( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';
		$clean[ $key ] = ( '' !== $raw && '#' === $raw[0] )
			? '#' . preg_replace( '/[^A-Za-z0-9_-]/', '', substr( $raw, 1 ) )
			: esc_url_raw( $raw );
	}

	return $clean;
}

/**
 * Renders the Appearance -> Flash SEO Settings page.
 */
function flash_seo_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts    = flash_seo_get_options();
	$presets = flash_seo_get_design_presets();
	$status  = function_exists( 'flash_seo_get_seo_companion_status' ) ? flash_seo_get_seo_companion_status() : array(
		'companion_active'    => false,
		'companion_installed' => false,
		'companion_file'      => 'flash-seo-companion/flash-seo-companion.php',
		'seo_plugin_name'     => '',
	);
	$plugins = function_exists( 'flash_seo_get_compatible_seo_plugins' ) ? flash_seo_get_compatible_seo_plugins() : array();
	?>
	<div class="wrap wp-seo-admin-wrap">
		<div class="wp-seo-admin-hero">
			<div>
				<h1><?php esc_html_e( 'Flash SEO Theme Settings', 'flash-seo' ); ?></h1>
				<p><?php esc_html_e( 'Customise design style (Liquid Glass, Default White, Flat Box, Midnight Glass), sidebar position, border mode, corner radius, colour palette, and layout sections.', 'flash-seo' ); ?></p>
			</div>
			<div class="wp-seo-admin-badges">
				<?php if ( ! empty( $status['companion_active'] ) ) : ?>
					<span class="wp-seo-badge wp-seo-badge--ok"><?php esc_html_e( 'Flash SEO Companion: Active', 'flash-seo' ); ?></span>
					<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'options-general.php?page=flash-seo-companion' ) ); ?>">
						<?php esc_html_e( 'Companion SEO Settings', 'flash-seo' ); ?>
					</a>
				<?php elseif ( '' !== $status['seo_plugin_name'] ) : ?>
					<span class="wp-seo-badge wp-seo-badge--ok">
						<?php
						printf(
							/* translators: %s: Active SEO plugin name. */
							esc_html__( 'SEO Plugin Active: %s', 'flash-seo' ),
							esc_html( $status['seo_plugin_name'] )
						);
						?>
					</span>
				<?php elseif ( ! empty( $status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
					<a class="button button-primary" href="<?php echo esc_url( flash_seo_get_companion_activate_url( $status['companion_file'] ) ); ?>">
						<?php esc_html_e( 'Activate Flash SEO Companion', 'flash-seo' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<?php settings_errors( 'flash_seo_options' ); ?>

		<form method="post" action="options.php" class="wp-seo-admin-form">
			<?php settings_fields( 'flash_seo_options_group' ); ?>

			<div class="wp-seo-admin-card">
				<h2><?php esc_html_e( '1. Design Style & Liquid Glass', 'flash-seo' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Pick a starting preset below — it updates the sliders and colour pickers immediately, and you can still fine-tune any control manually.', 'flash-seo' ); ?></p>

				<div class="wp-seo-preset-grid" role="radiogroup" aria-label="<?php esc_attr_e( 'Design Preset', 'flash-seo' ); ?>">
					<?php foreach ( $presets as $slug => $preset ) : ?>
						<label class="wp-seo-preset-tile <?php echo ( $opts['design_preset'] === $slug ) ? 'is-selected' : ''; ?>">
							<input type="radio" name="flash_seo_options[design_preset]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $opts['design_preset'], $slug ); ?> class="wp-seo-preset-radio" />
							<span class="wp-seo-preset-swatch wp-seo-preset-swatch--<?php echo esc_attr( $slug ); ?>" aria-hidden="true"></span>
							<strong><?php echo esc_html( $preset['label'] ); ?></strong>
							<span><?php echo esc_html( $preset['desc'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Sidebar Position', 'flash-seo' ); ?></th>
						<td>
							<fieldset class="wp-seo-inline-radios">
								<label><input type="radio" name="flash_seo_options[sidebar_position]" value="right" <?php checked( $opts['sidebar_position'], 'right' ); ?> /> <?php esc_html_e( 'Right Sidebar', 'flash-seo' ); ?></label>
								<label><input type="radio" name="flash_seo_options[sidebar_position]" value="left" <?php checked( $opts['sidebar_position'], 'left' ); ?> /> <?php esc_html_e( 'Left Sidebar', 'flash-seo' ); ?></label>
								<label><input type="radio" name="flash_seo_options[sidebar_position]" value="none" <?php checked( $opts['sidebar_position'], 'none' ); ?> /> <?php esc_html_e( 'No Sidebar (Full Width)', 'flash-seo' ); ?></label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Card & Panel Borders', 'flash-seo' ); ?></th>
						<td>
							<fieldset class="wp-seo-inline-radios">
								<label><input type="radio" name="flash_seo_options[borderless]" value="0" <?php checked( (int) $opts['borderless'], 0 ); ?> /> <?php esc_html_e( 'With Border', 'flash-seo' ); ?></label>
								<label><input type="radio" name="flash_seo_options[borderless]" value="1" <?php checked( (int) $opts['borderless'], 1 ); ?> /> <?php esc_html_e( 'Non-Border (Borderless)', 'flash-seo' ); ?></label>
							</fieldset>
							<p class="description"><?php esc_html_e( 'Choose Non-Border to remove outer borders from cards, sidebar panels, header, footer, inputs and thumbnails.', 'flash-seo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Background Lighting', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check">
								<input type="checkbox" id="wp_seo_ambient_glow" name="flash_seo_options[ambient_glow]" value="1" <?php checked( (int) $opts['ambient_glow'], 1 ); ?> />
								<?php esc_html_e( 'Show smooth ambient light glow behind Liquid Glass (clean seamless background, no boxed or grid lines)', 'flash-seo' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wp_seo_box_radius"><?php esc_html_e( 'Box Corner Radius', 'flash-seo' ); ?></label></th>
						<td>
							<input type="range" id="wp_seo_box_radius" name="flash_seo_options[box_radius]" min="0" max="24" step="1" value="<?php echo esc_attr( (string) $opts['box_radius'] ); ?>" class="wp-seo-range" data-unit="px" />
							<output for="wp_seo_box_radius" class="wp-seo-range-val"><?php echo esc_html( (string) $opts['box_radius'] ); ?>px</output>
							<p class="description"><?php esc_html_e( 'Default 5px for clean Liquid Glass corners, 0px for Flat Box, or up to 24px for softer cards.', 'flash-seo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wp_seo_glass_opacity"><?php esc_html_e( 'Liquid Glass Opacity', 'flash-seo' ); ?></label></th>
						<td>
							<input type="range" id="wp_seo_glass_opacity" name="flash_seo_options[glass_opacity]" min="5" max="100" step="1" value="<?php echo esc_attr( (string) $opts['glass_opacity'] ); ?>" class="wp-seo-range" data-unit="%" />
							<output for="wp_seo_glass_opacity" class="wp-seo-range-val"><?php echo esc_html( (string) $opts['glass_opacity'] ); ?>%</output>
							<p class="description"><?php esc_html_e( 'Lower values (12%–24%) create clearer, more transparent liquid glass lenses.', 'flash-seo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wp_seo_glass_blur"><?php esc_html_e( 'Glass Backdrop Blur', 'flash-seo' ); ?></label></th>
						<td>
							<input type="range" id="wp_seo_glass_blur" name="flash_seo_options[glass_blur]" min="0" max="32" step="1" value="<?php echo esc_attr( (string) $opts['glass_blur'] ); ?>" class="wp-seo-range" data-unit="px" />
							<output for="wp_seo_glass_blur" class="wp-seo-range-val"><?php echo esc_html( (string) $opts['glass_blur'] ); ?>px</output>
						</td>
					</tr>
				</table>
			</div>

			<div class="wp-seo-admin-card">
				<h2><?php esc_html_e( '2. Colour Palette', 'flash-seo' ); ?></h2>
				<div class="wp-seo-color-grid">
					<?php
					$color_fields = array(
						'color_canvas'       => __( 'Canvas Background', 'flash-seo' ),
						'color_surface'      => __( 'Glass / Card Tint', 'flash-seo' ),
						'color_accent'       => __( 'Accent Colour', 'flash-seo' ),
						'color_accent_hover' => __( 'Accent Hover', 'flash-seo' ),
						'color_heading'      => __( 'Heading Text', 'flash-seo' ),
						'color_body'         => __( 'Body Text', 'flash-seo' ),
						'color_muted'        => __( 'Muted / Meta Text', 'flash-seo' ),
					);
					foreach ( $color_fields as $key => $label ) :
						?>
						<div class="wp-seo-color-item">
							<label for="wp_seo_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
							<input type="text" id="wp_seo_<?php echo esc_attr( $key ); ?>" name="flash_seo_options[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $opts[ $key ] ); ?>" class="wp-seo-color-picker" />
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="wp-seo-admin-card">
				<h2><?php esc_html_e( '3. Header, Sidebar & Footer Layout', 'flash-seo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Header Controls', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_header_search]" value="1" <?php checked( (int) $opts['show_header_search'], 1 ); ?> /> <?php esc_html_e( 'Show expandable Search button', 'flash-seo' ); ?></label><br />
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_header_cta]" value="1" <?php checked( (int) $opts['show_header_cta'], 1 ); ?> /> <?php esc_html_e( 'Show Subscribe / CTA button', 'flash-seo' ); ?></label>
							<div class="wp-seo-inline-inputs">
								<input type="text" name="flash_seo_options[header_cta_text]" value="<?php echo esc_attr( $opts['header_cta_text'] ); ?>" placeholder="<?php esc_attr_e( 'Button Label', 'flash-seo' ); ?>" />
								<input type="text" name="flash_seo_options[header_cta_url]" value="<?php echo esc_attr( $opts['header_cta_url'] ); ?>" placeholder="#newsletter" class="regular-text" />
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Social Links Menu', 'flash-seo' ); ?></th>
						<td>
							<p class="description">
								<?php
								printf(
									/* translators: %s: Link to Appearance -> Menus. */
									wp_kses(
										__( 'Assign custom links to the <strong>Social Links Menu</strong> location under <a href="%s">Appearance &rarr; Menus</a> to display auto-detected social icons in the header, author card and footer.', 'flash-seo' ),
										array(
											'strong' => array(),
											'a'      => array( 'href' => array() ),
										)
									),
									esc_url( admin_url( 'nav-menus.php?action=locations' ) )
								);
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Sidebar Author Card', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_author_card]" value="1" <?php checked( (int) $opts['show_author_card'], 1 ); ?> /> <?php esc_html_e( 'Display Author Card on index & archive sidebars', 'flash-seo' ); ?></label>
							<div class="wp-seo-inline-inputs">
								<input type="text" name="flash_seo_options[author_name]" value="<?php echo esc_attr( $opts['author_name'] ); ?>" placeholder="<?php esc_attr_e( 'Author Name (defaults to Site Name)', 'flash-seo' ); ?>" />
								<input type="text" name="flash_seo_options[author_role]" value="<?php echo esc_attr( $opts['author_role'] ); ?>" placeholder="<?php esc_attr_e( 'Role / Title', 'flash-seo' ); ?>" class="regular-text" />
							</div>
							<div class="wp-seo-inline-inputs">
								<input type="text" id="wp_seo_author_avatar" name="flash_seo_options[author_avatar]" value="<?php echo esc_attr( $opts['author_avatar'] ); ?>" placeholder="<?php esc_attr_e( 'Avatar URL (leave empty for theme default)', 'flash-seo' ); ?>" class="regular-text" />
								<button type="button" class="button wp-seo-upload-btn" data-target="#wp_seo_author_avatar"><?php esc_html_e( 'Choose Image', 'flash-seo' ); ?></button>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Sidebar Newsletter Card', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_newsletter]" value="1" <?php checked( (int) $opts['show_newsletter'], 1 ); ?> /> <?php esc_html_e( 'Show Newsletter CTA card', 'flash-seo' ); ?></label>
							<div class="wp-seo-inline-inputs">
								<input type="text" name="flash_seo_options[newsletter_title]" value="<?php echo esc_attr( $opts['newsletter_title'] ); ?>" placeholder="<?php esc_attr_e( 'Heading', 'flash-seo' ); ?>" />
								<input type="text" name="flash_seo_options[newsletter_btn_text]" value="<?php echo esc_attr( $opts['newsletter_btn_text'] ); ?>" placeholder="<?php esc_attr_e( 'Button Label', 'flash-seo' ); ?>" />
								<input type="text" name="flash_seo_options[newsletter_btn_url]" value="<?php echo esc_attr( $opts['newsletter_btn_url'] ); ?>" placeholder="https://..." />
							</div>
							<textarea name="flash_seo_options[newsletter_desc]" rows="2" class="large-text"><?php echo esc_textarea( $opts['newsletter_desc'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'More Stories & Footer', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_more_stories]" value="1" <?php checked( (int) $opts['show_more_stories'], 1 ); ?> /> <?php esc_html_e( 'Show 4-column More Stories showcase above footer', 'flash-seo' ); ?></label><br />
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[show_extra_widgets]" value="1" <?php checked( (int) $opts['show_extra_widgets'], 1 ); ?> /> <?php esc_html_e( 'Append Appearance -> Widgets (Main Sidebar) below built-in sidebar sections', 'flash-seo' ); ?></label>
							<p><textarea name="flash_seo_options[footer_about]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Short site summary for footer (defaults to Site Tagline)', 'flash-seo' ); ?>"><?php echo esc_textarea( $opts['footer_about'] ); ?></textarea></p>
							<p><input type="text" name="flash_seo_options[footer_copyright]" value="<?php echo esc_attr( $opts['footer_copyright'] ); ?>" placeholder="<?php esc_attr_e( 'Optional custom copyright line (leave blank for automatic © Year Site Name)', 'flash-seo' ); ?>" class="large-text" /></p>
						</td>
					</tr>
				</table>
			</div>

			<div class="wp-seo-admin-card">
				<h2><?php esc_html_e( '4. Core Web Vitals Preloading & SEO Plugin Compatibility', 'flash-seo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Asset Preloading', 'flash-seo' ); ?></th>
						<td>
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[perf_preload_fonts]" value="1" <?php checked( (int) $opts['perf_preload_fonts'], 1 ); ?> /> <?php esc_html_e( 'Preload local WOFF2 fonts (0 external font requests, 0 CLS)', 'flash-seo' ); ?></label><br />
							<label class="wp-seo-check"><input type="checkbox" name="flash_seo_options[perf_preload_lcp]" value="1" <?php checked( (int) $opts['perf_preload_lcp'], 1 ); ?> /> <?php esc_html_e( 'Preload above-the-fold LCP featured image with fetchpriority="high"', 'flash-seo' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Companion & SEO Plugins', 'flash-seo' ); ?></th>
						<td>
							<p class="description">
								<?php esc_html_e( 'Following WordPress.org theme guidelines, Technical SEO (Meta Descriptions, Canonicals, Schema.org @graph, WooCommerce MerchantReturnPolicy, and /llms.txt) lives in the optional Flash SEO Companion plugin or your preferred WordPress.org SEO plugin.', 'flash-seo' ); ?>
							</p>
							<?php if ( ! empty( $status['companion_active'] ) ) : ?>
								<p>
									<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'options-general.php?page=flash-seo-companion' ) ); ?>">
										<?php esc_html_e( 'Manage Flash SEO Companion Settings', 'flash-seo' ); ?>
									</a>
								</p>
							<?php elseif ( ! empty( $status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
								<p>
									<a class="button button-primary" href="<?php echo esc_url( flash_seo_get_companion_activate_url( $status['companion_file'] ) ); ?>">
										<?php esc_html_e( 'Activate Flash SEO Companion', 'flash-seo' ); ?>
									</a>
								</p>
							<?php elseif ( current_user_can( 'install_plugins' ) ) : ?>
								<p>
									<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=flash-seo-companion&tab=search&type=term' ) ); ?>">
										<?php esc_html_e( 'Search Flash SEO Companion', 'flash-seo' ); ?>
									</a>
									<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'plugin-install.php?tab=upload' ) ); ?>">
										<?php esc_html_e( 'Upload Companion ZIP', 'flash-seo' ); ?>
									</a>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $plugins ) && current_user_can( 'install_plugins' ) ) : ?>
								<p class="description">
									<?php esc_html_e( 'Compatible WordPress.org SEO plugins:', 'flash-seo' ); ?>
									<?php
									$links = array();
									foreach ( $plugins as $item ) {
										$url     = add_query_arg(
											array(
												's'    => $item['slug'],
												'tab'  => 'search',
												'type' => 'term',
											),
											admin_url( 'plugin-install.php' )
										);
										$links[] = sprintf(
											'<a href="%1$s">%2$s</a>',
											esc_url( $url ),
											esc_html( $item['name'] )
										);
									}
									echo wp_kses(
										implode( ' &middot; ', $links ),
										array( 'a' => array( 'href' => array() ) )
									);
									?>
								</p>
							<?php endif; ?>
						</td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Flash SEO Settings', 'flash-seo' ) ); ?>
		</form>
	</div>
	<?php
}
