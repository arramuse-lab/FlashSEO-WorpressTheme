<?php
/**
 * Custom block styles and block patterns for Flash SEO.
 *
 * Provides Liquid Glass editorial block styles and ready-to-use article
 * patterns inside the WordPress Block Editor while keeping theme templates
 * lightweight and 100% wp-seo-* semantic.
 *
 * @package FlashSEO
 * @since 1.0.2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers Flash SEO custom block styles.
 */
function flash_seo_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'flash-seo-liquid-glass',
			'label' => __( 'Liquid Glass Card', 'flash-seo' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'flash-seo-glass-quote',
			'label' => __( 'Liquid Glass Quote', 'flash-seo' ),
		)
	);
}
add_action( 'init', 'flash_seo_register_block_styles' );

/**
 * Registers Flash SEO block pattern category and editorial patterns.
 */
function flash_seo_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'flash-seo',
			array(
				'label' => __( 'Flash SEO', 'flash-seo' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$callout_content = sprintf(
		'<!-- wp:group {"className":"is-style-flash-seo-liquid-glass","layout":{"type":"constrained"}} -->' .
		'<div class="wp-block-group is-style-flash-seo-liquid-glass">' .
		'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">%1$s</h3><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>%2$s</p><!-- /wp:paragraph -->' .
		'<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">%3$s</a></div><!-- /wp:button --></div><!-- /wp:buttons -->' .
		'</div><!-- /wp:group -->',
		esc_html__( 'Highlight an Important Insight', 'flash-seo' ),
		esc_html__( 'Use this transparent Liquid Glass callout card to draw attention to editorial highlights, quick summaries, or reader actions without cluttering your layout.', 'flash-seo' ),
		esc_html__( 'Read the Guide', 'flash-seo' )
	);

	register_block_pattern(
		'flash-seo/liquid-glass-callout',
		array(
			'title'       => __( 'Liquid Glass Callout Card', 'flash-seo' ),
			'description' => __( 'A transparent Liquid Glass callout box with a heading, summary text, and action button.', 'flash-seo' ),
			'categories'  => array( 'flash-seo' ),
			'content'     => $callout_content,
		)
	);

	$takeaways_content = sprintf(
		'<!-- wp:group {"className":"is-style-flash-seo-liquid-glass","layout":{"type":"constrained"}} -->' .
		'<div class="wp-block-group is-style-flash-seo-liquid-glass">' .
		'<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">%1$s</h2><!-- /wp:heading -->' .
		'<!-- wp:list --><ul class="wp-block-list">' .
		'<!-- wp:list-item --><li>%2$s</li><!-- /wp:list-item -->' .
		'<!-- wp:list-item --><li>%3$s</li><!-- /wp:list-item -->' .
		'<!-- wp:list-item --><li>%4$s</li><!-- /wp:list-item -->' .
		'</ul><!-- /wp:list -->' .
		'</div><!-- /wp:group -->',
		esc_html__( 'Key Takeaways', 'flash-seo' ),
		esc_html__( 'Summarise the main answer clearly at the top of long-form articles.', 'flash-seo' ),
		esc_html__( 'Keep each point concise so readers and search engines can scan quickly.', 'flash-seo' ),
		esc_html__( 'Pair clean semantic headings with fast-loading local typography.', 'flash-seo' )
	);

	register_block_pattern(
		'flash-seo/editorial-takeaways',
		array(
			'title'       => __( 'Editorial Key Takeaways', 'flash-seo' ),
			'description' => __( 'A structured Liquid Glass summary card for key takeaways at the start of an article.', 'flash-seo' ),
			'categories'  => array( 'flash-seo' ),
			'content'     => $takeaways_content,
		)
	);
}
add_action( 'init', 'flash_seo_register_block_patterns' );
