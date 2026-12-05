<?php
/**
 * One Person ID for Anna on every site (docs/decisions/0003-one-person-id.md).
 *
 * Yoast names the site's Person with a hash of the site's salts, so the ID
 * changes when the site moves. This gives that Person the shared ID
 * https://anna.kiwi/#anna, points every reference at it, and sets the sameAs
 * list. It replaces WPCode snippet 114400 and runs after it (priority 20), so
 * the output stays the same when the snippet is switched off.
 *
 * @package anna-kiwi-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Person ID used on anna.kiwi, the blog and the book site.
 */
const ANNA_KIWI_SITE_PERSON_ID = 'https://anna.kiwi/#anna';

/**
 * The sameAs list: the baseline (docs/baseline/), with the Wikidata form from
 * docs/decisions/0007-wikidata-url-form.md. blog.anna.kiwi is left out because
 * it now redirects to anna.kiwi. It must match whatmachinescantreplace.com.
 * Written out in full here, so a migration's search-and-replace cannot change
 * these addresses.
 *
 * @return string[]
 */
function anna_kiwi_site_person_same_as() {
	return array(
		'https://anna.kiwi/',
		'https://whatmachinescantreplace.com/',
		'https://substack.com/@annamcphee',
		'https://distantsignal.substack.com/',
		'https://linkedin.com/in/annakiwi/',
		'https://github.com/annacmc',
		'https://bsky.app/profile/anna.kiwi',
		'https://mastodon.art/@annakiwi',
		'https://facebook.com/anna.meanders',
		'https://instagram.com/the.anna.kiwi',
		'https://au.pinterest.com/anna__kiwi/',
		'https://annameanders.tumblr.com/',
		'https://goodreads.com/author/show/14243556.Anna_McPhee',
		'https://amazon.com.au/stores/Anna-McPhee/author/B013L5KJPG',
		'https://openlibrary.org/authors/OL16381061A/Anna_McPhee',
		'https://authors.org.nz/author/annamcphee/',
		'https://www.wikidata.org/wiki/Q139793812',
		'https://gravatar.com/annacmc',
	);
}

/**
 * Point every {"@id": $from} in a graph at $to, at any depth.
 *
 * @param mixed  $value Part of the graph.
 * @param string $from  ID to replace.
 * @param string $to    New ID.
 * @return mixed
 */
function anna_kiwi_site_replace_id( $value, $from, $to ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}
	foreach ( $value as $key => $item ) {
		if ( '@id' === $key && $from === $item ) {
			$value[ $key ] = $to;
		} else {
			$value[ $key ] = anna_kiwi_site_replace_id( $item, $from, $to );
		}
	}
	return $value;
}

/**
 * Give the site's Person the shared ID and sameAs list.
 *
 * The site's Person is the WebSite node's publisher, when that node is a
 * Person. Any other Person, such as a guest author, is left alone.
 *
 * @param array $graph Yoast schema graph.
 * @return array
 */
function anna_kiwi_site_person_schema( $graph ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}

	$old_id = null;
	foreach ( $graph as $node ) {
		if ( in_array( 'WebSite', (array) ( $node['@type'] ?? array() ), true ) && isset( $node['publisher']['@id'] ) ) {
			$old_id = $node['publisher']['@id'];
			break;
		}
	}
	if ( ! $old_id ) {
		return $graph;
	}

	foreach ( $graph as $index => $node ) {
		if ( ( $node['@id'] ?? null ) === $old_id && in_array( 'Person', (array) ( $node['@type'] ?? array() ), true ) ) {
			$graph[ $index ]['sameAs'] = anna_kiwi_site_person_same_as();
			return anna_kiwi_site_replace_id( $graph, $old_id, ANNA_KIWI_SITE_PERSON_ID );
		}
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'anna_kiwi_site_person_schema', 30 );
