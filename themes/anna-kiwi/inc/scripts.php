<?php
/**
 * Front-end scripts and the theme's blocks.
 *
 * Each behaviour is a small module in assets/js/. Block modules load only
 * when their block renders (viewScript in block.json). The dot field loads on
 * every front-end view. All of them load with defer.
 *
 * Every theme asset is versioned by its file modification time, so a deploy
 * that changes a file changes its URL and no cache keeps the old copy.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The version for a theme file: its modification time.
 *
 * Falls back to the theme version when the file cannot be read.
 *
 * @param string $file Path relative to the theme folder.
 * @return string Version.
 */
function anna_kiwi_asset_version( $file ) {
	$path  = get_theme_file_path( $file );
	$mtime = is_file( $path ) ? filemtime( $path ) : false;

	return $mtime ? (string) $mtime : (string) wp_get_theme()->get( 'Version' );
}

/**
 * Version the theme's blocks by their files' modification time.
 *
 * Without a version in block.json, WordPress versions a block's file: assets
 * with the WordPress version. This sets the block version to the newest
 * modification time of the CSS and JS files in the block's folder, which
 * WordPress then uses for those assets. Only blocks in this theme's blocks/
 * folder that do not set their own version are changed.
 *
 * @param array $metadata Block metadata from block.json.
 * @return array Metadata.
 */
function anna_kiwi_block_asset_version( $metadata ) {
	if ( isset( $metadata['version'] ) || empty( $metadata['file'] ) ) {
		return $metadata;
	}

	// WordPress passes the real path of block.json, so compare real paths.
	$blocks = realpath( get_theme_file_path( 'blocks' ) );
	$folder = dirname( $metadata['file'] );
	if ( ! $blocks || wp_normalize_path( $blocks ) !== wp_normalize_path( dirname( $folder ) ) ) {
		return $metadata;
	}

	$mtimes = array();
	foreach ( (array) glob( $folder . '/*' ) as $path ) {
		if ( preg_match( '/\.(css|js)$/', $path ) && is_file( $path ) ) {
			$mtimes[] = filemtime( $path );
		}
	}
	if ( $mtimes ) {
		$metadata['version'] = (string) max( $mtimes );
	}

	return $metadata;
}
add_filter( 'block_type_metadata', 'anna_kiwi_block_asset_version' );

/**
 * Register the script modules, so block.json files can name them.
 */
function anna_kiwi_register_scripts() {
	$modules = array( 'appearance', 'side-tabs', 'collections', 'botanical', 'dots' );

	foreach ( $modules as $module ) {
		wp_register_script(
			'anna-kiwi-' . $module,
			get_theme_file_uri( 'assets/js/' . $module . '.js' ),
			array(),
			anna_kiwi_asset_version( 'assets/js/' . $module . '.js' ),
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
		anna_kiwi_asset_version( 'assets/js/editor.js' ),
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
