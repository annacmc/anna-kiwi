<?php
/**
 * Tests for the asset versions in themes/anna-kiwi/inc/scripts.php. Plain PHP,
 * no WordPress needed:
 *
 *     php tests/theme/asset-versions-test.php
 *
 * Builds a small theme in a temporary folder, reached through a symlink the
 * way Studio and some hosts reach the theme.
 *
 * @package anna-kiwi
 */

define( 'ABSPATH', __DIR__ . '/' );

$anna_kiwi_test_filters = array();

// Stubs for the WordPress functions the file uses.
function add_action() {}
function add_filter( $hook, $callback ) {
	global $anna_kiwi_test_filters;
	$anna_kiwi_test_filters[ $hook ][] = $callback;
	return true;
}
function wp_normalize_path( $path ) {
	return str_replace( '\\', '/', $path );
}
function wp_get_theme() {
	return new class() {
		public function get( $key ) {
			return 'Version' === $key ? '0.1.0' : '';
		}
	};
}
function get_theme_file_path( $file = '' ) {
	global $anna_kiwi_test_theme;
	return $anna_kiwi_test_theme . ( $file ? '/' . ltrim( $file, '/' ) : '' );
}

// A theme with one block, reached through a symlink.
$real = sys_get_temp_dir() . '/anna-kiwi-asset-test-' . getmypid();
$link = $real . '-link';
mkdir( $real . '/blocks/demo', 0777, true );
mkdir( $real . '/assets/js', 0777, true );
file_put_contents( $real . '/blocks/demo/block.json', '{}' );
file_put_contents( $real . '/blocks/demo/style.css', 'a{}' );
file_put_contents( $real . '/blocks/demo/view.js', '' );
file_put_contents( $real . '/assets/js/dots.js', '' );
touch( $real . '/blocks/demo/block.json', 1000 );
touch( $real . '/blocks/demo/style.css', 2000 );
touch( $real . '/blocks/demo/view.js', 3000 );
touch( $real . '/assets/js/dots.js', 4000 );
symlink( $real, $link );
$anna_kiwi_test_theme = $link;

require dirname( __DIR__, 2 ) . '/themes/anna-kiwi/inc/scripts.php';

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
 * Run the block_type_metadata filters on some metadata.
 */
function run_metadata_filter( $metadata ) {
	global $anna_kiwi_test_filters;
	foreach ( isset( $anna_kiwi_test_filters['block_type_metadata'] ) ? $anna_kiwi_test_filters['block_type_metadata'] : array() as $callback ) {
		$metadata = $callback( $metadata );
	}
	return $metadata;
}

// Theme assets.
check( 'helper exists', function_exists( 'anna_kiwi_asset_version' ) );
if ( function_exists( 'anna_kiwi_asset_version' ) ) {
	check( 'theme file is versioned by its modification time', '4000' === anna_kiwi_asset_version( 'assets/js/dots.js' ) );
	check( 'a missing file falls back to the theme version', '0.1.0' === anna_kiwi_asset_version( 'assets/js/missing.js' ) );
	touch( $real . '/assets/js/dots.js', 4500 );
	clearstatcache();
	check( 'changing a theme file changes its version', '4500' === anna_kiwi_asset_version( 'assets/js/dots.js' ) );
}

// Blocks. WordPress passes the real path of block.json.
$block = array(
	'name' => 'anna-kiwi/demo',
	'file' => wp_normalize_path( realpath( $real . '/blocks/demo/block.json' ) ),
);
$out   = run_metadata_filter( $block );
check( 'theme block gets the newest CSS/JS modification time', isset( $out['version'] ) && '3000' === $out['version'] );

touch( $real . '/blocks/demo/style.css', 5000 );
clearstatcache();
$out = run_metadata_filter( $block );
check( 'changing a block file changes the block version', isset( $out['version'] ) && '5000' === $out['version'] );

$out = run_metadata_filter( $block + array( 'version' => '2.0.0' ) );
check( 'a version set in block.json is kept', '2.0.0' === $out['version'] );

$other = array(
	'name' => 'other/block',
	'file' => '/somewhere/else/blocks/demo/block.json',
);
check( 'blocks outside the theme are left alone', $other === run_metadata_filter( $other ) );
check( 'core blocks without a file are left alone', array( 'name' => 'core/paragraph' ) === run_metadata_filter( array( 'name' => 'core/paragraph' ) ) );

// Clean up.
unlink( $link );
array_map( 'unlink', glob( $real . '/blocks/demo/*' ) );
unlink( $real . '/assets/js/dots.js' );
rmdir( $real . '/blocks/demo' );
rmdir( $real . '/blocks' );
rmdir( $real . '/assets/js' );
rmdir( $real . '/assets' );
rmdir( $real );

echo $failures ? "\n$failures failed\n" : "\nAll passed\n";
exit( $failures ? 1 : 0 );
