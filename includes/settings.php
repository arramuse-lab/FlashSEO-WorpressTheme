<?php
/**
 * Settings page and options management for Flash SEO Companion.
 *
 * @package FlashSEOCompanion
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns default options for Flash SEO Companion.
 *
 * @return array<string,mixed>
 */
function flash_seo_companion_default_options() {
	return array(
		'seo_enabled'         => 1,
		'agentic_llms_txt'    => 1,
		'wc_return_country'   => '',
		'wc_return_days'      => 30,
		'wc_return_method'    => 'https://schema.org/ReturnByMail',
		'wc_return_fees'      => 'https://schema.org/FreeReturn',
		'wc_return_url'       => '',
		'perf_disable_emojis' => 1,
		'perf_trim_block_css' => 1,
	);
}

/**
 * Retrieves merged companion options.
 *
 * @return array<string,mixed>
 */
function flash_seo_companion_get_options() {
	$saved = get_option( 'flash_seo_companion_options', array() );
	$saved = is_array( $saved ) ? $saved : array();

	return wp_parse_args( $saved, flash_seo_companion_default_options() );
}

/**
 * Registers the Settings -> Flash SEO Companion page.
 */
function flash_seo_companion_add_settings_page() {
	add_options_page(
		__( 'Flash SEO Companion', 'flash-seo-companion' ),
		__( 'Flash SEO Companion', 'flash-seo-companion' ),
		'manage_options',
		'flash-seo-companion',
		'flash_seo_companion_render_settings_page'
	);
}
add_action( 'admin_menu', 'flash_seo_companion_add_settings_page' );

/**
 * Registers companion settings with sanitization callback.
 */
function flash_seo_companion_register_settings() {
	register_setting(
		'flash_seo_companion_group',
		'flash_seo_companion_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'flash_seo_companion_sanitize_options',
			'default'           => flash_seo_companion_default_options(),
		)
	);
}
add_action( 'admin_init', 'flash_seo_companion_register_settings' );

/**
 * Sanitizes companion settings safely.
 *
 * @param mixed $input Raw POST input.
 * @return array<string,mixed>
 */
function flash_seo_companion_sanitize_options( $input ) {
	$defaults = flash_seo_companion_default_options();
	$input    = is_array( $input ) ? $input : array();
	$clean    = array();

	$valid_methods = array(
		'https://schema.org/ReturnByMail',
		'https://schema.org/ReturnInStore',
		'https://schema.org/ReturnAtKiosk',
	);
	$valid_fees    = array(
		'https://schema.org/FreeReturn',
		'https://schema.org/ReturnShippingFees',
		'https://schema.org/RestockingFees',
	);

	$checkboxes = array(
		'seo_enabled',
		'agentic_llms_txt',
		'perf_disable_emojis',
		'perf_trim_block_css',
	);
	foreach ( $checkboxes as $key ) {
		$clean[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
	}

	$country                    = isset( $input['wc_return_country'] ) ? strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) $input['wc_return_country'] ) ) : '';
	$clean['wc_return_country'] = substr( $country, 0, 2 );
	$clean['wc_return_days']    = isset( $input['wc_return_days'] ) ? max( 0, min( 365, (int) $input['wc_return_days'] ) ) : $defaults['wc_return_days'];
	$clean['wc_return_method']  = ( isset( $input['wc_return_method'] ) && in_array( $input['wc_return_method'], $valid_methods, true ) ) ? $input['wc_return_method'] : $defaults['wc_return_method'];
	$clean['wc_return_fees']    = ( isset( $input['wc_return_fees'] ) && in_array( $input['wc_return_fees'], $valid_fees, true ) ) ? $input['wc_return_fees'] : $defaults['wc_return_fees'];
	$clean['wc_return_url']     = isset( $input['wc_return_url'] ) ? esc_url_raw( trim( (string) $input['wc_return_url'] ) ) : '';

	return $clean;
}

/**
 * Renders the Settings -> Flash SEO Companion page using core WordPress admin UI.
 */
