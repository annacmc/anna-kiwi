<?php
/**
 * Tests for inc/person-schema.php. Plain PHP, no WordPress needed:
 *
 *     php plugins/anna-kiwi-site/tests/person-schema-test.php
 *
 * The fixture is the live Yoast graph of the MCP post from the baseline.
 *
 * @package anna-kiwi-site
 */

define( 'ABSPATH', __DIR__ . '/' );

$anna_kiwi_test_filters = array();

/**
 * Collect filters instead of hooking into WordPress.
 */
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	global $anna_kiwi_test_filters;
	$anna_kiwi_test_filters[ $hook ][ $priority ] = $callback;
	return true;
}

require dirname( __DIR__ ) . '/inc/person-schema.php';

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
 * Run the plugin's filter on a graph.
 */
function run_filter( $graph ) {
	global $anna_kiwi_test_filters;
	$filters = isset( $anna_kiwi_test_filters['wpseo_schema_graph'] ) ? $anna_kiwi_test_filters['wpseo_schema_graph'] : array();
	if ( ! $filters ) {
		return null;
	}
	ksort( $filters );
	foreach ( $filters as $callback ) {
		$graph = $callback( $graph, null );
	}
	return $graph;
}

/**
 * Find nodes of a type.
 */
function nodes_of( $graph, $type ) {
	return array_values(
		array_filter(
			$graph,
			function ( $node ) use ( $type ) {
				$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
				return in_array( $type, $types, true );
			}
		)
	);
}

// Load the MCP post's Yoast graph from the baseline.
$baseline = json_decode( file_get_contents( dirname( __DIR__, 3 ) . '/docs/baseline/jsonld-baseline-2026-12-03.json' ), true );
$graph    = null;
foreach ( $baseline['pages'] as $page ) {
	if ( 'live-mcp-post' !== $page['key'] ) {
		continue;
	}
	foreach ( $page['jsonld'] as $block ) {
		if ( isset( $block['data']['@graph'] ) ) {
			$graph = $block['data']['@graph'];
		}
	}
}
check( 'fixture loaded', is_array( $graph ) );

$person  = nodes_of( $graph, 'Person' )[0];
$old_id  = $person['@id'];
$new_id  = 'https://anna.kiwi/#anna';
$same_as = $person['sameAs'];

// Decision 0007: one Wikidata URL form, the one that loads without a redirect.
$wikidata = array_search( 'https://wikidata.org/wiki/Q139793812', $same_as, true );
check( 'baseline has the old Wikidata form', false !== $wikidata );
$same_as[ $wikidata ] = 'https://www.wikidata.org/wiki/Q139793812';

// blog.anna.kiwi now redirects to anna.kiwi, so it is no longer a separate profile.
$same_as = array_values( array_diff( $same_as, array( 'https://blog.anna.kiwi/' ) ) );
check( 'baseline listed blog.anna.kiwi', count( $same_as ) === count( $person['sameAs'] ) - 1 );

check( 'plugin registers a wpseo_schema_graph filter after snippet 114400 (priority > 20)', (bool) array_filter( array_keys( isset( $anna_kiwi_test_filters['wpseo_schema_graph'] ) ? $anna_kiwi_test_filters['wpseo_schema_graph'] : array() ), fn( $p ) => $p > 20 ) );

// A guest author who is not the site's Person must not change.
$guest  = array(
	'@type' => 'Person',
	'@id'   => 'https://blog.anna.kiwi/#/schema/person/guest',
	'name'  => 'Guest',
);
$input  = array_merge( $graph, array( $guest ) );
$output = run_filter( $input );
check( 'filter returns a graph', is_array( $output ) );
$output = is_array( $output ) ? $output : array();
$json   = json_encode( $output );

$site_person = array_values( array_filter( nodes_of( $output, 'Person' ), fn( $n ) => 'Guest' !== ( $n['name'] ?? '' ) ) );
check( 'site Person @id is https://anna.kiwi/#anna', isset( $site_person[0] ) && $new_id === $site_person[0]['@id'] );
check( 'site Person keeps Person and Organization types', isset( $site_person[0] ) && array( 'Person', 'Organization' ) === $site_person[0]['@type'] );
check( 'old hashed ID is gone everywhere', false === strpos( $json, $old_id ) );

$website = nodes_of( $output, 'WebSite' );
check( 'WebSite publisher points at #anna', isset( $website[0]['publisher']['@id'] ) && $new_id === $website[0]['publisher']['@id'] );

$article = nodes_of( $output, 'Article' );
check( 'Article author points at #anna', isset( $article[0]['author']['@id'] ) && $new_id === $article[0]['author']['@id'] );
check( 'Article publisher points at #anna', isset( $article[0]['publisher']['@id'] ) && $new_id === $article[0]['publisher']['@id'] );

check( 'sameAs equals the baseline list, in order, with the Wikidata form from decision 0007 and without blog.anna.kiwi', isset( $site_person[0]['sameAs'] ) && $same_as === $site_person[0]['sameAs'] );

// sameAs is set even when an earlier filter rewrote it (the copy's address).
$rewritten                        = $graph;
$index                            = array_search( $person, $rewritten, true );
$rewritten[ $index ]['sameAs'][1] = 'http://localhost:8888/';
$fixed                            = run_filter( $rewritten );
$fixed_person                     = is_array( $fixed ) ? nodes_of( $fixed, 'Person' ) : array();
check( 'a rewritten sameAs entry is replaced by the plugin list', isset( $fixed_person[0]['sameAs'] ) && $same_as === $fixed_person[0]['sameAs'] );

$guest_out = array_values( array_filter( nodes_of( $output, 'Person' ), fn( $n ) => 'Guest' === ( $n['name'] ?? '' ) ) );
check( 'a different Person is left alone', isset( $guest_out[0] ) && $guest === $guest_out[0] );

// Without a WebSite publisher there is nothing to change.
$no_site = array_values( array_filter( $graph, fn( $n ) => ! in_array( 'WebSite', (array) $n['@type'], true ) ) );
check( 'graph without a WebSite node is unchanged', run_filter( $no_site ) === $no_site );

echo $failures ? "\n$failures failed\n" : "\nall passed\n";
exit( $failures ? 1 : 0 );
