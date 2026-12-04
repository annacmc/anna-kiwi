<?php
/**
 * Menu locations, and one reader for all of them.
 *
 * Every list of links Anna might change lives in Appearance → Menus, not in
 * the theme: the side tabs and the two footer columns. Locations are matched
 * by name, so the same theme works on every copy of the site.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's menu locations.
 */
function anna_kiwi_register_menus() {
	register_nav_menus(
		array(
			'side-tabs'        => __( 'Side tabs', 'anna-kiwi' ),
			'footer-elsewhere' => __( 'Footer: first column', 'anna-kiwi' ),
			'footer-site'      => __( 'Footer: second column', 'anna-kiwi' ),
		)
	);
}
add_action( 'after_setup_theme', 'anna_kiwi_register_menus' );

/**
 * The menu in a location: its name and its top-level items.
 *
 * Items whose URL is # or empty are skipped: they mark a page that is not
 * built yet, and no link should go nowhere. The rel value is the item's Link
 * relationship (XFN) field, plus noopener when it opens a new tab.
 *
 * @param string $location Menu location slug.
 * @return array{label: string, items: array<int, array{id: int, title: string, url: string, target: string, rel: string}>}
 */
function anna_kiwi_menu( $location ) {
	$result    = array(
		'label' => '',
		'items' => array(),
	);
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return $result;
	}

	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	if ( ! $menu ) {
		return $result;
	}

	$result['label'] = $menu->name;

	foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue;
		}

		if ( in_array( trim( (string) $item->url ), array( '', '#' ), true ) ) {
			continue;
		}

		// Keep only plain words such as "me" or "nofollow".
		$rel = preg_split( '/\s+/', trim( (string) ( isset( $item->xfn ) ? $item->xfn : '' ) ), -1, PREG_SPLIT_NO_EMPTY );
		$rel = array_filter(
			$rel,
			function ( $token ) {
				return (bool) preg_match( '/^[a-z-]+$/i', $token );
			}
		);
		if ( '_blank' === $item->target ) {
			$rel[] = 'noopener';
		}

		$result['items'][] = array(
			'id'     => (int) $item->ID,
			'title'  => $item->title,
			'url'    => $item->url,
			'target' => (string) $item->target,
			'rel'    => implode( ' ', array_unique( $rel ) ),
		);
	}

	return $result;
}
