<?php
/**
 * Plugin Name:       Flash SEO Companion
 * Plugin URI:        https://github.com/arramuse-lab/FlashSEO-WorpressTheme/tree/companion-plugin
 * Description:       Optional companion plugin for the Flash SEO theme providing built-in Technical SEO (meta descriptions, non-singular canonicals, wp_robots, Open Graph, Twitter Cards, Schema.org @graph JSON-LD), WooCommerce MerchantReturnPolicy enrichment, dynamic /llms.txt for Agentic Browsing, and optional head/CSS performance trimming. Automatically yields whenever Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Komara
 * Author URI:        https://github.com/arramuse-lab
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       flash-seo-companion
 * Domain Path:       /languages
 *
 * @package FlashSEOCompanion
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'FLASH_SEO_COMPANION_VERSION' ) ) {
	define( 'FLASH_SEO_COMPANION_VERSION', '1.0.0' );
}

if ( ! defined( 'FLASH_SEO_COMPANION_DIR' ) ) {
	define( 'FLASH_SEO_COMPANION_DIR', plugin_dir_path( __FILE__ ) );
}

require_once FLASH_SEO_COMPANION_DIR . 'includes/settings.php';
require_once FLASH_SEO_COMPANION_DIR . 'includes/seo.php';
require_once FLASH_SEO_COMPANION_DIR . 'includes/agentic.php';
require_once FLASH_SEO_COMPANION_DIR . 'includes/performance.php';

/**
 * Loads plugin translations.
 */
function flash_seo_companion_load_textdomain() {
	load_plugin_textdomain(
		'flash-seo-companion',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'flash_seo_companion_load_textdomain' );

/**
 * Adds a quick Settings action link on the Plugins screen.
 *
 * @param string[] $links Existing plugin action links.
 * @return string[]
 */
function flash_seo_companion_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=flash-seo-companion' ) ),
		esc_html__( 'Settings', 'flash-seo-companion' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'flash_seo_companion_action_links' );
