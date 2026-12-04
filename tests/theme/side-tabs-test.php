<?php
/**
 * Tests for themes/anna-kiwi/inc/side-tabs.php (with inc/menus.php). Plain PHP, no WordPress needed:
 *
 *     php tests/theme/side-tabs-test.php
 *
 * @package anna-kiwi
 */

define( 'ABSPATH', __DIR__ . '/' );

// Stubs for the WordPress functions the file uses.
function add_action() {}
function register_nav_menus() {}
function __( $text ) {
	return $text;
}
function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES );
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES );
}
function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES );
}
function anna_kiwi_icon_svg() {
	return '<svg></svg>';
}
function get_post_meta() {
	return '';
}
function get_nav_menu_locations() {
	return array( 'side-tabs' => 7 );
}
function wp_get_nav_menu_object() {
	return (object) array(
		'term_id' => 7,
		'name'    => 'Things',
	);
}
function wp_get_nav_menu_items() {
	global $anna_kiwi_test_items;
	return $anna_kiwi_test_items;
}

/**
 * A menu item as wp_get_nav_menu_items() returns it.
 */
function item( $id, $title, $url, $parent = 0 ) {
	return (object) array(
		'ID'               => $id,
		'title'            => $title,
		'url'              => $url,
		'target'           => '',
		'menu_item_parent' => $parent,
	);
}

require dirname( __DIR__, 2 ) . '/themes/anna-kiwi/inc/menus.php';
require dirname( __DIR__, 2 ) . '/themes/anna-kiwi/inc/side-tabs.php';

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

// A mix of built and unbuilt items.
$anna_kiwi_test_items = array(
	item( 1, 'Book', 'https://whatmachinescantreplace.com/' ),
	item( 2, 'Geocities Mode', '#' ),
	item( 3, 'Voice notes', '' ),
	item( 4, 'The garden', ' # ' ),
	item( 5, 'Places', 'https://blog.anna.kiwi/places/' ),
	item( 6, 'On this page', '#comments' ),
	item( 7, 'Child', 'https://blog.anna.kiwi/child/', 5 ),
);

$titles = array_column( anna_kiwi_side_tab_items()['items'], 'title' );
check( 'keeps items with a real URL, in order', array( 'Book', 'Places', 'On this page' ) === $titles );
check( 'drops items whose URL is # or empty', ! array_intersect( array( 'Geocities Mode', 'Voice notes', 'The garden' ), $titles ) );

$links = anna_kiwi_side_tab_links( 'anna-kiwi-tab' );
check( 'prints no link to #', false === strpos( $links, 'href="#"' ) && false === strpos( $links, 'href=""' ) );
check( 'prints one link per kept item', 3 === substr_count( $links, '<a ' ) );

// Every item unbuilt: no items, so callers print no nav.
$anna_kiwi_test_items = array( item( 2, 'Geocities Mode', '#' ), item( 3, 'Voice notes', '' ) );
check( 'no items when every item is unbuilt', array() === anna_kiwi_side_tab_items()['items'] );
check( 'no links when every item is unbuilt', '' === anna_kiwi_side_tab_links( 'anna-kiwi-tab' ) );

echo $failures ? "\n$failures failed\n" : "\nAll passed\n";
exit( $failures ? 1 : 0 );
