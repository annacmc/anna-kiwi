<?php
/**
 * Line icons for the side tabs and the menu overlay.
 *
 * Each icon is drawn on a 56 by 56 grid with a 1.5 stroke, like the four in
 * the design. The first four are the design's own.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The icons Anna can pick for a side tab.
 *
 * @return array<string, array{label: string, svg: string}> Slug => label and inner SVG.
 */
function anna_kiwi_icons() {
	return array(
		'floppy'    => array(
			'label' => __( 'Floppy disk', 'anna-kiwi' ),
			'svg'   => '<path d="M8 8h34l6 6v34H8z"/><path d="M16 8v14h22V8"/><path d="M31 11v8"/><path d="M15 48V32h26v16"/>',
		),
		'compass'   => array(
			'label' => __( 'Compass', 'anna-kiwi' ),
			'svg'   => '<circle cx="28" cy="28" r="18"/><path d="M28 14l4.5 14L28 42l-4.5-14z"/><path d="M28 14l4.5 14h-9z" fill="currentColor"/><path d="M28 7v3M28 46v3M7 28h3M46 28h3"/>',
		),
		'cassette'  => array(
			'label' => __( 'Cassette', 'anna-kiwi' ),
			'svg'   => '<rect x="6" y="13" width="44" height="30" rx="3"/><circle cx="19" cy="26" r="4"/><circle cx="37" cy="26" r="4"/><path d="M23 26h10M14 43l4-7h20l4 7"/>',
		),
		'flower'    => array(
			'label' => __( 'Flower', 'anna-kiwi' ),
			'svg'   => '<path d="M33.25,18.91 A7.2,7.2 0 1,1 38.50,28.00 A7.2,7.2 0 1,1 33.25,37.09 A7.2,7.2 0 1,1 22.75,37.09 A7.2,7.2 0 1,1 17.50,28.00 A7.2,7.2 0 1,1 22.75,18.91 A7.2,7.2 0 1,1 33.25,18.91Z"/><circle cx="28" cy="28" r="4.5"/>',
		),
		'email'     => array(
			'label' => __( 'Email', 'anna-kiwi' ),
			'svg'   => '<rect x="8" y="14" width="40" height="28"/><path d="M8 14l20 16 20-16"/>',
		),
		'rss'       => array(
			'label' => __( 'RSS', 'anna-kiwi' ),
			'svg'   => '<path d="M12 10a34 34 0 0 1 34 34M12 22a22 22 0 0 1 22 22M12 34a10 10 0 0 1 10 10"/><circle cx="13" cy="43" r="2" fill="currentColor"/>',
		),
		'mastodon'  => array(
			'label' => __( 'Mastodon', 'anna-kiwi' ),
			'svg'   => '<path d="M45 32c0 5-5 8-12 8.5-4 .3-8 0-11-1 0 4 3 6 9 6 3 0 6-.5 8-1.5v5c-3 1.5-6 2-9 2-10 0-16-5-16-17V19c0-7 5-10 14-10s14 3 17 7c0 0 0 9 0 16z"/><path d="M19 33V22a4.5 4.5 0 0 1 9 0v6M28 28v-6a4.5 4.5 0 0 1 9 0v11"/>',
		),
		'bluesky'   => array(
			'label' => __( 'Bluesky', 'anna-kiwi' ),
			'svg'   => '<path d="M28 26C24 18 15 11 11 11s-5 6-3 13c2 6 7 7 11 6-6 2-9 7-4 11s9-2 13-9c4 7 8 13 13 9s2-9-4-11c4 1 9 0 11-6 2-7 1-13-3-13s-13 7-17 15z"/>',
		),
		'github'    => array(
			'label' => __( 'GitHub', 'anna-kiwi' ),
			'svg'   => '<circle cx="28" cy="28" r="20"/><path d="M23 47v-6c-6 1.5-8-2-9-4M33 47v-7c0-2-.5-3-1.5-4 5-.5 10-2.5 10-11 0-2.5-1-4.5-2.5-6 .5-1.5.5-4 0-5.5-2 0-4 1-5.5 2.5-3-1-6-1-9 0C24 14.5 22 13.5 20 13.5c-.5 1.5-.5 4 0 5.5-1.5 1.5-2.5 3.5-2.5 6 0 8.5 5 10.5 10 11-1 1-1.5 2-1.5 4"/>',
		),
		'linkedin'  => array(
			'label' => __( 'LinkedIn', 'anna-kiwi' ),
			'svg'   => '<rect x="8" y="8" width="40" height="40"/><path d="M18 25v15M18 17v2M26 40V25M26 32c0-4 3-7 6.5-7s5.5 3 5.5 7v8"/>',
		),
		'instagram' => array(
			'label' => __( 'Instagram', 'anna-kiwi' ),
			'svg'   => '<rect x="10" y="10" width="36" height="36" rx="10"/><circle cx="28" cy="28" r="8"/><circle cx="38" cy="18" r="1.5" fill="currentColor"/>',
		),
		'youtube'   => array(
			'label' => __( 'YouTube', 'anna-kiwi' ),
			'svg'   => '<rect x="6" y="14" width="44" height="28" rx="8"/><path d="M24 22v12l10-6z"/>',
		),
		'link'      => array(
			'label' => __( 'Link', 'anna-kiwi' ),
			'svg'   => '<path d="M24 32l8-8M22 26l-6 6a6 6 0 0 0 8 8l6-6M34 30l6-6a6 6 0 0 0-8-8l-6 6"/>',
		),
	);
}

/**
 * Print one icon as an inline SVG.
 *
 * @param string $slug Icon slug. Unknown slugs fall back to the link icon.
 * @return string SVG markup, hidden from assistive technology.
 */
function anna_kiwi_icon_svg( $slug ) {
	$icons = anna_kiwi_icons();
	$icon  = isset( $icons[ $slug ] ) ? $icons[ $slug ] : $icons['link'];

	return '<svg width="24" height="24" viewBox="0 0 56 56" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5">' . $icon['svg'] . '</svg>';
}
