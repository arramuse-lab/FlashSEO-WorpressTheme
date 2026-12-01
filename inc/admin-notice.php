<?php
/**
 * WordPress.org-compliant post-activation welcome & companion/SEO recommendation notice.
 *
 * Uses the core admin_notices API with permanent per-user dismissal, zero redirects
 * on activation, zero auto-installation, and links exclusively to WordPress core
 * plugin installer screens and WordPress.org-hosted plugins.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the list of popular WordPress.org-hosted SEO plugins compatible with Flash SEO.
 *
 * @return array<string,array{name:string,slug:string,active:bool}>
 */
function flash_seo_get_compatible_seo_plugins() {
	return array(
		'yoast'     => array(
			'name'   => 'Yoast SEO',
			'slug'   => 'wordpress-seo',
			'active' => defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ),
		),
		'rank-math' => array(
			'name'   => 'Rank Math SEO',
			'slug'   => 'seo-by-rank-math',
			'active' => defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ),
		),
		'aioseo'    => array(
			'name'   => 'All in One SEO',
			'slug'   => 'all-in-one-seo-pack',
			'active' => defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ),
		),
		'seopress'  => array(
			'name'   => 'SEOPress',
			'slug'   => 'wp-seopress',
			'active' => defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ),
		),
		'tsf'       => array(
			'name'   => 'The SEO Framework',
			'slug'   => 'autodescription',
			'active' => defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ),
		),
	);
}

/**
 * Inspects whether Flash SEO Companion or a compatible SEO plugin is active/installed.
 *
 * @return array{companion_active:bool,companion_installed:bool,companion_file:string,seo_plugin_name:string}
 */
function flash_seo_get_seo_companion_status() {
	$companion_file      = 'flash-seo-companion/flash-seo-companion.php';
	$companion_active    = defined( 'FLASH_SEO_COMPANION_VERSION' );
	$companion_installed = $companion_active || ( defined( 'WP_PLUGIN_DIR' ) && file_exists( WP_PLUGIN_DIR . '/' . $companion_file ) );
	$seo_plugin_name     = '';

	foreach ( flash_seo_get_compatible_seo_plugins() as $plugin ) {
		if ( ! empty( $plugin['active'] ) ) {
			$seo_plugin_name = $plugin['name'];
			break;
		}
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Builds a nonce-protected WordPress core activation link for Flash SEO Companion.
 *
 * @param string $plugin_file Relative plugin file path.
 * @return string
 */
function flash_seo_get_companion_activate_url( $plugin_file ) {
	return wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'activate',
				'plugin' => $plugin_file,
			),
			admin_url( 'plugins.php' )
		),
		'activate-plugin_' . $plugin_file
	);
}

/**
 * Handles permanent dismissal of the Flash SEO welcome admin notice.
 */
function flash_seo_handle_dismiss_welcome_notice() {
	if ( ! isset( $_GET['flash_seo_dismiss_notice'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'flash_seo_dismiss_welcome' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'flash_seo_welcome_dismissed', 1 );
	wp_safe_redirect( remove_query_arg( array( 'flash_seo_dismiss_notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'flash_seo_handle_dismiss_welcome_notice' );

/**
 * Resets welcome notice dismissal when the user freshly switches to Flash SEO.
 */
function flash_seo_reset_welcome_notice_on_switch() {
	delete_user_meta( get_current_user_id(), 'flash_seo_welcome_dismissed' );
}
add_action( 'after_switch_theme', 'flash_seo_reset_welcome_notice_on_switch' );

/**
 * Renders a dismissible core WordPress admin notice after theme activation recommending
 * Flash SEO Companion or a compatible popular SEO plugin from WordPress.org.
 */
function flash_seo_render_welcome_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'flash_seo_welcome_dismissed', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins', 'appearance_page_flash-seo-settings' ), true ) ) {
		return;
	}

	$status = flash_seo_get_seo_companion_status();

	// Hide automatically once Flash SEO Companion or a supported SEO plugin is active.
	if ( $status['companion_active'] || '' !== $status['seo_plugin_name'] ) {
		return;
	}

	$dismiss_url = wp_nonce_url(
		add_query_arg( 'flash_seo_dismiss_notice', '1' ),
		'flash_seo_dismiss_welcome'
	);
	$settings_url = admin_url( 'themes.php?page=flash-seo-settings' );
	$plugins      = flash_seo_get_compatible_seo_plugins();
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'Thank you for activating Flash SEO!', 'flash-seo' ); ?></strong>
			<?php
			if ( $status['companion_installed'] ) {
				esc_html_e(
					'Flash SEO Companion is installed on this site. Activate it now for built-in Technical SEO, Schema.org JSON-LD, WooCommerce MerchantReturnPolicy, and /llms.txt — or install a compatible SEO plugin from WordPress.org below.',
					'flash-seo'
				);
			} else {
				esc_html_e(
					'Flash SEO is ready to customise under Appearance → Flash SEO Settings. For Technical SEO, meta descriptions, XML sitemaps, and Schema.org structured data, install any compatible SEO plugin from WordPress.org below.',
					'flash-seo'
				);
			}
			?>
		</p>
		<p>
			<?php if ( $status['companion_installed'] && current_user_can( 'activate_plugins' ) ) : ?>
				<a class="button button-primary" href="<?php echo esc_url( flash_seo_get_companion_activate_url( $status['companion_file'] ) ); ?>">
					<?php esc_html_e( 'Activate Flash SEO Companion', 'flash-seo' ); ?>
				</a>
				<a class="button button-secondary" href="<?php echo esc_url( $settings_url ); ?>">
					<?php esc_html_e( 'Theme Settings', 'flash-seo' ); ?>
				</a>
			<?php else : ?>
				<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>">
					<?php esc_html_e( 'Open Theme Settings', 'flash-seo' ); ?>
				</a>
				<?php if ( current_user_can( 'install_plugins' ) ) : ?>
					<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=seo&tab=search&type=term' ) ); ?>">
						<?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'flash-seo' ); ?>
					</a>
				<?php endif; ?>
			<?php endif; ?>

			<a class="button-link" style="margin-left: 10px;" href="<?php echo esc_url( $dismiss_url ); ?>">
				<?php esc_html_e( 'Dismiss this notice', 'flash-seo' ); ?>
			</a>
		</p>
		<?php if ( current_user_can( 'install_plugins' ) ) : ?>
			<p>
				<?php esc_html_e( 'Or install a compatible popular SEO plugin from WordPress.org:', 'flash-seo' ); ?>
				<?php
				$plugin_links = array();
				foreach ( $plugins as $item ) {
					$install_search_url = add_query_arg(
						array(
							's'    => $item['slug'],
							'tab'  => 'search',
							'type' => 'term',
						),
						admin_url( 'plugin-install.php' )
					);
					$plugin_links[] = sprintf(
						'<a href="%1$s">%2$s</a>',
						esc_url( $install_search_url ),
						esc_html( $item['name'] )
					);
				}
				echo wp_kses(
					implode( ' &middot; ', $plugin_links ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				);
				?>
			</p>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'admin_notices', 'flash_seo_render_welcome_admin_notice' );
