<?php
/**
 * Theme header template (100% wp-seo-* semantic classes).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flashseo_opts    = flashseo_get_options();
$flashseo_is_home = is_front_page() && is_home() && ! is_paged();
$flashseo_socials = array(
	'facebook'  => array(
		'label' => __( 'Facebook', 'flashseo' ),
		'url'   => $flashseo_opts['social_facebook'],
	),
	'x'         => array(
		'label' => __( 'X', 'flashseo' ),
		'url'   => $flashseo_opts['social_x'],
	),
	'instagram' => array(
		'label' => __( 'Instagram', 'flashseo' ),
		'url'   => $flashseo_opts['social_instagram'],
	),
	'youtube'   => array(
		'label' => __( 'YouTube', 'flashseo' ),
		'url'   => $flashseo_opts['social_youtube'],
	),
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="wp-seo-skip-link" href="#wp-seo-main"><?php esc_html_e( 'Skip to content', 'flashseo' ); ?></a>

<header class="wp-seo-header" role="banner">
	<div class="wp-seo-container wp-seo-header-bar">
		<div class="wp-seo-brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			if ( $flashseo_is_home ) :
				?>
				<h1 class="wp-seo-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="wp-seo-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>
		</div>

		<nav class="wp-seo-nav" id="wp-seo-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'flashseo' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wp-seo-nav-list',
					'depth'          => 2,
					'fallback_cb'    => 'flashseo_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="wp-seo-header-actions">
			<ul class="wp-seo-social-list wp-seo-header-social" aria-label="<?php esc_attr_e( 'Social Profiles', 'flashseo' ); ?>">
				<?php
				foreach ( $flashseo_socials as $network => $item ) :
					if ( '' === $item['url'] ) {
						continue;
					}
					?>
					<li>
						<a class="wp-seo-social-orb wp-seo-social-<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $item['label'] ); ?>">
							<?php echo flashseo_icon_svg( $network ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( ! empty( $flashseo_opts['show_header_search'] ) ) : ?>
				<div class="wp-seo-header-search">
					<button type="button" class="wp-seo-icon-btn" id="wp-seo-search-toggle" aria-expanded="false" aria-controls="wp-seo-search-popover" aria-label="<?php esc_attr_e( 'Toggle search form', 'flashseo' ); ?>">
						<?php echo flashseo_icon_svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<div class="wp-seo-search-popover wp-seo-glass" id="wp-seo-search-popover" hidden>
						<?php get_search_form(); ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $flashseo_opts['show_header_cta'] ) && '' !== $flashseo_opts['header_cta_text'] ) : ?>
				<a class="wp-seo-btn wp-seo-header-cta" href="<?php echo esc_url( $flashseo_opts['header_cta_url'] ); ?>">
					<?php echo esc_html( $flashseo_opts['header_cta_text'] ); ?>
				</a>
			<?php endif; ?>

			<button type="button" class="wp-seo-icon-btn wp-seo-menu-toggle" id="wp-seo-menu-toggle" aria-expanded="false" aria-controls="wp-seo-primary-nav" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'flashseo' ); ?>">
				<?php echo flashseo_icon_svg( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>
</header>
