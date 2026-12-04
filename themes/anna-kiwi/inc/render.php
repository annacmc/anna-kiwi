<?php
/**
 * Small changes to how core blocks render.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a parsed block uses a given block style.
 *
 * @param array  $block Parsed block.
 * @param string $style Style name, without the is-style- prefix.
 * @return bool
 */
function anna_kiwi_block_has_style( $block, $style ) {
	if ( empty( $block['attrs']['className'] ) ) {
		return false;
	}

	return in_array( 'is-style-' . $style, preg_split( '/\s+/', $block['attrs']['className'] ), true );
}

/**
 * Print the name in the header: the first word of the site title, with the vine.
 *
 * The site title itself stays whole, so document titles and structured data
 * keep the full name.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function anna_kiwi_render_site_title( $content, $block ) {
	if ( ! anna_kiwi_block_has_style( $block, 'name-large' ) && ! anna_kiwi_block_has_style( $block, 'name-small' ) ) {
		return $content;
	}

	$name  = get_bloginfo( 'name' );
	$words = preg_split( '/\s+/', trim( $name ) );
	$first = $words ? $words[0] : $name;

	$vine = '';
	$file = get_theme_file_path( 'assets/svg/vine.svg' );
	if ( is_readable( $file ) ) {
		$vine = '<span class="anna-kiwi-vine-anchor" aria-hidden="true">' . trim( (string) file_get_contents( $file ) ) . '</span>'; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}

	$escaped = esc_html( $name );
	$pos     = strrpos( $content, '>' . $escaped . '<' );
	if ( false === $pos ) {
		return $content;
	}

	return substr_replace( $content, '>' . $vine . esc_html( $first ) . '<', $pos, strlen( $escaped ) + 2 );
}
add_filter( 'render_block_core/site-title', 'anna_kiwi_render_site_title', 10, 2 );

/**
 * Show a year label only on the first post of each year in a query.
 *
 * @param string   $content  Rendered block.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string
 */
function anna_kiwi_render_year_label( $content, $block, $instance ) {
	static $last_year = array();

	if ( ! anna_kiwi_block_has_style( $block, 'year-label' ) ) {
		return $content;
	}

	$query_id = isset( $instance->context['queryId'] ) ? (string) $instance->context['queryId'] : 'main';
	$post_id  = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : get_the_ID();
	$year     = get_the_date( 'Y', $post_id );

	if ( isset( $last_year[ $query_id ] ) && $last_year[ $query_id ] === $year ) {
		return '';
	}

	$last_year[ $query_id ] = $year;
	return $content;
}
add_filter( 'render_block_core/post-date', 'anna_kiwi_render_year_label', 10, 3 );

/**
 * Leave out a parent category when the post also has one of its children.
 *
 * Every post sits in "Blog" and in one collection under it; lists show only
 * the collection.
 *
 * @param WP_Term[]|false|WP_Error $terms    Terms of the post.
 * @param int                      $post_id  Post ID.
 * @param string                   $taxonomy Taxonomy.
 * @return WP_Term[]|false|WP_Error
 */
function anna_kiwi_drop_parent_categories( $terms, $post_id, $taxonomy ) {
	if ( 'category' !== $taxonomy || ! is_array( $terms ) || count( $terms ) < 2 ) {
		return $terms;
	}

	$parents = wp_list_pluck( $terms, 'parent' );
	$kept    = array_filter(
		$terms,
		static function ( $term ) use ( $parents ) {
			return ! in_array( $term->term_id, $parents, true );
		}
	);

	return $kept ? array_values( $kept ) : $terms;
}

/**
 * Turn the parent-category filter on while a Post Terms block renders.
 *
 * @param string|null $pre_render Short-circuit value.
 * @param array       $block      Parsed block.
 * @return string|null
 */
function anna_kiwi_before_post_terms( $pre_render, $block ) {
	if ( 'core/post-terms' === $block['blockName'] ) {
		add_filter( 'get_the_terms', 'anna_kiwi_drop_parent_categories', 10, 3 );
	}

	return $pre_render;
}
add_filter( 'pre_render_block', 'anna_kiwi_before_post_terms', 10, 2 );

/**
 * Turn the parent-category filter off again.
 *
 * @param string $content Rendered block.
 * @return string
 */
function anna_kiwi_after_post_terms( $content ) {
	remove_filter( 'get_the_terms', 'anna_kiwi_drop_parent_categories', 10 );
	return $content;
}
add_filter( 'render_block_core/post-terms', 'anna_kiwi_after_post_terms' );

/**
 * Remember which Query Loops are the related-writing variation.
 *
 * @param string|null $pre_render Short-circuit value.
 * @param array       $block      Parsed block.
 * @return string|null
 */
function anna_kiwi_mark_related_query( $pre_render, $block ) {
	if ( 'core/query' === $block['blockName'] && isset( $block['attrs']['namespace'], $block['attrs']['queryId'] ) && 'anna-kiwi/related-writing' === $block['attrs']['namespace'] ) {
		$GLOBALS['anna_kiwi_related_queries'][] = (string) $block['attrs']['queryId'];
	}

	return $pre_render;
}
add_filter( 'pre_render_block', 'anna_kiwi_mark_related_query', 10, 2 );

/**
 * Related writing: posts that share a tag with this one, newest first,
 * leaving out this post and the previous and next posts.
 *
 * @param array    $query Query vars.
 * @param WP_Block $block Post Template block.
 * @return array
 */
function anna_kiwi_related_query_vars( $query, $block ) {
	$related = isset( $GLOBALS['anna_kiwi_related_queries'] ) ? $GLOBALS['anna_kiwi_related_queries'] : array();

	if ( ! isset( $block->context['queryId'] ) || ! in_array( (string) $block->context['queryId'], $related, true ) || ! is_singular( 'post' ) ) {
		return $query;
	}

	$post_id = get_queried_object_id();
	$exclude = array( $post_id );

	$previous = get_previous_post();
	$next     = get_next_post();
	if ( $previous ) {
		$exclude[] = $previous->ID;
	}
	if ( $next ) {
		$exclude[] = $next->ID;
	}

	$query['post__not_in']        = $exclude;
	$query['ignore_sticky_posts'] = true;

	$tags = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
	if ( $tags ) {
		$query['tag__in'] = $tags;
	} else {
		$query['category__in'] = wp_get_post_categories( $post_id );
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'anna_kiwi_related_query_vars', 10, 2 );

/**
 * Print nothing on the front end for a placeholder group.
 *
 * Placeholders mark where a custom block from the next build step goes. They
 * show in the editor with their name, and stay out of the page.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function anna_kiwi_render_placeholder( $content, $block ) {
	return anna_kiwi_block_has_style( $block, 'placeholder' ) ? '' : $content;
}
add_filter( 'render_block_core/group', 'anna_kiwi_render_placeholder', 10, 2 );
