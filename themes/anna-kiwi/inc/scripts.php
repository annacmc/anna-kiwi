<?php
/**
 * Front-end scripts and the theme's blocks.
 *
 * Each behaviour is a small module in assets/js/. Block modules load only
 * when their block renders (viewScript in block.json). The dot field loads on
 * every front-end view. All of them load with defer.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the script modules, so block.json files can name them.
 */
function anna_kiwi_register_scripts() {
	$version = wp_get_theme()->get( 'Version' );
	$modules = array( 'appearance', 'side-tabs', 'collections', 'botanical', 'dots' );

	foreach ( $modules as $module ) {
		wp_register_script(
			'anna-kiwi-' . $module,
			get_theme_file_uri( 'assets/js/' . $module . '.js' ),
			array(),
			$version,
			array(
				'strategy'  => 'defer',
				'in_footer' => false,
			)
		);
	}

	wp_register_script(
		'anna-kiwi-blocks-editor',
		get_theme_file_uri( 'assets/js/editor.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor' ),
		$version,
		true
	);
}
add_action( 'init', 'anna_kiwi_register_scripts', 5 );

/**
 * Register every block in blocks/.
 */
function anna_kiwi_register_blocks() {
	foreach ( glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', 'anna_kiwi_register_blocks' );

/**
 * Load the dot field on every front-end view.
 */
function anna_kiwi_enqueue_dots() {
	wp_enqueue_script( 'anna-kiwi-dots' );
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_enqueue_dots' );
