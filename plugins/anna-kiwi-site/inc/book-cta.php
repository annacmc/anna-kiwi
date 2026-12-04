<?php
/**
 * The book call to action at the end of every post.
 *
 * Replaces WPCode snippet 114566 ("Add CTA for book on every post"). The
 * snippet added this with JavaScript, at the end of .entry-content on single
 * posts. This prints the same words, link and image from PHP, with its own
 * stylesheet, and fixes the eyebrow contrast and the button's focus ring
 * (issue #53).
 *
 * While the snippet is active this prints nothing, so a post never shows two.
 * Switch the snippet off and this takes over on the next page load.
 *
 * @package anna-kiwi-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The WPCode snippet this replaces.
 */
const ANNA_KIWI_SITE_BOOK_CTA_SNIPPET_ID = 114566;

/**
 * Is WPCode still printing the call to action?
 *
 * WPCode runs a snippet when the plugin is loaded and the snippet's post is
 * published; switching a snippet off sets it to draft.
 *
 * @return bool
 */
function anna_kiwi_site_book_cta_snippet_active() {
	if ( ! function_exists( 'wpcode' ) ) {
		return false;
	}
	$snippet = get_post( ANNA_KIWI_SITE_BOOK_CTA_SNIPPET_ID );
	return $snippet && 'wpcode' === $snippet->post_type && 'publish' === $snippet->post_status;
}

/**
 * Should the plugin print the call to action?
 *
 * @return bool
 */
function anna_kiwi_site_book_cta_enabled() {
	/**
	 * Filters whether the site plugin prints the book call to action.
	 *
	 * @param bool $enabled True when WPCode snippet 114566 is not active.
	 */
	return (bool) apply_filters( 'anna_kiwi_site_book_cta_enabled', ! anna_kiwi_site_book_cta_snippet_active() );
}

/**
 * The free chapter link, with the post's slug as the campaign.
 *
 * @param string $slug Post slug.
 * @return string
 */
function anna_kiwi_site_book_cta_url( $slug ) {
	return 'https://whatmachinescantreplace.com/read?utm_source=blog&utm_medium=post_cta&utm_campaign=' . rawurlencode( $slug );
}

/**
 * The call to action's markup.
 *
 * @param string $slug Post slug.
 * @return string
 */
function anna_kiwi_site_book_cta_markup( $slug ) {
	$sub = wp_kses(
		__( 'It’s called <em>What Machines Can’t Replace</em>, out 13 August. Click below and I’ll send you the first chapter for free.', 'anna-kiwi-site' ),
		array( 'em' => array() )
	);

	return '<aside class="anna-kiwi-book-cta">'
		. '<div class="anna-kiwi-book-cta__cover">'
		. '<img class="anna-kiwi-book-cta__image" src="' . esc_url( 'https://whatmachinescantreplace.com/covers/cover-option-9-3d.png' ) . '" width="160" height="240" alt="' . esc_attr__( 'What Machines Can’t Replace by Anna McPhee', 'anna-kiwi-site' ) . '" loading="lazy" />'
		. '</div>'
		. '<div class="anna-kiwi-book-cta__body">'
		. '<p class="anna-kiwi-book-cta__eyebrow">' . esc_html__( 'Hey, you!', 'anna-kiwi-site' ) . '</p>'
		. '<p class="anna-kiwi-book-cta__headline">' . esc_html__( 'I wrote a book and I’m so excited about it', 'anna-kiwi-site' ) . '</p>'
		. '<p class="anna-kiwi-book-cta__text">' . $sub . '</p>'
		. '<a class="anna-kiwi-book-cta__button" href="' . esc_url( anna_kiwi_site_book_cta_url( $slug ) ) . '">' . esc_html__( 'Send me the free chapter →', 'anna-kiwi-site' ) . '</a>'
		. '</div>'
		. '</aside>';
}

/**
 * Is this the main post of a single post page?
 *
 * The snippet only ran on body.single-post and only filled the first
 * .entry-content, so other posts on the page (query loops) and excerpts
 * never got it.
 *
 * @return bool
 */
function anna_kiwi_site_book_cta_is_main_post() {
	return is_singular( 'post' )
		&& in_the_loop()
		&& is_main_query()
		&& get_the_ID() === get_queried_object_id()
		&& ! doing_filter( 'get_the_excerpt' );
}

/**
 * Add the call to action after the post content.
 *
 * Runs late, so it comes after anything else added to the content, as the
 * snippet's script did.
 *
 * @param string $content Post content.
 * @return string
 */
function anna_kiwi_site_book_cta_the_content( $content ) {
	if ( ! anna_kiwi_site_book_cta_is_main_post() || ! anna_kiwi_site_book_cta_enabled() ) {
		return $content;
	}
	return $content . anna_kiwi_site_book_cta_markup( (string) get_post_field( 'post_name', get_the_ID() ) );
}
add_filter( 'the_content', 'anna_kiwi_site_book_cta_the_content', 100 );

/**
 * Load the stylesheet on single posts while the plugin prints the CTA.
 */
function anna_kiwi_site_book_cta_enqueue() {
	if ( ! is_singular( 'post' ) || ! anna_kiwi_site_book_cta_enabled() ) {
		return;
	}
	$file = dirname( __DIR__ ) . '/assets/book-cta.css';
	wp_enqueue_style(
		'anna-kiwi-book-cta',
		plugins_url( 'assets/book-cta.css', dirname( __DIR__ ) . '/anna-kiwi-site.php' ),
		array(),
		file_exists( $file ) ? (string) filemtime( $file ) : null
	);
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_site_book_cta_enqueue' );