function flash_seo_companion_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opts    = flash_seo_companion_get_options();
	$yielded = function_exists( 'flash_seo_companion_has_seo_plugin' ) && flash_seo_companion_has_seo_plugin();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Flash SEO Companion Settings', 'flash-seo-companion' ); ?></h1>
		<p>
			<?php esc_html_e( 'Configure Technical SEO, Schema.org @graph JSON-LD, WooCommerce MerchantReturnPolicy enrichment, Agentic Browsing (/llms.txt), and optional performance trimming.', 'flash-seo-companion' ); ?>
		</p>

		<?php if ( $yielded ) : ?>
			<div class="notice notice-info inline">
				<p>
					<?php esc_html_e( 'Another dedicated SEO plugin (Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework) is currently active. Flash SEO Companion automatically yields all meta tags and Schema.org JSON-LD output to prevent duplicates.', 'flash-seo-companion' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<p>
			<a class="button button-secondary" href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'Preview /llms.txt', 'flash-seo-companion' ); ?>
			</a>
			<?php if ( 'flash-seo' === get_template() ) : ?>
				<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'themes.php?page=flash-seo-settings' ) ); ?>">
					<?php esc_html_e( 'Open Theme Design Settings', 'flash-seo-companion' ); ?>
				</a>
			<?php endif; ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'flash_seo_companion_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Technical SEO & Schema', 'flash-seo-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="flash_seo_companion_options[seo_enabled]" value="1" <?php checked( (int) $opts['seo_enabled'], 1 ); ?> />
							<?php esc_html_e( 'Enable built-in Meta Descriptions, Non-Singular Canonicals, wp_robots (noindex/follow on search & 404), Open Graph, Twitter Cards & Schema.org @graph', 'flash-seo-companion' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="flash_seo_companion_options[agentic_llms_txt]" value="1" <?php checked( (int) $opts['agentic_llms_txt'], 1 ); ?> />
							<?php esc_html_e( 'Serve dynamic /llms.txt Markdown endpoint for Agentic Browsing (yields to physical llms.txt)', 'flash-seo-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'WooCommerce MerchantReturnPolicy', 'flash-seo-companion' ); ?></th>
					<td>
						<p>
							<label for="fsc_wc_country"><?php esc_html_e( 'Country Code (ISO 2-letter):', 'flash-seo-companion' ); ?></label>
							<input type="text" id="fsc_wc_country" name="flash_seo_companion_options[wc_return_country]" value="<?php echo esc_attr( $opts['wc_return_country'] ); ?>" placeholder="ID / US" size="8" maxlength="2" />
							&nbsp;
							<label for="fsc_wc_days"><?php esc_html_e( 'Return Days:', 'flash-seo-companion' ); ?></label>
							<input type="number" id="fsc_wc_days" name="flash_seo_companion_options[wc_return_days]" value="<?php echo esc_attr( (string) $opts['wc_return_days'] ); ?>" min="0" max="365" class="small-text" />
						</p>
						<p>
							<select name="flash_seo_companion_options[wc_return_fees]" aria-label="<?php esc_attr_e( 'Return Fees', 'flash-seo-companion' ); ?>">
								<option value="https://schema.org/FreeReturn" <?php selected( $opts['wc_return_fees'], 'https://schema.org/FreeReturn' ); ?>><?php esc_html_e( 'Free Return', 'flash-seo-companion' ); ?></option>
								<option value="https://schema.org/ReturnShippingFees" <?php selected( $opts['wc_return_fees'], 'https://schema.org/ReturnShippingFees' ); ?>><?php esc_html_e( 'Customer Pays Return Shipping', 'flash-seo-companion' ); ?></option>
								<option value="https://schema.org/RestockingFees" <?php selected( $opts['wc_return_fees'], 'https://schema.org/RestockingFees' ); ?>><?php esc_html_e( 'Restocking Fees Apply', 'flash-seo-companion' ); ?></option>
							</select>
							<select name="flash_seo_companion_options[wc_return_method]" aria-label="<?php esc_attr_e( 'Return Method', 'flash-seo-companion' ); ?>">
								<option value="https://schema.org/ReturnByMail" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnByMail' ); ?>><?php esc_html_e( 'Return by Mail', 'flash-seo-companion' ); ?></option>
								<option value="https://schema.org/ReturnInStore" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnInStore' ); ?>><?php esc_html_e( 'Return in Store', 'flash-seo-companion' ); ?></option>
								<option value="https://schema.org/ReturnAtKiosk" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnAtKiosk' ); ?>><?php esc_html_e( 'Return at Kiosk', 'flash-seo-companion' ); ?></option>
							</select>
						</p>
						<p>
							<input type="url" name="flash_seo_companion_options[wc_return_url]" value="<?php echo esc_attr( $opts['wc_return_url'] ); ?>" placeholder="<?php esc_attr_e( 'Return Policy Page URL (optional)', 'flash-seo-companion' ); ?>" class="regular-text" />
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Performance Trimming', 'flash-seo-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="flash_seo_companion_options[perf_disable_emojis]" value="1" <?php checked( (int) $opts['perf_disable_emojis'], 1 ); ?> />
							<?php esc_html_e( 'Remove WordPress emoji scripts and extra head links (wp_generator, rsd_link, shortlink)', 'flash-seo-companion' ); ?>
						</label>
						<br />
						<label>
							<input type="checkbox" name="flash_seo_companion_options[perf_trim_block_css]" value="1" <?php checked( (int) $opts['perf_trim_block_css'], 1 ); ?> />
							<?php esc_html_e( 'Unload unused core block CSS on non-singular views (index, archive, search, 404)', 'flash-seo-companion' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<?php submit_button( __( 'Save Companion Settings', 'flash-seo-companion' ) ); ?>
		</form>
	</div>
	<?php
}
