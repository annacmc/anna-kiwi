<?php
/**
 * Tests for inc/book-cta.php. Plain PHP, no WordPress needed:
 *
 *     php plugins/anna-kiwi-site/tests/book-cta-test.php
 *
 * WordPress functions are stubbed below. $anna_kiwi_test_state sets what they
 * return, so each check can describe the page being rendered.
 *
 * @package anna-kiwi-site
 */

define( 'ABSPATH', __DIR__ . '/' );

$anna_kiwi_test_filters = array();
$anna_kiwi_test_actions = array();
$anna_kiwi_test_state   = array();

/**
 * A single post in the main loop, with snippet 114566 switched off.
 */
function reset_state() {
	global $anna_kiwi_test_state;
	$anna_kiwi_test_state = array(
		'singular_post' => true,
		'in_the_loop'   => true,
		'main_query'    => true,
		'the_id'        => 42,
		'queried_id'    => 42,
		'post_name'     => 'bridging-vibe-coding-to-production-with-mcp',
		'doing'         => array(),
		'snippet'       => (object) array(
			'post_type'   => 'wpcode',
			'post_status' => 'draft',
		),
		'enqueued'      => array(),
	);
}
reset_state();

/**
 * Collect filters instead of hooking into WordPress.
 */
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	global $anna_kiwi_test_filters;
	$anna_kiwi_test_filters[ $hook ][ $priority ] = $callback;
	return true;
}

/**
 * Collect actions instead of hooking into WordPress.
 */
function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	global $anna_kiwi_test_actions;
	$anna_kiwi_test_actions[ $hook ][ $priority ] = $callback;
	return true;
}

/**
 * Run filters other than the plugin's own (for the override filter).
 */
function apply_filters( $hook, $value ) {
	global $anna_kiwi_test_state;
	if ( isset( $anna_kiwi_test_state['override'][ $hook ] ) ) {
		return $anna_kiwi_test_state['override'][ $hook ];
	}
	return $value;
}

function is_singular( $type = '' ) {
	global $anna_kiwi_test_state;
	return 'post' === $type && $anna_kiwi_test_state['singular_post'];
}

function in_the_loop() {
	global $anna_kiwi_test_state;
	return $anna_kiwi_test_state['in_the_loop'];
}

function is_main_query() {
	global $anna_kiwi_test_state;
	return $anna_kiwi_test_state['main_query'];
}

function get_the_ID() {
	global $anna_kiwi_test_state;
	return $anna_kiwi_test_state['the_id'];
}

function get_queried_object_id() {
	global $anna_kiwi_test_state;
	return $anna_kiwi_test_state['queried_id'];
}

function get_post_field( $field, $post = null ) {
	global $anna_kiwi_test_state;
	return 'post_name' === $field ? $anna_kiwi_test_state['post_name'] : '';
}

function doing_filter( $hook = null ) {
	global $anna_kiwi_test_state;
	return in_array( $hook, $anna_kiwi_test_state['doing'], true );
}

function get_post( $id ) {
	global $anna_kiwi_test_state;
	return 114566 === $id ? $anna_kiwi_test_state['snippet'] : null;
}

function __( $text, $domain = 'default' ) {
	return $text;
}

function esc_html__( $text, $domain = 'default' ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_attr__( $text, $domain = 'default' ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $text ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $url ) {
	return str_replace( '&', '&#038;', $url );
}

function wp_kses( $html, $allowed ) {
	return $html;
}

function plugins_url( $path, $file ) {
	return 'https://example.test/wp-content/plugins/anna-kiwi-site/' . $path;
}

function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false ) {
	global $anna_kiwi_test_state;
	$anna_kiwi_test_state['enqueued'][ $handle ] = $src;
}

require dirname( __DIR__ ) . '/inc/book-cta.php';

$failures = 0;

/**
 * Report one check.
 */
function check( $name, $ok ) {
	global $failures;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $name . "\n";
	if ( ! $ok ) {
		++$failures;
	}
}

/**
 * Run the plugin's the_content filters on some content.
 */
function run_content( $content ) {
	global $anna_kiwi_test_filters;
	$filters = isset( $anna_kiwi_test_filters['the_content'] ) ? $anna_kiwi_test_filters['the_content'] : array();
	ksort( $filters );
	foreach ( $filters as $callback ) {
		$content = $callback( $content );
	}
	return $content;
}

$post_html = '<p>Post body.</p>';

// WPCode is not loaded yet, so a published snippet post runs nowhere.
$anna_kiwi_test_state['snippet']->post_status = 'publish';
check( 'printed when WPCode itself is not loaded, even if the snippet post is published', $post_html !== run_content( $post_html ) );
reset_state();

// From here on WPCode is loaded (it defines wpcode()).
if ( ! function_exists( 'wpcode' ) ) {
	function wpcode() {
		return null;
	}
}

// A single post, snippet off: the CTA is printed after the content.
$out = run_content( $post_html );
check( 'the_content filter is registered', ! empty( $anna_kiwi_test_filters['the_content'] ) );
check( 'content is kept and comes first', 0 === strpos( $out, $post_html ) );
check( 'CTA is printed after the content', strlen( $out ) > strlen( $post_html ) );

$cta = substr( $out, strlen( $post_html ) );
check( 'CTA is an aside with the BEM block class', 1 === preg_match( '/^\s*<aside class="anna-kiwi-book-cta">/', $cta ) );
check( 'CTA does not use the snippet class (its script would skip, its CSS would apply)', false === strpos( $cta, 'wmcr-cta' ) );

