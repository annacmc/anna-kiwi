<?php
/**
 * Anna Kiwi theme functions.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/block-bindings.php' );
require_once get_theme_file_path( 'inc/render.php' );
require_once get_theme_file_path( 'inc/appearance.php' );
require_once get_theme_file_path( 'inc/icons.php' );
require_once get_theme_file_path( 'inc/menus.php' );
require_once get_theme_file_path( 'inc/side-tabs.php' );
require_once get_theme_file_path( 'inc/collections.php' );
require_once get_theme_file_path( 'inc/scripts.php' );
require_once get_theme_file_path( 'inc/contents.php' );
require_once get_theme_file_path( 'inc/about-life.php' );

/**
 * Load the root stylesheet and the night mode custom properties on the front end.
 *
 * Both files are small, so the path data lets WordPress print them inline
 * instead of making separate requests.
 */
function anna_kiwi_enqueue_styles() {
	wp_enqueue_style( 'anna-kiwi-style', get_stylesheet_uri(), array(), anna_kiwi_asset_version( 'style.css' ) );
	wp_style_add_data( 'anna-kiwi-style', 'path', get_theme_file_path( 'style.css' ) );

	wp_enqueue_style( 'anna-kiwi-night', get_theme_file_uri( 'assets/css/night.css' ), array(), anna_kiwi_asset_version( 'assets/css/night.css' ) );
	wp_style_add_data( 'anna-kiwi-night', 'path', get_theme_file_path( 'assets/css/night.css' ) );
}
add_action( 'wp_enqueue_scripts', 'anna_kiwi_enqueue_styles' );

/**
 * Preload the two fonts every page shows above the fold.
 *
 * The site title is set in Saira Extra Condensed at a very large size. When
 * it arrives after the first paint, the fallback's different metrics resize
 * the header and push the page down. Preloading both fonts lets them arrive
 * with the stylesheet. The URLs match the @font-face src that theme.json
 * prints, so the browser reuses the preloaded files.
 *
 * @param array $resources Resources to preload.
 * @return array Resources with the fonts added.
 */
