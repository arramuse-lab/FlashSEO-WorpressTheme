<?php
/**
 * Theme header template (100% wp-seo-* semantic classes).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_opts        = flash_seo_get_options();
$flash_seo_is_home     = is_front_page() && is_home() && ! is_paged();
$flash_seo_svg_allowed = flash_seo_allowed_svg_tags();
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

<a class="wp-seo-skip-link" href="#wp-seo-main"><?php esc_html_e( 'Skip to content', 'flash-seo' ); ?></a>

<header class="wp-seo-header" role="banner">
	<div class="wp-seo-container wp-seo-header-bar">
		<div class="wp-seo-brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			if ( $flash_seo_is_home ) :
				?>
				<h1 class="wp-seo-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="wp-seo-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>
		</div>

		<nav class="wp-seo-nav" id="wp-seo-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'flash-seo' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wp-seo-nav-list',
					'depth'          => 3,
					'fallback_cb'    => 'flash_seo_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="wp-seo-header-actions">
			<?php flash_seo_render_social_menu( 'orb', 'wp-seo-header-social', __( 'Social Profiles', 'flash-seo' ) ); ?>

			<?php if ( ! empty( $flash_seo_opts['show_header_search'] ) ) : ?>
				<div class="wp-seo-header-search">
					<button type="button" class="wp-seo-icon-btn" id="wp-seo-search-toggle" aria-expanded="false" aria-controls="wp-seo-search-popover" aria-label="<?php esc_attr_e( 'Toggle search form', 'flash-seo' ); ?>">
						<?php echo wp_kses( flash_seo_icon_svg( 'search' ), $flash_seo_svg_allowed ); ?>
					</button>
					<div class="wp-seo-search-popover wp-seo-glass" id="wp-seo-search-popover" hidden>
						<?php get_search_form(); ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $flash_seo_opts['show_header_cta'] ) && '' !== $flash_seo_opts['header_cta_text'] ) : ?>
				<a class="wp-seo-btn wp-seo-header-cta" href="<?php echo esc_url( $flash_seo_opts['header_cta_url'] ); ?>">
					<?php echo esc_html( $flash_seo_opts['header_cta_text'] ); ?>
				</a>
			<?php endif; ?>

			<button type="button" class="wp-seo-icon-btn wp-seo-menu-toggle" id="wp-seo-menu-toggle" aria-expanded="false" aria-controls="wp-seo-primary-nav" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'flash-seo' ); ?>">
				<?php echo wp_kses( flash_seo_icon_svg( 'menu' ), $flash_seo_svg_allowed ); ?>
			</button>
		</div>
	</div>
</header>
<?php if ( has_header_image() ) : ?>
	<div class="wp-seo-container wp-seo-header-banner">
		<?php
		the_header_image_tag(
			array(
				'class' => 'wp-seo-header-banner-img',
			)
		);
		?>
	</div>
<?php endif; ?>
