<?php
/**
 * Sticky editorial sidebar template (supports Right, Left, or Hidden via Settings).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_opts = flash_seo_get_options();
if ( 'none' === $flash_seo_opts['sidebar_position'] ) {
	return;
}

$flash_seo_author_name = '' !== trim( (string) $flash_seo_opts['author_name'] )
	? $flash_seo_opts['author_name']
	: get_bloginfo( 'name' );

$flash_seo_avatar_url = '' !== $flash_seo_opts['author_avatar']
	? $flash_seo_opts['author_avatar']
	: get_theme_file_uri( 'assets/images/default-avatar.svg' );

$flash_seo_latest_posts = get_posts(
	array(
		'numberposts'         => 4,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

$flash_seo_sidebar_cats = get_categories(
	array(
		'orderby'    => 'name',
		'order'      => 'ASC',
		'number'     => 8,
		'hide_empty' => true,
	)
);
?>
<aside class="wp-seo-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'flash-seo' ); ?>">
	<?php if ( ! empty( $flash_seo_opts['show_author_card'] ) && ! is_single() ) : ?>
		<section class="wp-seo-widget wp-seo-glass wp-seo-author-card" aria-label="<?php esc_attr_e( 'About the Editor', 'flash-seo' ); ?>">
			<div class="wp-seo-author-row">
				<img
					class="wp-seo-author-avatar"
					src="<?php echo esc_url( $flash_seo_avatar_url ); ?>"
					alt="<?php echo esc_attr( $flash_seo_author_name ); ?>"
					width="68"
					height="68"
					loading="lazy"
					decoding="async"
				/>
				<div class="wp-seo-author-info">
					<h2 class="wp-seo-author-name"><?php echo esc_html( $flash_seo_author_name ); ?></h2>
					<?php if ( '' !== $flash_seo_opts['author_role'] ) : ?>
						<p class="wp-seo-author-role"><?php echo esc_html( $flash_seo_opts['author_role'] ); ?></p>
					<?php endif; ?>
					<?php flash_seo_render_social_menu( 'orb', '', __( 'Editor Social Links', 'flash-seo' ) ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flash_seo_latest_posts ) ) : ?>
		<section class="wp-seo-widget wp-seo-glass">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Latest Posts', 'flash-seo' ); ?></h2>
			<ul class="wp-seo-sidebar-posts">
				<?php foreach ( $flash_seo_latest_posts as $flash_seo_item_post ) : ?>
					<li class="wp-seo-sidebar-post">
						<div class="wp-seo-sidebar-post-body">
							<h3 class="wp-seo-sidebar-post-title">
								<a href="<?php echo esc_url( get_permalink( $flash_seo_item_post->ID ) ); ?>"><?php echo esc_html( flash_seo_get_post_title( $flash_seo_item_post->ID ) ); ?></a>
							</h3>
							<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $flash_seo_item_post->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $flash_seo_item_post->ID ) ); ?></time>
						</div>
						<?php if ( has_post_thumbnail( $flash_seo_item_post->ID ) ) : ?>
							<a class="wp-seo-sidebar-thumb" href="<?php echo esc_url( get_permalink( $flash_seo_item_post->ID ) ); ?>" tabindex="-1" aria-hidden="true">
								<?php
								echo get_the_post_thumbnail(
									$flash_seo_item_post->ID,
									'flash-seo-thumb',
									array(
										'loading'  => 'lazy',
										'decoding' => 'async',
										'width'    => 64,
										'height'   => 64,
										'alt'      => '',
									)
								);
								?>
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flash_seo_opts['show_newsletter'] ) ) : ?>
		<section id="newsletter" class="wp-seo-widget wp-seo-newsletter">
			<h2 class="wp-seo-newsletter-title"><?php echo esc_html( $flash_seo_opts['newsletter_title'] ); ?></h2>
			<?php if ( '' !== $flash_seo_opts['newsletter_desc'] ) : ?>
				<p class="wp-seo-newsletter-desc"><?php echo esc_html( $flash_seo_opts['newsletter_desc'] ); ?></p>
			<?php endif; ?>
			<a class="wp-seo-btn wp-seo-btn-crystal" href="<?php echo esc_url( $flash_seo_opts['newsletter_btn_url'] ); ?>">
				<?php echo esc_html( $flash_seo_opts['newsletter_btn_text'] ); ?>
			</a>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flash_seo_sidebar_cats ) && ! is_wp_error( $flash_seo_sidebar_cats ) ) : ?>
		<section class="wp-seo-widget wp-seo-glass">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Categories', 'flash-seo' ); ?></h2>
			<ul class="wp-seo-cat-list">
				<?php foreach ( $flash_seo_sidebar_cats as $flash_seo_cat ) : ?>
					<li>
						<a href="<?php echo esc_url( get_category_link( $flash_seo_cat->term_id ) ); ?>"><?php echo esc_html( $flash_seo_cat->name ); ?></a>
						<span class="wp-seo-cat-count" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: post count */ __( '%d posts', 'flash-seo' ), $flash_seo_cat->count ) ); ?>">(<?php echo (int) $flash_seo_cat->count; ?>)</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( has_nav_menu( 'social' ) ) : ?>
		<section class="wp-seo-widget wp-seo-glass">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Connect', 'flash-seo' ); ?></h2>
			<?php flash_seo_render_social_menu( 'pill', '', __( 'Social Links', 'flash-seo' ) ); ?>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flash_seo_opts['show_extra_widgets'] ) && is_active_sidebar( 'flash-seo-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'flash-seo-sidebar' ); ?>
	<?php endif; ?>
</aside>
