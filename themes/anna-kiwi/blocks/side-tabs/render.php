<?php
/**
 * Side tabs block.
 *
 * Prints nothing when the Side tabs menu has no items with a link, except
 * a short note in the editor.
 *
 * @package anna-kiwi
 */

$anna_kiwi_tabs = anna_kiwi_side_tab_items();

if ( ! $anna_kiwi_tabs['items'] ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p ' . get_block_wrapper_attributes() . '>' . esc_html__( 'Side tabs: assign a menu to the Side tabs location in Appearance → Menus. Items that link to # are hidden until they have a page.', 'anna-kiwi' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Wrapper attributes are escaped by core.
	}
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'aria-label' => $anna_kiwi_tabs['label'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<?php echo anna_kiwi_side_tab_links( 'anna-kiwi-tab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the function. ?>
</nav>
