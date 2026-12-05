<?php
/**
 * Tests for inc/profile-page.php. Plain PHP, no WordPress needed:
 *
 *     php plugins/anna-kiwi-site/tests/profile-page-test.php
 *
 * The fixture is the live Yoast graph of /about-me/ after inc/person-schema.php
 * has run (5 December 2026), shortened to the fields that matter here.
 *
 * @package anna-kiwi-site
 */

define( 'ABSPATH', __DIR__ . '/' );

$anna_kiwi_test_filters = array();
$anna_kiwi_test_actions = array();
$anna_kiwi_test_page    = null;
$anna_kiwi_test_front   = false;

/**
 * Collect filters and actions instead of hooking into WordPress.
 */
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	global $anna_kiwi_test_filters;
	$anna_kiwi_test_filters[ $hook ][ $priority ] = $callback;
	return true;
}
function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	global $anna_kiwi_test_actions;
	$anna_kiwi_test_actions[ $hook ][ $priority ] = $callback;
	return true;
}
function is_page( $page = '' ) {
	global $anna_kiwi_test_page;
	return null !== $anna_kiwi_test_page && ( '' === $page || $page === $anna_kiwi_test_page );
}
function is_front_page() {
	global $anna_kiwi_test_front;
	return $anna_kiwi_test_front;
}
function esc_url( $url ) {
	return htmlspecialchars( $url, ENT_QUOTES );
}

require dirname( __DIR__ ) . '/inc/person-schema.php';
require dirname( __DIR__ ) . '/inc/profile-page.php';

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
 * Run the plugin's profile page filter on a graph.
 */
function run_profile_filter( $graph ) {
	global $anna_kiwi_test_filters;
	foreach ( $anna_kiwi_test_filters['wpseo_schema_graph'] ?? array() as $priority => $callback ) {
		if ( 'anna_kiwi_site_profile_page_schema' === $callback ) {
			return $callback( $graph, null );
		}
	}
	return null;
}

/**
 * Capture what the wp_head action prints.
 */
function head_output() {
	global $anna_kiwi_test_actions;
	ob_start();
	foreach ( $anna_kiwi_test_actions['wp_head'] ?? array() as $callback ) {
		$callback();
	}
	return ob_get_clean();
}

$graph = array(
	array(
		'@type'    => 'WebPage',
		'@id'      => 'https://anna.kiwi/about-me/',
		'url'      => 'https://anna.kiwi/about-me/',
		'name'     => 'About Anna',
		'isPartOf' => array( '@id' => 'https://anna.kiwi/#website' ),
	),
	array(
		'@type' => 'BreadcrumbList',
		'@id'   => 'https://anna.kiwi/about-me/#breadcrumb',
	),
	array(
		'@type'     => 'WebSite',
		'@id'       => 'https://anna.kiwi/#website',
		'publisher' => array( '@id' => 'https://anna.kiwi/#anna' ),
	),
	array(
		'@type'  => array( 'Person', 'Organization' ),
		'@id'    => 'https://anna.kiwi/#anna',
		'name'   => 'Anna McPhee',
		'sameAs' => anna_kiwi_site_person_same_as(),
	),
);

// Registration.
$priorities = array_keys( array_filter( $anna_kiwi_test_filters['wpseo_schema_graph'] ?? array(), fn( $c ) => 'anna_kiwi_site_profile_page_schema' === $c ) );
check( 'profile page filter runs after the Person filter (priority > 30)', isset( $priorities[0] ) && $priorities[0] > 30 );
check( 'rel="me" links are printed from wp_head', in_array( 'anna_kiwi_site_rel_me_links', $anna_kiwi_test_actions['wp_head'] ?? array(), true ) );

// The About page.
$anna_kiwi_test_page = 'about-me';
$output              = run_profile_filter( $graph );
check( 'filter returns a graph', is_array( $output ) );
$output = is_array( $output ) ? $output : array();
$page   = $output[0] ?? array();
check( 'About page is a ProfilePage and still a WebPage', array( 'WebPage', 'ProfilePage' ) === ( $page['@type'] ?? null ) );
check( 'ProfilePage mainEntity is #anna', array( '@id' => 'https://anna.kiwi/#anna' ) === ( $page['mainEntity'] ?? null ) );
check( 'ProfilePage keeps its other fields', 'https://anna.kiwi/about-me/' === ( $page['@id'] ?? null ) && isset( $page['isPartOf'] ) );
check( 'other nodes are unchanged', array_slice( $graph, 1 ) === array_slice( $output, 1 ) );

// Any other page.
$anna_kiwi_test_page = 'contact';
check( 'another page is unchanged', run_profile_filter( $graph ) === $graph );
$anna_kiwi_test_page = null;
check( 'a post is unchanged', run_profile_filter( $graph ) === $graph );

// rel="me" links.
$same_as = anna_kiwi_site_person_same_as();
$profiles = array_values( array_diff( $same_as, array( 'https://anna.kiwi/' ) ) );

$anna_kiwi_test_page = 'about-me';
$head                = head_output();
preg_match_all( '/<link rel="me" href="([^"]+)" \/>/', $head, $matches );
check( 'About page links every profile with rel="me", in sameAs order', $profiles === $matches[1] );
check( 'no rel="me" link back to anna.kiwi itself', ! in_array( 'https://anna.kiwi/', $matches[1], true ) );

$anna_kiwi_test_page  = null;
$anna_kiwi_test_front = true;
preg_match_all( '/<link rel="me" href="([^"]+)" \/>/', head_output(), $matches );
check( 'homepage links every profile with rel="me"', $profiles === $matches[1] );

$anna_kiwi_test_front = false;
check( 'a post prints no rel="me" links', '' === head_output() );

echo $failures ? "\n$failures failed\n" : "\nall passed\n";
exit( $failures ? 1 : 0 );
