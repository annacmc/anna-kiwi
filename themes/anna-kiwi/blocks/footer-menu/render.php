<?php
/**
 * Footer menu block: one column of footer links.
 *
 * The heading is the menu's name, so renaming the menu renames the column.
 * Prints nothing when the location has no menu or no items with a link,
 * except a short note in the editor.
 *
 * @package anna-kiwi
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

$anna_kiwi_location = isset( $attributes['location'] ) ? $attributes['location'] : 'footer-elsewhere';
$anna_kiwi_menu     = anna_kiwi_menu( $anna_kiwi_location );

if ( ! $anna_kiwi_menu['items'] ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p ' . get_block_wrapper_attributes() . '>' . esc_html__( 'Footer menu: assign a menu to this footer location in Appearance → Menus. Its name becomes the heading. Items that link to # are hidden until they have a page.', 'anna-kiwi' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Wrapper attributes are escaped by core.
	}
	return;
}

$anna_kiwi_title_id = wp_unique_id( 'anna-kiwi-footer-menu-' );
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<p class="wp-block-anna-kiwi-footer-menu__title" id="<?php echo esc_attr( $anna_kiwi_title_id ); ?>"><?php echo esc_html( $anna_kiwi_menu['label'] ); ?></p>
	<nav aria-labelledby="<?php echo esc_attr( $anna_kiwi_title_id ); ?>">
		<ul class="wp-block-anna-kiwi-footer-menu__list">
			<?php foreach ( $anna_kiwi_menu['items'] as $anna_kiwi_item ) : ?>
				<li><a class="wp-block-anna-kiwi-footer-menu__link" href="<?php echo esc_url( $anna_kiwi_item['url'] ); ?>"<?php echo $anna_kiwi_item['target'] ? ' target="' . esc_attr( $anna_kiwi_item['target'] ) . '"' : ''; ?><?php echo $anna_kiwi_item['rel'] ? ' rel="' . esc_attr( $anna_kiwi_item['rel'] ) . '"' : ''; ?>><?php echo esc_html( $anna_kiwi_item['title'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
