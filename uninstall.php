<?php
/**
 * Uninstall handler for Flash SEO Companion.
 *
 * @package FlashSEOCompanion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'flash_seo_companion_options' );
