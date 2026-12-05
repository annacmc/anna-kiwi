<?php
/**
 * About me life story: load its CSS and JS only where the story is on the page.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the life story assets on a single page or post whose content holds the story.
 */
function anna_kiwi_about_life_assets() {
	if ( ! is_singular() ) {
		return;
	}
	$post = get_post();
	if ( ! $post || false === strpos( $post->post_content, 'class="ak-life"' ) ) {
		return;
	}
	wp_enqueue_style(
		'anna-kiwi-about-life',
		get_theme_file_uri( 'assets/css/about-life.css' ),
		array(),
		anna_kiwi_asset_version( 'assets/css/about-life.css' )
	);
	wp_enqueue_script(
		'anna-kiwi-about-life',
		get_theme_file_uri( 'assets/js/about-life.js' ),
		array(),
		anna_kiwi_asset_version( 'assets/js/about-life.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_about_life_assets' );