function anna_kiwi_preload_fonts( $resources ) {
	foreach ( array( 'saira-extra-condensed-900', 'inter-variable' ) as $font ) {
		$resources[] = array(
			'href'        => get_theme_file_uri( 'assets/fonts/' . $font . '.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'anna_kiwi_preload_fonts' );

/**
 * Load the same stylesheets in the block editor.
 */
function anna_kiwi_editor_styles() {
	add_editor_style( array( 'style.css', 'assets/css/night.css' ) );
}
add_action( 'after_setup_theme', 'anna_kiwi_editor_styles' );

/**
 * Load one stylesheet per block type, only on pages where that block renders.
 */
function anna_kiwi_enqueue_block_styles() {
	wp_enqueue_block_style(
		'core/paragraph',
		array(
			'handle' => 'anna-kiwi-block-core-paragraph',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-paragraph.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-paragraph.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-paragraph.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/heading',
		array(
			'handle' => 'anna-kiwi-block-core-heading',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-heading.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-heading.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-heading.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/site-title',
		array(
			'handle' => 'anna-kiwi-block-core-site-title',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-site-title.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-site-title.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-site-title.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/post-title',
		array(
			'handle' => 'anna-kiwi-block-core-post-title',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-post-title.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-post-title.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-post-title.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/query-title',
		array(
			'handle' => 'anna-kiwi-block-core-query-title',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-query-title.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-query-title.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-query-title.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/post-terms',
		array(
			'handle' => 'anna-kiwi-block-core-post-terms',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-post-terms.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-post-terms.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-post-terms.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/post-date',
		array(
			'handle' => 'anna-kiwi-block-core-post-date',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-post-date.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-post-date.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-post-date.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/list',
		array(
			'handle' => 'anna-kiwi-block-core-list',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-list.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-list.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-list.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/query',
		array(
			'handle' => 'anna-kiwi-block-core-query',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-query.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-query.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-query.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/query-pagination',
		array(
			'handle' => 'anna-kiwi-block-core-query-pagination',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-query-pagination.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-query-pagination.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-query-pagination.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/navigation',
		array(
			'handle' => 'anna-kiwi-block-core-navigation',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-navigation.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-navigation.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-navigation.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/post-navigation-link',
		array(
			'handle' => 'anna-kiwi-block-core-post-navigation-link',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-post-navigation-link.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-post-navigation-link.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-post-navigation-link.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/image',
		array(
			'handle' => 'anna-kiwi-block-core-image',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-image.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-image.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-image.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/group',
		array(
			'handle' => 'anna-kiwi-block-core-group',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-group.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-group.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-group.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/button',
		array(
			'handle' => 'anna-kiwi-block-core-button',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-button.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-button.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-button.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/search',
		array(
			'handle' => 'anna-kiwi-block-core-search',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-search.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-search.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-search.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/social-links',
		array(
			'handle' => 'anna-kiwi-block-core-social-links',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-social-links.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-social-links.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-social-links.css' ),
		)
	);

	wp_enqueue_block_style(
		'core/post-comments-form',
		array(
			'handle' => 'anna-kiwi-block-core-post-comments-form',
			'src'    => get_theme_file_uri( 'assets/css/blocks/core-post-comments-form.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/core-post-comments-form.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/core-post-comments-form.css' ),
		)
	);

	wp_enqueue_block_style(
		'jetpack/subscriptions',
		array(
			'handle' => 'anna-kiwi-block-jetpack-subscriptions',
			'src'    => get_theme_file_uri( 'assets/css/blocks/jetpack-subscriptions.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/jetpack-subscriptions.css' ),
			'ver'    => anna_kiwi_asset_version( 'assets/css/blocks/jetpack-subscriptions.css' ),
		)
	);
}
add_action( 'init', 'anna_kiwi_enqueue_block_styles' );

/**
 * Register the block style variations the templates and patterns use.
 */
function anna_kiwi_register_block_styles() {
	$styles = array(
		'core/paragraph'             => array( 'tag' => __( 'Tag', 'anna-kiwi' ) ),
		'core/post-terms'            => array( 'tag' => __( 'Tag', 'anna-kiwi' ) ),
		'core/heading'               => array( 'full-stop' => __( 'Full stop', 'anna-kiwi' ) ),
		'core/post-title'            => array( 'full-stop' => __( 'Full stop', 'anna-kiwi' ) ),
		'core/query-title'           => array( 'full-stop' => __( 'Full stop', 'anna-kiwi' ) ),
		'core/site-title'            => array(
			'name-large' => __( 'Name, large', 'anna-kiwi' ),
			'name-small' => __( 'Name, small', 'anna-kiwi' ),
			'full-stop'  => __( 'Full stop', 'anna-kiwi' ),
		),
		'core/post-date'             => array( 'year-label' => __( 'Year label', 'anna-kiwi' ) ),
		'core/query'                 => array(
			'leader-list' => __( 'Leader list', 'anna-kiwi' ),
			'year-groups' => __( 'Leader list by year', 'anna-kiwi' ),
		),
		'core/navigation'            => array(
			'main-menu' => __( 'Main menu', 'anna-kiwi' ),
		),
		'core/post-navigation-link'  => array(
			'card-previous' => __( 'Card, previous', 'anna-kiwi' ),
			'card-next'     => __( 'Card, next', 'anna-kiwi' ),
		),
		'core/image'                 => array(
				'arch'       => __( 'Arch', 'anna-kiwi' ),
				'book-cover' => __( 'Book cover', 'anna-kiwi' ),
			),
		'core/group'                 => array(
			'surface'     => __( 'Dark surface', 'anna-kiwi' ),
			'placeholder' => __( 'Placeholder for a custom block', 'anna-kiwi' ),
		),
		'core/button'                => array( 'text-link' => __( 'Text link', 'anna-kiwi' ) ),
		'core/social-links'          => array( 'credits' => __( 'Credits', 'anna-kiwi' ) ),
	);

	foreach ( $styles as $block_name => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block_name,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'anna_kiwi_register_block_styles' );

/**
 * Register the pattern category for the theme's patterns.
 */
function anna_kiwi_pattern_categories() {
	register_block_pattern_category(
		'anna-kiwi',
		array( 'label' => __( 'Anna Kiwi', 'anna-kiwi' ) )
	);
}
add_action( 'init', 'anna_kiwi_pattern_categories' );
