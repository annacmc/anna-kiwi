<?php
/**
 * Tests for themes/anna-kiwi/inc/menus.php. Plain PHP, no WordPress needed:
 *
 *     php tests/theme/menus-test.php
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
function get_nav_menu_locations() {
	global $anna_kiwi_test_locations;
	return $anna_kiwi_test_locations;
}
function wp_get_nav_menu_object( $id ) {
	return 9 === $id ? (object) array(
		'term_id' => 9,
		'name'    => 'Elsewhere',
	) : false;
}
function wp_get_nav_menu_items() {
	global $anna_kiwi_test_items;
	return $anna_kiwi_test_items;
}

/**
 * A menu item as wp_get_nav_menu_items() returns it.
 */
function item( $id, $title, $url, $xfn = '', $target = '', $parent = 0 ) {
	return (object) array(
		'ID'               => $id,
		'title'            => $title,
		'url'              => $url,
		'xfn'              => $xfn,
		'target'           => $target,
		'menu_item_parent' => $parent,
	);
}

require dirname( __DIR__, 2 ) . '/themes/anna-kiwi/inc/menus.php';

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

// No menu assigned to the location.
$anna_kiwi_test_locations = array();
$menu                     = anna_kiwi_menu( 'footer-elsewhere' );
check( 'no menu: empty label', '' === $menu['label'] );
check( 'no menu: no items', array() === $menu['items'] );

// A location pointing at a menu that no longer exists.
$anna_kiwi_test_locations = array( 'footer-elsewhere' => 404 );
check( 'deleted menu: no items', array() === anna_kiwi_menu( 'footer-elsewhere' )['items'] );

// A real menu.
$anna_kiwi_test_locations = array( 'footer-elsewhere' => 9 );
$anna_kiwi_test_items     = array(
	item( 1, 'RSS', '/feed/' ),
	item( 2, 'Mastodon', 'https://mastodon.art/@annakiwi', 'me' ),
	item( 3, 'Colophon', '#' ),
	item( 4, 'Empty', '' ),
	item( 5, 'Child', 'https://example.com/', '', '', 1 ),
	item( 6, 'Bluesky', 'https://bsky.app/profile/anna.kiwi', 'me', '_blank' ),
	item( 7, 'Odd rel', 'https://example.org/', 'me <script> nofollow' ),
);
$menu = anna_kiwi_menu( 'footer-elsewhere' );
check( 'label is the menu name', 'Elsewhere' === $menu['label'] );
check( 'keeps top-level items with a real URL, in order', array( 'RSS', 'Mastodon', 'Bluesky', 'Odd rel' ) === array_column( $menu['items'], 'title' ) );
check( 'keeps the link relationship', 'me' === $menu['items'][1]['rel'] );
check( 'adds noopener when the link opens a new tab', 'me noopener' === $menu['items'][2]['rel'] );
check( 'no rel when the item has none', '' === $menu['items'][0]['rel'] );
check( 'drops rel tokens that are not plain words', 'me nofollow' === $menu['items'][3]['rel'] );
check( 'keeps the target', '_blank' === $menu['items'][2]['target'] );

// Every item unbuilt.
$anna_kiwi_test_items = array( item( 3, 'Colophon', '#' ) );
check( 'no items when every item is unbuilt', array() === anna_kiwi_menu( 'footer-elsewhere' )['items'] );

echo $failures ? "\n$failures failed\n" : "\nAll passed\n";
exit( $failures ? 1 : 0 );
