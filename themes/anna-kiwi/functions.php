<?php
/**
 * Anna Kiwi theme functions.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the night mode custom properties on the front end.
 *
 * The file is small, so the path data lets WordPress print it inline
 * instead of making a separate request.
 */
function anna_kiwi_enqueue_styles() {
	$relative_path = 'assets/css/night.css';

	wp_enqueue_style(
		'anna-kiwi-night',
		get_theme_file_uri( $relative_path ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
	wp_style_add_data( 'anna-kiwi-night', 'path', get_theme_file_path( $relative_path ) );
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_enqueue_styles' );

/**
 * Load the same custom properties in the block editor.
 */
function anna_kiwi_editor_styles() {
	add_editor_style( 'assets/css/night.css' );
}
add_action( 'after_setup_theme', 'anna_kiwi_editor_styles' );
