<?php
/**
 * Single post template.
 *
 * @package FlashSEO
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="wp-seo-main" class="wp-seo-main" role="main" tabindex="-1">
	<div class="wp-seo-container wp-seo-layout">
		<div class="wp-seo-content">
			<?php
			while ( have_posts() ) :
				the_post();
				$flash_seo_categories = get_the_category();
				$flash_seo_tags       = get_the_tags();
				$flash_seo_author_id  = (int) get_the_author_meta( 'ID' );
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-seo-article wp-seo-glass-strong' ); ?>>
					<header class="wp-seo-article-header">
						<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

						<?php if ( ! empty( $flash_seo_categories ) && ! is_wp_error( $flash_seo_categories ) ) : ?>
							<div class="wp-seo-pills">
								<?php foreach ( $flash_seo_categories as $flash_seo_cat ) : ?>
									<a class="wp-seo-pill" href="<?php echo esc_url( get_category_link( $flash_seo_cat->term_id ) ); ?>">
										<?php echo esc_html( $flash_seo_cat->name ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<h1 class="wp-seo-article-title"><?php echo esc_html( flash_seo_get_post_title() ); ?></h1>

						<div class="wp-seo-meta wp-seo-article-meta">
							<div class="wp-seo-meta-group">
								<?php
								$flash_seo_author_name = $flash_seo_author_id > 0 ? get_the_author_meta( 'display_name', $flash_seo_author_id ) : '';
								if ( $flash_seo_author_id > 0 && '' !== $flash_seo_author_name ) :
									?>
									<a class="wp-seo-meta-author" href="<?php echo esc_url( get_author_posts_url( $flash_seo_author_id ) ); ?>">
										<?php
										echo get_avatar(
											$flash_seo_author_id,
											38,
											'',
											'',
											array(
												'class'      => 'wp-seo-meta-avatar',
												'extra_attr' => 'loading="lazy" decoding="async" aria-hidden="true"',
											)
										);
										?>
										<span class="wp-seo-author-stack">
											<strong><?php echo esc_html( $flash_seo_author_name ); ?></strong>
											<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
										</span>
									</a>
								<?php else : ?>
									<time class="wp-seo-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
								<?php endif; ?>
							</div>
							<div class="wp-seo-meta-group">
								<span class="wp-seo-read-time"><?php echo esc_html( flash_seo_reading_time() ); ?></span>
								<?php if ( comments_open() || get_comments_number() ) : ?>
									<a class="wp-seo-comments-link" href="#comments">
										<?php
										$flash_seo_count = (int) get_comments_number();
										echo esc_html(
											0 === $flash_seo_count
												? __( 'No comments', 'flash-seo' )
												: sprintf( /* translators: %d: comment count */ _n( '%d comment', '%d comments', $flash_seo_count, 'flash-seo' ), $flash_seo_count )
										);
										?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="wp-seo-featured-media">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'         => 'wp-seo-featured-img',
									'loading'       => 'eager',
									'decoding'      => 'sync',
									'fetchpriority' => 'high',
								)
							);
							?>
						</figure>
					<?php endif; ?>

					<div class="wp-seo-entry-content">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<nav class="wp-seo-page-links" aria-label="' . esc_attr__( 'Page navigation', 'flash-seo' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php if ( is_array( $flash_seo_tags ) && ! empty( $flash_seo_tags ) ) : ?>
						<footer class="wp-seo-article-tags">
							<span class="wp-seo-tags-label"><?php esc_html_e( 'Tags:', 'flash-seo' ); ?></span>
							<div class="wp-seo-pills">
								<?php foreach ( $flash_seo_tags as $flash_seo_tag ) : ?>
									<a class="wp-seo-tag-pill" href="<?php echo esc_url( get_tag_link( $flash_seo_tag->term_id ) ); ?>"><?php echo esc_html( $flash_seo_tag->name ); ?></a>
								<?php endforeach; ?>
							</div>
						</footer>
					<?php endif; ?>

					<?php
					the_post_navigation(
						array(
							'prev_text'          => '<span class="wp-seo-nav-label">' . esc_html__( 'Previous Article', 'flash-seo' ) . '</span><span class="wp-seo-nav-title">%title</span>',
							'next_text'          => '<span class="wp-seo-nav-label">' . esc_html__( 'Next Article', 'flash-seo' ) . '</span><span class="wp-seo-nav-title">%title</span>',
							'screen_reader_text' => __( 'Post navigation', 'flash-seo' ),
							'class'              => 'wp-seo-post-nav',
						)
					);
					?>
				</article>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
