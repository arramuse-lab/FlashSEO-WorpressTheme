<?php
/**
 * Sticky editorial sidebar template (supports Right, Left, or Hidden via Settings).
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$flashseo_opts = flashseo_get_options();
if ( 'none' === $flashseo_opts['sidebar_position'] ) {
	return;
}

$flashseo_avatar_url = '' !== $flashseo_opts['author_avatar']
	? $flashseo_opts['author_avatar']
	: get_theme_file_uri( 'assets/images/editor-avatar.jpg' );

$flashseo_author_socials = array(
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
);

$flashseo_follow_socials = array_merge(
	$flashseo_author_socials,
	array(
		'youtube'   => array(
			'label' => __( 'YouTube', 'flashseo' ),
			'url'   => $flashseo_opts['social_youtube'],
		),
		'pinterest' => array(
			'label' => __( 'Pinterest', 'flashseo' ),
			'url'   => $flashseo_opts['social_pinterest'],
		),
	)
);

$flashseo_latest_posts = get_posts(
	array(
		'numberposts'         => 4,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

$flashseo_sidebar_cats = get_categories(
	array(
		'orderby'    => 'name',
		'order'      => 'ASC',
		'number'     => 8,
		'hide_empty' => true,
	)
);
?>
<aside class="wp-seo-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'flashseo' ); ?>">
	<?php if ( ! empty( $flashseo_opts['show_author_card'] ) && ! is_single() ) : ?>
		<section class="wp-seo-widget wp-seo-glass wp-seo-author-card" aria-label="<?php esc_attr_e( 'About the Editor', 'flashseo' ); ?>">
			<div class="wp-seo-author-row">
				<img
					class="wp-seo-author-avatar"
					src="<?php echo esc_url( $flashseo_avatar_url ); ?>"
					alt="<?php echo esc_attr( $flashseo_opts['author_name'] ); ?>"
					width="68"
					height="68"
					loading="lazy"
					decoding="async"
				/>
				<div class="wp-seo-author-info">
					<h2 class="wp-seo-author-name"><?php echo esc_html( $flashseo_opts['author_name'] ); ?></h2>
					<?php if ( '' !== $flashseo_opts['author_role'] ) : ?>
						<p class="wp-seo-author-role"><?php echo esc_html( $flashseo_opts['author_role'] ); ?></p>
					<?php endif; ?>
					<ul class="wp-seo-social-list" aria-label="<?php esc_attr_e( 'Author Social Links', 'flashseo' ); ?>">
						<?php
						foreach ( $flashseo_author_socials as $network => $item ) :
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
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flashseo_latest_posts ) ) : ?>
		<section class="wp-seo-widget wp-seo-glass">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Latest Posts', 'flashseo' ); ?></h2>
			<ul class="wp-seo-sidebar-posts">
				<?php foreach ( $flashseo_latest_posts as $item_post ) : ?>
					<li class="wp-seo-sidebar-post">
						<div class="wp-seo-sidebar-post-body">
							<h3 class="wp-seo-sidebar-post-title">
								<a href="<?php echo esc_url( get_permalink( $item_post->ID ) ); ?>"><?php echo esc_html( get_the_title( $item_post->ID ) ); ?></a>
							</h3>
							<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item_post->ID ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y', $item_post->ID ) ); ?></time>
						</div>
						<?php if ( has_post_thumbnail( $item_post->ID ) ) : ?>
							<a class="wp-seo-sidebar-thumb" href="<?php echo esc_url( get_permalink( $item_post->ID ) ); ?>" tabindex="-1" aria-hidden="true">
								<?php
								echo get_the_post_thumbnail(
									$item_post->ID,
									'flashseo-thumb',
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

	<?php if ( ! empty( $flashseo_opts['show_newsletter'] ) ) : ?>
		<section id="newsletter" class="wp-seo-widget wp-seo-newsletter">
			<h2 class="wp-seo-newsletter-title"><?php echo esc_html( $flashseo_opts['newsletter_title'] ); ?></h2>
			<?php if ( '' !== $flashseo_opts['newsletter_desc'] ) : ?>
				<p class="wp-seo-newsletter-desc"><?php echo esc_html( $flashseo_opts['newsletter_desc'] ); ?></p>
			<?php endif; ?>
			<a class="wp-seo-btn wp-seo-btn-crystal" href="<?php echo esc_url( $flashseo_opts['newsletter_btn_url'] ); ?>">
				<?php echo esc_html( $flashseo_opts['newsletter_btn_text'] ); ?>
			</a>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $flashseo_sidebar_cats ) && ! is_wp_error( $flashseo_sidebar_cats ) ) : ?>
		<section class="wp-seo-widget wp-seo-glass">
			<h2 class="wp-seo-section-title"><?php esc_html_e( 'Categories', 'flashseo' ); ?></h2>
			<ul class="wp-seo-cat-list">
				<?php foreach ( $flashseo_sidebar_cats as $cat ) : ?>
					<li>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
						<span class="wp-seo-cat-count" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: post count */ __( '%d posts', 'flashseo' ), $cat->count ) ); ?>">(<?php echo (int) $cat->count; ?>)</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="wp-seo-widget wp-seo-glass">
		<h2 class="wp-seo-section-title"><?php esc_html_e( 'Follow Us', 'flashseo' ); ?></h2>
		<ul class="wp-seo-follow-grid">
			<?php
			foreach ( $flashseo_follow_socials as $network => $item ) :
				if ( '' === $item['url'] ) {
					continue;
				}
				?>
				<li>
					<a class="wp-seo-follow-pill wp-seo-social-<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo flashseo_icon_svg( $network ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php if ( ! empty( $flashseo_opts['show_extra_widgets'] ) && is_active_sidebar( 'flashseo-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'flashseo-sidebar' ); ?>
	<?php endif; ?>
</aside>
