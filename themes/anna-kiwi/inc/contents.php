<?php
/**
 * On this page: a contents list and reading progress for long posts.
 *
 * Adds an id and a copyable link to each second-level heading, then puts a
 * contents list at the top of the post content. Only posts with at least
 * three such headings and at least five minutes of reading get one. The CSS
 * and JS load only when the list is printed. contents.js places the list in
 * whichever margin is free (see the comment at the top of contents.css).
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the contents list to the main post's content block.
 *
 * @param string $block_content Rendered post content block.
 * @return string Content, with heading ids and the list when the post qualifies.
 */
function anna_kiwi_contents( $block_content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $block_content;
	}

	$min_headings = (int) apply_filters( 'anna_kiwi_contents_min_headings', 3 );
	$min_words    = (int) apply_filters( 'anna_kiwi_contents_min_words', 5 * 230 );
	if ( anna_kiwi_word_count( (string) get_post_field( 'post_content', get_the_ID() ) ) < $min_words ) {
		return $block_content;
	}

	if ( preg_match_all( '#<h2\b[^>]*>.*?</h2>#is', $block_content, $found ) < $min_headings ) {
		return $block_content;
	}

	// Ids already in the content are taken, wherever they are, so a generated id never repeats one.
	$used = array();
	if ( preg_match_all( '#\sid=(["\'])(.*?)\1#i', $block_content, $ids ) ) {
		$used = array_fill_keys( $ids[2], true );
	}

	$items  = array();
	$linked = preg_replace_callback(
		'#<h2\b([^>]*)>(.*?)</h2>#is',
		function ( $m ) use ( &$items, &$used ) {
			$text = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $text ) {
				return $m[0];
			}
			$attrs = $m[1];
			if ( preg_match( '#\sid=(["\'])(.*?)\1#i', $attrs, $id_match ) ) {
				$id = $id_match[2];
			} else {
				$base = sanitize_title( $text );
				$base = '' !== $base ? $base : 'section';
				$id   = $base;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$items[]     = array( $id, $text );
			$link        = sprintf(
				'<a class="ak-contents-hash" href="#%1$s" aria-label="%2$s">#</a>',
				esc_attr( $id ),
				/* translators: %s: section heading. */
				esc_attr( sprintf( __( 'Link to this section: %s', 'anna-kiwi' ), $text ) )
			);
			return '<h2' . $attrs . '>' . $m[2] . $link . '</h2>';
		},
		$block_content
	);

	// Empty headings are skipped, so check again; below the minimum the content stays as it was.
	if ( count( $items ) < $min_headings ) {
		return $block_content;
	}
	$block_content = $linked;

	$list = '';
	foreach ( $items as $item ) {
		$list .= sprintf( '<li><a href="#%1$s">%2$s</a></li>', esc_attr( $item[0] ), esc_html( $item[1] ) );
	}
	$nav = sprintf(
		'<nav class="ak-contents" aria-label="%1$s"><details class="ak-contents-fold"><summary><span>%2$s <span class="ak-contents-count">&middot; %3$s</span></span><svg class="ak-contents-chev" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></summary><div class="ak-contents-body"><div class="ak-contents-rail" aria-hidden="true"><span class="ak-contents-fill"></span></div><ol>%4$s</ol></div></details></nav>',
		esc_attr__( 'On this page', 'anna-kiwi' ),
		esc_html__( 'Contents', 'anna-kiwi' ),
		/* translators: %s: number of sections. */
		esc_html( sprintf( _n( '%s section', '%s sections', count( $items ), 'anna-kiwi' ), number_format_i18n( count( $items ) ) ) ),
		$list
	);

	// Put the list first inside the content wrapper, so it sits under the post header.
	$block_content = preg_replace( '#^(\s*<[^>]+>)#', '$1' . $nav, $block_content, 1 );

	wp_enqueue_style( 'anna-kiwi-contents', get_theme_file_uri( 'assets/css/contents.css' ), array(), anna_kiwi_asset_version( 'assets/css/contents.css' ) );
	wp_enqueue_script(
		'anna-kiwi-contents',
		get_theme_file_uri( 'assets/js/contents.js' ),
		array(),
		anna_kiwi_asset_version( 'assets/js/contents.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	return $block_content;
}
add_filter( 'render_block_core/post-content', 'anna_kiwi_contents' );
