<?php
/**
 * Colour theme and day/night mode.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The colour themes Anna can pick, with their band colour.
 *
 * Pink is the palette in theme.json. Sage and blue are the style variations
 * in styles/. Reading the files keeps one source for each colour.
 *
 * @return array<string, string> Theme slug => hex colour.
 */
function anna_kiwi_colour_themes() {
	static $themes = null;

	if ( null !== $themes ) {
		return $themes;
	}

	$themes = array();
	$files  = array(
		'pink' => 'theme.json',
		'sage' => 'styles/sage.json',
		'blue' => 'styles/blue.json',
	);

	foreach ( $files as $slug => $file ) {
		$data    = wp_json_file_decode( get_theme_file_path( $file ), array( 'associative' => true ) );
		$palette = isset( $data['settings']['color']['palette'] ) ? $data['settings']['color']['palette'] : array();

		foreach ( $palette as $colour ) {
			if ( isset( $colour['slug'], $colour['color'] ) && 'band' === $colour['slug'] ) {
				$themes[ $slug ] = sanitize_hex_color( $colour['color'] );
			}
		}
	}

	return array_filter( $themes );
}

/**
 * The colour theme the site shows before a visitor picks one.
 *
 * This is the style variation that is active in the Site Editor.
 *
 * @return string Theme slug.
 */
function anna_kiwi_default_colour_theme() {
	$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );

	foreach ( (array) $palette as $colour ) {
		if ( isset( $colour['slug'], $colour['color'] ) && 'band' === $colour['slug'] ) {
			$slug = array_search( strtoupper( $colour['color'] ), array_map( 'strtoupper', anna_kiwi_colour_themes() ), true );
			if ( false !== $slug ) {
				return $slug;
			}
		}
	}

	return 'pink';
}

/**
 * Print the band colour of each theme as a custom property.
 */
function anna_kiwi_colour_theme_properties() {
	$css = '';
	foreach ( anna_kiwi_colour_themes() as $slug => $colour ) {
		$css .= '--anna-kiwi-band-' . $slug . ':' . $colour . ';';
	}

	wp_add_inline_style( 'anna-kiwi-night', ':root{' . $css . '}' );
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_colour_theme_properties', 20 );

/**
 * Set data-theme and data-mode on <html> before the first paint.
 *
 * A saved choice wins. Without one, night mode follows prefers-color-scheme.
 * This runs inline because a deferred script would flash the wrong colours.
 */
function anna_kiwi_appearance_bootstrap() {
	$themes = wp_json_encode( array_keys( anna_kiwi_colour_themes() ) );
	$script = "(function(d){var t,m;try{t=localStorage.getItem('anna-theme');m=localStorage.getItem('anna-mode')}catch(e){}"
		. 'if(' . $themes . '.indexOf(t)>-1)d.dataset.theme=t;'
		. "d.dataset.mode=m==='night'||m==='day'?m:matchMedia('(prefers-color-scheme: dark)').matches?'night':'day'"
		. '})(document.documentElement)';

	wp_print_inline_script_tag( $script );
}
add_action( 'wp_head', 'anna_kiwi_appearance_bootstrap', 1 );
