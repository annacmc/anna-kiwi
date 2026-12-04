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
			'uses_context'       => array( 'postId' ),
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
 * - reading-time: "9 min read // 2,043 words", for the current post.
 *
 * @param array         $source_args    Arguments from the block's metadata.bindings entry.
 * @param WP_Block|null $block_instance Block that asks, for its postId context.
 * @return string|null The value, or null for an unknown key.
 */
function anna_kiwi_site_data_value( array $source_args, $block_instance = null ) {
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

		case 'reading-time':
			$post_id = isset( $block_instance->context['postId'] ) ? (int) $block_instance->context['postId'] : get_the_ID();
			$words   = anna_kiwi_word_count( (string) get_post_field( 'post_content', $post_id ) );
			$minutes = max( 1, (int) round( $words / 230 ) );
			/* translators: 1: reading time in minutes, 2: number of words. */
			return sprintf( __( '%1$s min read // %2$s words', 'anna-kiwi' ), number_format_i18n( $minutes ), number_format_i18n( $words ) );
	}

	return null;
}

/**
 * Count the words a reader sees in post content.
 *
 * Block comments, tags and shortcodes are removed. A word is any
 * run of letters or numbers, so macrons, apostrophes and hyphens count
 * right (Māori, don't, well-known, 2,043).
 *
 * @param string $content Raw post content.
 * @return int Number of words.
 */
function anna_kiwi_word_count( $content ) {
	$text = wp_strip_all_tags( strip_shortcodes( $content ) );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );

	return (int) preg_match_all( "/[\\p{L}\\p{N}]+(?:(?:['’\\-]|(?<=\\p{N})[.,](?=\\p{N}))[\\p{L}\\p{N}]+)*/u", $text );
}
