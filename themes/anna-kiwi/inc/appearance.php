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
 * The buttons that pick a colour theme.
 *
 * @param string $selected Theme slug shown as pressed before the script runs.
 * @return string Buttons, escaped.
 */
function anna_kiwi_swatch_buttons( $selected ) {
	$labels = array(
		'pink' => __( 'Pink theme', 'anna-kiwi' ),
		'sage' => __( 'Sage theme', 'anna-kiwi' ),
		'blue' => __( 'Blue theme', 'anna-kiwi' ),
	);
	$html   = '';

	foreach ( array_keys( anna_kiwi_colour_themes() ) as $slug ) {
		$html .= sprintf(
			'<button type="button" class="anna-kiwi-appearance__swatch" data-theme-pick="%1$s" aria-pressed="%2$s" aria-label="%3$s"><span style="background-color:var(--anna-kiwi-band-%1$s)"></span></button>',
			esc_attr( $slug ),
			$slug === $selected ? 'true' : 'false',
			esc_attr( isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug )
		);
	}

	return $html;
}

/**
 * Keep the links of the main menu, so the menu overlay can print them.
 *
 * The main menu is a Navigation block in the header. Reading its rendered
 * links keeps one place to edit them.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string Unchanged content.
 */
function anna_kiwi_capture_main_menu( $content, $block ) {
	if ( ! anna_kiwi_block_has_style( $block, 'main-menu' ) || ! empty( $GLOBALS['anna_kiwi_main_menu'] ) ) {
		return $content;
	}

	$links = array();
	if ( preg_match_all( '/<a\s[^>]*class="[^"]*wp-block-navigation-item__content[^"]*"[^>]*>(.*?)<\/a>/s', $content, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			$tags = new WP_HTML_Tag_Processor( $match[0] );
			if ( $tags->next_tag( 'a' ) ) {
				$links[] = array(
					'url'   => (string) $tags->get_attribute( 'href' ),
					'label' => trim( wp_strip_all_tags( $match[1] ) ),
				);
			}
		}
	}

	$GLOBALS['anna_kiwi_main_menu'] = $links;
	return $content;
}
add_filter( 'render_block_core/navigation', 'anna_kiwi_capture_main_menu', 10, 2 );

/**
 * Print the phone and tablet menu at the end of the page.
 *
 * Only when an appearance toggle rendered, since that block holds the MENU
 * button. A native dialog gives Esc, focus trapping and an inert page.
 */
function anna_kiwi_print_menu_overlay() {
	if ( empty( $GLOBALS['anna_kiwi_menu_overlay'] ) ) {
		return;
	}

	$main = isset( $GLOBALS['anna_kiwi_main_menu'] ) ? $GLOBALS['anna_kiwi_main_menu'] : array();
	$tabs = anna_kiwi_side_tab_items();
	?>
	<dialog id="anna-kiwi-menu" class="anna-kiwi-menu" aria-label="<?php esc_attr_e( 'Menu', 'anna-kiwi' ); ?>">
		<div class="anna-kiwi-menu__top">
			<button type="button" class="anna-kiwi-appearance__menu-button" data-menu-close><?php esc_html_e( 'Close', 'anna-kiwi' ); ?></button>
		</div>
		<?php if ( $main ) : ?>
			<nav class="anna-kiwi-menu__links" aria-label="<?php esc_attr_e( 'Main', 'anna-kiwi' ); ?>">
				<?php foreach ( $main as $link ) : ?>
					<a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php if ( $tabs['items'] ) : ?>
			<nav class="anna-kiwi-menu__things" aria-label="<?php echo esc_attr( $tabs['label'] ); ?>">
				<?php echo anna_kiwi_side_tab_links( 'anna-kiwi-menu__thing' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the function. ?>
			</nav>
		<?php endif; ?>
		<div class="anna-kiwi-menu__theme">
			<span class="anna-kiwi-menu__label"><?php esc_html_e( 'Theme', 'anna-kiwi' ); ?></span>
			<div class="anna-kiwi-appearance__swatches" role="group" aria-label="<?php esc_attr_e( 'Colour theme', 'anna-kiwi' ); ?>">
				<?php echo anna_kiwi_swatch_buttons( anna_kiwi_default_colour_theme() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the function. ?>
			</div>
		</div>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'anna_kiwi_print_menu_overlay' );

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

	// Jetpack Boost moves scripts to the footer unless told to leave them.
	wp_print_inline_script_tag( $script, array( 'data-jetpack-boost' => 'ignore' ) );
}
add_action( 'wp_head', 'anna_kiwi_appearance_bootstrap', 1 );