// Same wording as the snippet, word for word.
$text = html_entity_decode( preg_replace( '/\s+/', ' ', trim( strip_tags( preg_replace( '#</?(p|a|div)\b#', ' $0', $cta ) ) ) ), ENT_QUOTES, 'UTF-8' );
check(
	'wording matches snippet 114566',
	'Hey, you! I wrote a book and I’m so excited about it It’s called What Machines Can’t Replace, out 13 August. Click below and I’ll send you the first chapter for free. Send me the free chapter →' === $text
);
check( 'eyebrow element', false !== strpos( $cta, '<p class="anna-kiwi-book-cta__eyebrow">Hey, you!</p>' ) );
check( 'headline element', false !== strpos( $cta, '<p class="anna-kiwi-book-cta__headline">I wrote a book and I’m so excited about it</p>' ) );
check( 'book title is in <em>', false !== strpos( $cta, '<em>What Machines Can’t Replace</em>' ) );

// Same link as the snippet, with the post slug as the campaign.
check(
	'button links to the free chapter with the post slug as utm_campaign',
	false !== strpos( $cta, '<a class="anna-kiwi-book-cta__button" href="https://whatmachinescantreplace.com/read?utm_source=blog&#038;utm_medium=post_cta&#038;utm_campaign=bridging-vibe-coding-to-production-with-mcp">' )
);

// Same cover image and alt text.
check(
	'cover image with the same source, size and alt text',
	false !== strpos( $cta, 'src="https://whatmachinescantreplace.com/covers/cover-option-9-3d.png"' )
	&& false !== strpos( $cta, 'width="160" height="240"' )
	&& false !== strpos( $cta, 'alt="What Machines Can’t Replace by Anna McPhee"' )
	&& false !== strpos( $cta, 'loading="lazy"' )
);

// A slug that needs encoding is encoded, as encodeURIComponent did.
$anna_kiwi_test_state['post_name'] = 'kia-ora-%e2%80%94-"quoted"';
$odd                               = run_content( '' );
check( 'slug is URL-encoded in the link', false !== strpos( $odd, 'utm_campaign=kia-ora-%25e2%2580%2594-%22quoted%22"' ) );
reset_state();

// Places the snippet never showed the CTA.
$anna_kiwi_test_state['singular_post'] = false;
check( 'not printed on pages, archives or other post types', $post_html === run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['in_the_loop'] = false;
check( 'not printed outside the loop', $post_html === run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['main_query'] = false;
check( 'not printed for a secondary query', $post_html === run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['the_id'] = 7;
check( 'not printed for another post rendered on the page (e.g. a query loop)', $post_html === run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['doing'] = array( 'get_the_excerpt' );
check( 'not printed into an excerpt', $post_html === run_content( $post_html ) );
reset_state();

// Double output guard.
$anna_kiwi_test_state['snippet']->post_status = 'publish';
check( 'not printed while snippet 114566 is active', $post_html === run_content( $post_html ) );
check( 'guard reports the snippet as active', true === anna_kiwi_site_book_cta_snippet_active() );

$anna_kiwi_test_state['snippet'] = null;
check( 'printed when snippet 114566 does not exist', $post_html !== run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['snippet']->post_status = 'trash';
check( 'printed when snippet 114566 is in the bin', $post_html !== run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['snippet']->post_status = 'publish';
$anna_kiwi_test_state['override']             = array( 'anna_kiwi_site_book_cta_enabled' => true );
check( 'filter anna_kiwi_site_book_cta_enabled can switch it on', $post_html !== run_content( $post_html ) );
reset_state();

$anna_kiwi_test_state['override'] = array( 'anna_kiwi_site_book_cta_enabled' => false );
check( 'filter anna_kiwi_site_book_cta_enabled can switch it off', $post_html === run_content( $post_html ) );
reset_state();

// Stylesheet: only where the CTA can print.
$enqueue = isset( $anna_kiwi_test_actions['wp_enqueue_scripts'] ) ? reset( $anna_kiwi_test_actions['wp_enqueue_scripts'] ) : null;
check( 'stylesheet hook is registered', is_callable( $enqueue ) );
if ( is_callable( $enqueue ) ) {
	$enqueue();
	check( 'stylesheet is enqueued on a single post', isset( $anna_kiwi_test_state['enqueued']['anna-kiwi-book-cta'] ) );
	reset_state();
	$anna_kiwi_test_state['snippet']->post_status = 'publish';
	$enqueue();
	check( 'stylesheet is not enqueued while the snippet is active', empty( $anna_kiwi_test_state['enqueued'] ) );
	reset_state();
	$anna_kiwi_test_state['singular_post'] = false;
	$enqueue();
	check( 'stylesheet is not enqueued on other pages', empty( $anna_kiwi_test_state['enqueued'] ) );
	reset_state();
}

// The stylesheet fixes #53 and follows the repo's CSS rules.
$css_file = dirname( __DIR__ ) . '/assets/book-cta.css';
$css      = is_readable( $css_file ) ? preg_replace( '#/\*.*?\*/#s', '', file_get_contents( $css_file ) ) : '';
check( 'stylesheet exists', '' !== $css );
check( 'no !important', false === strpos( $css, '!important' ) );
check( 'eyebrow no longer uses #E5B743', false === stripos( $css, '#E5B743' ) );
check( 'button has its own :focus-visible rule', false !== strpos( $css, '.anna-kiwi-book-cta__button:focus-visible' ) );

echo $failures ? "\n$failures failed\n" : "\nall passed\n";
exit( $failures ? 1 : 0 );
