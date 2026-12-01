<?php
/**
 * Theme footer template (100% wp-seo-* semantic classes).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flash_seo_opts        = flash_seo_get_options();
$flash_seo_footer_about = '' !== trim( (string) $flash_seo_opts['footer_about'] )
	? $flash_seo_opts['footer_about']
	: get_bloginfo( 'description' );

$flash_seo_footer_cats = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 6,
		'hide_empty' => true,
	)
);

$flash_seo_footer_posts = get_posts(
	array(
		'numberposts'         => 3,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

$flash_seo_footer_tags = get_tags(
	array(
		'orderby' => 'count',
		'order'   => 'DESC',
		'number'  => 12,
	)
);
?>
<footer class="wp-seo-footer" role="contentinfo">
	<div class="wp-seo-container wp-seo-footer-grid">
		<div class="wp-seo-footer-col wp-seo-footer-brand">
			<div class="wp-seo-brand">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				}
				?>
				<p class="wp-seo-site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
			</div>

			<?php if ( '' !== $flash_seo_footer_about ) : ?>
				<p class="wp-seo-footer-about"><?php echo esc_html( $flash_seo_footer_about ); ?></p>
			<?php endif; ?>

			<?php flash_seo_render_social_menu( 'outline', '', __( 'Footer Social Links', 'flash-seo' ) ); ?>
		</div>

		<div class="wp-seo-footer-col">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Categories', 'flash-seo' ); ?></h2>
			<?php if ( ! empty( $flash_seo_footer_cats ) && ! is_wp_error( $flash_seo_footer_cats ) ) : ?>
				<ul class="wp-seo-cat-list">
					<?php foreach ( $flash_seo_footer_cats as $flash_seo_cat ) : ?>
						<li>
							<a href="<?php echo esc_url( get_category_link( $flash_seo_cat->term_id ) ); ?>"><?php echo esc_html( $flash_seo_cat->name ); ?></a>
							<span class="wp-seo-cat-count" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: post count */ __( '%d posts', 'flash-seo' ), $flash_seo_cat->count ) ); ?>">(<?php echo (int) $flash_seo_cat->count; ?>)</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="wp-seo-footer-col">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Recent Posts', 'flash-seo' ); ?></h2>
			<?php if ( ! empty( $flash_seo_footer_posts ) ) : ?>
				<ul class="wp-seo-mini-list">
					<?php foreach ( $flash_seo_footer_posts as $flash_seo_recent_post ) : ?>
						<li class="wp-seo-mini-item">
							<?php if ( has_post_thumbnail( $flash_seo_recent_post->ID ) ) : ?>
								<a class="wp-seo-mini-thumb" href="<?php echo esc_url( get_permalink( $flash_seo_recent_post->ID ) ); ?>" tabindex="-1" aria-hidden="true">
									<?php
									echo get_the_post_thumbnail(
										$flash_seo_recent_post->ID,
										'flash-seo-thumb',
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
											'width'    => 56,
											'height'   => 56,
											'alt'      => '',
										)
									);
									?>
								</a>
							<?php endif; ?>
							<div class="wp-seo-mini-body">
								<h3 class="wp-seo-mini-title"><a href="<?php echo esc_url( get_permalink( $flash_seo_recent_post->ID ) ); ?>"><?php echo esc_html( flash_seo_get_post_title( $flash_seo_recent_post->ID ) ); ?></a></h3>
								<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $flash_seo_recent_post->ID ) ); ?>"><?php echo esc_html( get_the_date( '', $flash_seo_recent_post->ID ) ); ?></time>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="wp-seo-footer-col">
			<?php if ( ! empty( $flash_seo_footer_tags ) && ! is_wp_error( $flash_seo_footer_tags ) ) : ?>
				<h2 class="wp-seo-section-title"><?php esc_html_e( 'Popular Topics', 'flash-seo' ); ?></h2>
				<div class="wp-seo-tag-cloud">
					<?php foreach ( $flash_seo_footer_tags as $flash_seo_tag ) : ?>
						<a class="wp-seo-tag-pill" href="<?php echo esc_url( get_tag_link( $flash_seo_tag->term_id ) ); ?>"><?php echo esc_html( $flash_seo_tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php
				$flash_seo_footer_pages = get_pages(
					array(
						'number'      => 6,
						'sort_column' => 'menu_order,post_title',
					)
				);
				?>
				<h2 class="wp-seo-section-title"><?php esc_html_e( 'Quick Links', 'flash-seo' ); ?></h2>
				<ul class="wp-seo-cat-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'flash-seo' ); ?></a></li>
					<?php foreach ( $flash_seo_footer_pages as $flash_seo_footer_page ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $flash_seo_footer_page->ID ) ); ?>"><?php echo esc_html( flash_seo_get_post_title( $flash_seo_footer_page->ID ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<div class="wp-seo-footer-bottom">
		<div class="wp-seo-container wp-seo-footer-bar">
			<p>
				<?php
				if ( '' !== $flash_seo_opts['footer_copyright'] ) {
					echo esc_html( $flash_seo_opts['footer_copyright'] );
				} else {
					printf(
						/* translators: 1: Year, 2: Site Name. */
						esc_html__( '© %1$s %2$s. All rights reserved.', 'flash-seo' ),
						esc_html( gmdate( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
				}
				?>
			</p>
			<div class="wp-seo-footer-meta">
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<nav class="wp-seo-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'flash-seo' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'wp-seo-footer-links',
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
				<p class="wp-seo-footer-credit">
					<?php
					printf(
						/* translators: %s: Theme author link. */
						esc_html__( 'Developed by %s', 'flash-seo' ),
						'<a href="' . esc_url( 'https://github.com/arramuse-lab' ) . '" target="_blank" rel="noopener noreferrer">Komara</a>'
					);
					?>
				</p>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
