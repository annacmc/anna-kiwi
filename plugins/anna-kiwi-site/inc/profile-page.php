<?php
/**
 * The About page is Anna's profile page (#23).
 *
 * Marks /about-me/ as a ProfilePage whose main entity is the Person
 * https://anna.kiwi/#anna, and links each profile in the sameAs list with
 * rel="me" on the homepage and the About page. The footer menu already marks
 * its Mastodon and Bluesky links with rel="me"; these head links cover the
 * whole list. Needs inc/person-schema.php.
 *
 * @package anna-kiwi-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the About page. /about/ redirects to it.
 */
const ANNA_KIWI_SITE_ABOUT_SLUG = 'about-me';

/**
 * Make the About page's WebPage node a ProfilePage about #anna.
 *
 * Runs after anna_kiwi_site_person_schema() (priority 30), so the Person
 * already has its shared ID.
 *
 * @param array $graph Yoast schema graph.
 * @return array
 */
function anna_kiwi_site_profile_page_schema( $graph ) {
	if ( ! is_array( $graph ) || ! is_page( ANNA_KIWI_SITE_ABOUT_SLUG ) ) {
		return $graph;
	}

	foreach ( $graph as $index => $node ) {
		$types = (array) ( $node['@type'] ?? array() );
		if ( in_array( 'WebPage', $types, true ) ) {
			$graph[ $index ]['@type']      = array_values( array_unique( array_merge( $types, array( 'ProfilePage' ) ) ) );
			$graph[ $index ]['mainEntity'] = array( '@id' => ANNA_KIWI_SITE_PERSON_ID );
			break;
		}
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'anna_kiwi_site_profile_page_schema', 40 );

/**
 * Print a rel="me" link for each profile on the homepage and the About page.
 */
function anna_kiwi_site_rel_me_links() {
	if ( ! is_front_page() && ! is_page( ANNA_KIWI_SITE_ABOUT_SLUG ) ) {
		return;
	}

	foreach ( anna_kiwi_site_person_same_as() as $url ) {
		if ( 'https://anna.kiwi/' === $url ) {
			continue;
		}
		echo '<link rel="me" href="' . esc_url( $url ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'anna_kiwi_site_rel_me_links' );
