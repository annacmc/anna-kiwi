<?php
/**
 * Block bindings for values that come from the site, not from the template.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the anna-kiwi/site-data binding source.
 */
function anna_kiwi_register_block_bindings() {
	register_block_bindings_source(
		'anna-kiwi/site-data',
		array(
			'label'              => __( 'Site data', 'anna-kiwi' ),
			'get_value_callback' => 'anna_kiwi_site_data_value',
		)
	);
}
add_action( 'init', 'anna_kiwi_register_block_bindings' );

/**
 * Return the value a block binding asks for.
 *
 * Keys:
 * - all-posts-label: "All 103 posts →", with the live count of published posts.
 * - posts-url: the posts page, or the home page when there is none.
 * - copyright: "© 2026 Anna McPhee", with the current year and the site title.
 * - post-count: "78 posts", the number of posts the main query found.
 * - result-count: "12 results", the same number, worded for search.
 *
 * @param array $source_args Arguments from the block's metadata.bindings entry.
 * @return string|null The value, or null for an unknown key.
 */
function anna_kiwi_site_data_value( array $source_args ) {
	$key = isset( $source_args['key'] ) ? $source_args['key'] : '';

	switch ( $key ) {
		case 'all-posts-label':
			$count = (int) wp_count_posts( 'post' )->publish;
			/* translators: %s: number of published posts. */
			return sprintf( _n( 'All %s post →', 'All %s posts →', $count, 'anna-kiwi' ), number_format_i18n( $count ) );

		case 'posts-url':
			$posts_page = (int) get_option( 'page_for_posts' );
			return $posts_page ? get_permalink( $posts_page ) : home_url( '/' );

		case 'copyright':
			/* translators: 1: current year, 2: site title. */
			return sprintf( __( '© %1$s %2$s', 'anna-kiwi' ), wp_date( 'Y' ), get_bloginfo( 'name' ) );

		case 'post-count':
			$found = (int) $GLOBALS['wp_query']->found_posts;
			/* translators: %s: number of posts found. */
			return sprintf( _n( '%s post', '%s posts', $found, 'anna-kiwi' ), number_format_i18n( $found ) );

		case 'result-count':
			$found = (int) $GLOBALS['wp_query']->found_posts;
			/* translators: %s: number of search results. */
			return sprintf( _n( '%s result', '%s results', $found, 'anna-kiwi' ), number_format_i18n( $found ) );
	}

	return null;
}
