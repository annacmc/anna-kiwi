<?php
/**
 * Tests for themes/anna-kiwi/inc/contents.php. Plain PHP, no WordPress needed:
 *
 *     php tests/theme/contents-test.php
 *
 * @package anna-kiwi
 */

define( 'ABSPATH', __DIR__ . '/' );

$anna_kiwi_test_words    = 2000;
$anna_kiwi_test_singular = true;
$anna_kiwi_test_enqueued = array();

// Stubs for the WordPress functions the file uses.
function add_filter() {}
function is_singular() {
	return $GLOBALS['anna_kiwi_test_singular'];
}
function in_the_loop() {
	return true;
}
function is_main_query() {
	return true;
}
function apply_filters( $hook, $value ) {
	return $value;
}
function get_the_ID() {
	return 1;
}
function get_post_field() {
	return '';
}
function anna_kiwi_word_count() {
	return $GLOBALS['anna_kiwi_test_words'];
}
function anna_kiwi_asset_version() {
	return '1';
}
function get_theme_file_uri( $file ) {
	return '/' . $file;
}
function wp_enqueue_style( $handle ) {
	$GLOBALS['anna_kiwi_test_enqueued'][] = $handle;
}
function wp_enqueue_script( $handle ) {
	$GLOBALS['anna_kiwi_test_enqueued'][] = $handle;
}
function wp_strip_all_tags( $text ) {
	return strip_tags( $text );
}
function sanitize_title( $text ) {
	return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $text ) ), '-' );
}
function __( $text ) {
	return $text;
}
function esc_attr__( $text ) {
	return $text;
}
function esc_html__( $text ) {
	return $text;
}
function _n( $single, $plural, $number ) {
	return 1 === $number ? $single : $plural;
}
function number_format_i18n( $number ) {
	return (string) $number;
}
// Like WordPress, these do not encode an entity twice.
function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8', false );
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8', false );
}

require dirname( __DIR__, 2 ) . '/themes/anna-kiwi/inc/contents.php';

$failures = 0;

/**
 * Record one check.
 */
function check( $name, $ok ) {
	global $failures;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $name . "\n";
	if ( ! $ok ) {
		++$failures;
	}
}

/**
 * Post content with the given h2 inner parts.
 */
function post( array $headings ) {
	$html = '<div class="entry-content wp-block-post-content"><p>Intro.</p>';
	foreach ( $headings as $h ) {
		$html .= '<h2' . $h . '</h2><p>Text.</p>';
	}
	return $html . '</div>';
}

/**
 * Reset the stubs' state.
 */
function reset_state( $words = 2000, $singular = true ) {
	$GLOBALS['anna_kiwi_test_words']    = $words;
	$GLOBALS['anna_kiwi_test_singular'] = $singular;
	$GLOBALS['anna_kiwi_test_enqueued'] = array();
}

$three = post( array( '>One', '>Two', '>Three' ) );

// Posts that do not qualify are left alone and load nothing.
reset_state( 2000, false );
check( 'not a single post: unchanged', anna_kiwi_contents( $three ) === $three );
reset_state( 1000 );
check( 'short post: unchanged', anna_kiwi_contents( $three ) === $three );
check( 'short post: no assets', array() === $anna_kiwi_test_enqueued );
reset_state();
$two = post( array( '>One', '>Two' ) );
check( 'two headings: unchanged', anna_kiwi_contents( $two ) === $two );
$empty = post( array( '>One', '>Two', '> ' ) );
check( 'empty heading does not count', anna_kiwi_contents( $empty ) === $empty );

// A long post with three headings gets the list first, ids and links.
reset_state();
$out = anna_kiwi_contents( $three );
check( 'list is first inside the wrapper', 0 === strpos( $out, '<div class="entry-content wp-block-post-content"><nav class="ak-contents"' ) );
check( 'ids are added', false !== strpos( $out, '<h2 id="one">One<a class="ak-contents-hash" href="#one"' ) );
check( 'list links each section', 3 === substr_count( $out, '<li><a href="#' ) );
check( 'count says three sections', false !== strpos( $out, '3 sections' ) );
check( 'assets load', array( 'anna-kiwi-contents', 'anna-kiwi-contents' ) === $anna_kiwi_test_enqueued );

// Ids are unique, and existing ids are kept.
reset_state();
$out = anna_kiwi_contents( post( array( '>Notes', '>Notes', ' class="x" id="mine">Three' ) ) );
check( 'duplicate titles get -2', false !== strpos( $out, 'id="notes"' ) && false !== strpos( $out, 'id="notes-2"' ) );
check( 'existing id kept', false !== strpos( $out, '<h2 class="x" id="mine">' ) && false !== strpos( $out, 'href="#mine"' ) );
check( 'data-id is not taken for an id', false !== strpos( anna_kiwi_contents( post( array( ' data-id="z">A', '>B', '>C' ) ) ), '<h2 data-id="z" id="a">' ) );

// A fixed id later in the post is not given to an earlier heading too.
reset_state();
$out = anna_kiwi_contents( post( array( '>Intro', '>Two', ' id="intro">Later' ) ) );
check( 'later fixed id does not clash', 1 === substr_count( $out, 'id="intro"' ) );

// Heading text is escaped in the list and the label.
reset_state();
$out = anna_kiwi_contents( post( array( '>Tom &amp; <em>Jerry</em>', '>"Quoted"', '>Three' ) ) );
check( 'markup stripped in list', false !== strpos( $out, '>Tom &amp; Jerry</a></li>' ) );
check( 'quotes escaped in label', false !== strpos( $out, 'aria-label="Link to this section: &quot;Quoted&quot;"' ) );

echo $failures ? "\n$failures failed\n" : "\nall passed\n";
exit( $failures ? 1 : 0 );
