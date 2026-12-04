<?php
/**
 * Appearance toggle block.
 *
 * The buttons need JavaScript, so the stylesheet hides them until the head
 * script has set data-mode on <html>.
 *
 * @package anna-kiwi
 */

$GLOBALS['anna_kiwi_menu_overlay'] = true;
$anna_kiwi_default                 = anna_kiwi_default_colour_theme();
?>
<div <?php echo get_block_wrapper_attributes( array( 'data-default-theme' => $anna_kiwi_default ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="anna-kiwi-appearance__swatches" role="group" aria-label="<?php esc_attr_e( 'Colour theme', 'anna-kiwi' ); ?>">
		<?php echo anna_kiwi_swatch_buttons( $anna_kiwi_default ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the function. ?>
	</div>
	<button type="button" class="anna-kiwi-appearance__mode" data-mode-toggle aria-label="<?php esc_attr_e( 'Switch to night mode', 'anna-kiwi' ); ?>" data-label-day="<?php esc_attr_e( 'Switch to day mode', 'anna-kiwi' ); ?>" data-label-night="<?php esc_attr_e( 'Switch to night mode', 'anna-kiwi' ); ?>">
		<svg class="anna-kiwi-appearance__moon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg>
		<svg class="anna-kiwi-appearance__sun" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>
	</button>
	<button type="button" class="anna-kiwi-appearance__menu-button" aria-haspopup="dialog" aria-expanded="false" aria-controls="anna-kiwi-menu" data-menu-open><?php esc_html_e( 'Menu', 'anna-kiwi' ); ?></button>
</div>
