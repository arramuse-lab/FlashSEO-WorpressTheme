<?php
/**
 * Theme footer template (100% wp-seo-* semantic classes).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flashseo_opts    = flashseo_get_options();
$flashseo_socials = array(
	'facebook'  => array(
		'label' => __( 'Facebook', 'flashseo' ),
		'url'   => $flashseo_opts['social_facebook'],
	),
	'instagram' => array(
		'label' => __( 'Instagram', 'flashseo' ),
		'url'   => $flashseo_opts['social_instagram'],
	),
	'x'         => array(
		'label' => __( 'X', 'flashseo' ),
		'url'   => $flashseo_opts['social_x'],
	),
	'linkedin'  => array(
		'label' => __( 'LinkedIn', 'flashseo' ),
		'url'   => $flashseo_opts['social_linkedin'],
	),
	'youtube'   => array(
		'label' => __( 'YouTube', 'flashseo' ),
		'url'   => $flashseo_opts['social_youtube'],
	),
);

$flashseo_footer_cats = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 6,
		'hide_empty' => true,
	)
);

$flashseo_footer_posts = get_posts(
	array(
		'numberposts'         => 3,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

$flashseo_footer_tags = get_tags(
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

			<?php if ( '' !== $flashseo_opts['footer_about'] ) : ?>
				<p class="wp-seo-footer-about"><?php echo esc_html( $flashseo_opts['footer_about'] ); ?></p>
			<?php endif; ?>

			<ul class="wp-seo-social-list" aria-label="<?php esc_attr_e( 'Footer Social Links', 'flashseo' ); ?>">
				<?php
				foreach ( $flashseo_socials as $network => $item ) :
					if ( '' === $item['url'] ) {
						continue;
					}
					?>
					<li>
						<a class="wp-seo-social-outline" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $item['label'] ); ?>">
							<?php echo flashseo_icon_svg( $network ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="wp-seo-footer-col">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Categories', 'flashseo' ); ?></h2>
			<?php if ( ! empty( $flashseo_footer_cats ) && ! is_wp_error( $flashseo_footer_cats ) ) : ?>
				<ul class="wp-seo-cat-list">
					<?php foreach ( $flashseo_footer_cats as $cat ) : ?>
						<li>
							<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
							<span class="wp-seo-cat-count" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: post count */ __( '%d posts', 'flashseo' ), $cat->count ) ); ?>">(<?php echo (int) $cat->count; ?>)</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="wp-seo-footer-col">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Recent Posts', 'flashseo' ); ?></h2>
			<?php if ( ! empty( $flashseo_footer_posts ) ) : ?>
				<ul class="wp-seo-mini-list">
					<?php foreach ( $flashseo_footer_posts as $recent_post ) : ?>
						<li class="wp-seo-mini-item">
							<?php if ( has_post_thumbnail( $recent_post->ID ) ) : ?>
								<a class="wp-seo-mini-thumb" href="<?php echo esc_url( get_permalink( $recent_post->ID ) ); ?>" tabindex="-1" aria-hidden="true">
									<?php
									echo get_the_post_thumbnail(
										$recent_post->ID,
										'flashseo-thumb',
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
								<h3 class="wp-seo-mini-title"><a href="<?php echo esc_url( get_permalink( $recent_post->ID ) ); ?>"><?php echo esc_html( get_the_title( $recent_post->ID ) ); ?></a></h3>
								<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $recent_post->ID ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $recent_post->ID ) ); ?></time>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="wp-seo-footer-col">
			<?php if ( ! empty( $flashseo_footer_tags ) && ! is_wp_error( $flashseo_footer_tags ) ) : ?>
				<h2 class="wp-seo-section-title"><?php esc_html_e( 'Popular Topics', 'flashseo' ); ?></h2>
				<div class="wp-seo-tag-cloud">
					<?php foreach ( $flashseo_footer_tags as $tag ) : ?>
						<a class="wp-seo-tag-pill" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php
				$flashseo_footer_pages = get_pages(
					array(
						'number'      => 6,
						'sort_column' => 'menu_order,post_title',
					)
				);
				?>
				<h2 class="wp-seo-section-title"><?php esc_html_e( 'Quick Links', 'flashseo' ); ?></h2>
				<ul class="wp-seo-cat-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'flashseo' ); ?></a></li>
					<?php foreach ( $flashseo_footer_pages as $footer_page ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $footer_page->ID ) ); ?>"><?php echo esc_html( $footer_page->post_title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<div class="wp-seo-footer-bottom">
		<div class="wp-seo-container wp-seo-footer-bar">
			<p>
				<?php
				if ( '' !== $flashseo_opts['footer_copyright'] ) {
					echo esc_html( $flashseo_opts['footer_copyright'] );
				} else {
					printf(
						/* translators: 1: Year, 2: Site Name. */
						esc_html__( '© %1$s %2$s. All rights reserved.', 'flashseo' ),
						esc_html( gmdate( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
				}
				?>
			</p>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="wp-seo-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'flashseo' ); ?>">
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
			<?php else : ?>
				<p>
					<?php
					printf(
						/* translators: %s: WordPress link. */
						esc_html__( 'Powered by %s', 'flashseo' ),
						'<a href="' . esc_url( __( 'https://wordpress.org', 'flashseo' ) ) . '" rel="nofollow">WordPress</a>'
					);
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
