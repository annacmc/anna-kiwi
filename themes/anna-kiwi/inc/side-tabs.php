<?php
/**
 * Side tabs: a menu location, and an icon for each item.
 *
 * Anna edits the items in Appearance → Menus and picks an icon for each one.
 * The anna-kiwi/side-tabs block prints them on wide screens, and the menu
 * overlay prints the same items on phones and tablets.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the side-tabs menu location.
 */
function anna_kiwi_register_menus() {
	register_nav_menus(
		array( 'side-tabs' => __( 'Side tabs', 'anna-kiwi' ) )
	);
}
add_action( 'after_setup_theme', 'anna_kiwi_register_menus' );

/**
 * The top-level items in the side-tabs menu, with their icon.
 *
 * Items whose URL is # or empty are skipped.
 *
 * @return array{label: string, items: array<int, array{title: string, url: string, icon: string, target: string}>}
 */
function anna_kiwi_side_tab_items() {
	$locations = get_nav_menu_locations();
	$result    = array(
		'label' => __( 'Things', 'anna-kiwi' ),
		'items' => array(),
	);

	if ( empty( $locations['side-tabs'] ) ) {
		return $result;
	}

	$menu = wp_get_nav_menu_object( $locations['side-tabs'] );
	if ( ! $menu ) {
		return $result;
	}

	$result['label'] = $menu->name;

	foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue;
		}

		// A URL of # or nothing marks a feature that is not built yet. Leave
		// it out until it has a page, so no link goes nowhere.
		if ( in_array( trim( (string) $item->url ), array( '', '#' ), true ) ) {
			continue;
		}

		$result['items'][] = array(
			'title'  => $item->title,
			'url'    => $item->url,
			'icon'   => (string) get_post_meta( $item->ID, '_anna_kiwi_icon', true ),
			'target' => $item->target,
		);
	}

	return $result;
}

/**
 * Print the side-tab links.
 *
 * @param string $link_class Class for each link.
 * @return string Links, escaped.
 */
function anna_kiwi_side_tab_links( $link_class ) {
	$html = '';

	foreach ( anna_kiwi_side_tab_items()['items'] as $item ) {
		$html .= sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s<span>%5$s</span></a>',
			esc_attr( $link_class ),
			esc_url( $item['url'] ),
			'_blank' === $item['target'] ? ' target="_blank" rel="noopener"' : '',
			anna_kiwi_icon_svg( $item['icon'] ),
			esc_html( $item['title'] )
		);
	}

	return $html;
}

/**
 * Add an icon picker to each item in Appearance → Menus.
 *
 * @param int     $item_id Menu item ID.
 * @param WP_Post $item    Menu item.
 */
function anna_kiwi_menu_item_icon_field( $item_id, $item ) {
	$current = get_post_meta( $item_id, '_anna_kiwi_icon', true );
	$field   = 'anna-kiwi-icon-' . $item_id;
	?>
	<p class="field-anna-kiwi-icon description description-wide">
		<label for="<?php echo esc_attr( $field ); ?>">
			<?php esc_html_e( 'Icon (side tabs)', 'anna-kiwi' ); ?><br />
			<select id="<?php echo esc_attr( $field ); ?>" name="anna-kiwi-icon[<?php echo esc_attr( $item_id ); ?>]" class="widefat">
				<option value=""><?php esc_html_e( 'None (link icon)', 'anna-kiwi' ); ?></option>
				<?php foreach ( anna_kiwi_icons() as $slug => $icon ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $current, $slug ); ?>><?php echo esc_html( $icon['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'anna_kiwi_menu_item_icon_field', 10, 2 );

/**
 * Save the icon when a menu is saved in Appearance → Menus.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 */
function anna_kiwi_save_menu_item_icon( $menu_id, $menu_item_db_id ) {
	if ( ! isset( $_POST['anna-kiwi-icon'], $_POST['update-nav-menu-nonce'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['update-nav-menu-nonce'] ) ), 'update-nav_menu' ) ) {
		return;
	}

	$icons = wp_unslash( (array) $_POST['anna-kiwi-icon'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Checked against the icon list below.
	if ( ! isset( $icons[ $menu_item_db_id ] ) ) {
		return;
	}

	$icon = sanitize_key( $icons[ $menu_item_db_id ] );
	if ( '' !== $icon && array_key_exists( $icon, anna_kiwi_icons() ) ) {
		update_post_meta( $menu_item_db_id, '_anna_kiwi_icon', $icon );
	} else {
		delete_post_meta( $menu_item_db_id, '_anna_kiwi_icon' );
	}
}
add_action( 'wp_update_nav_menu_item', 'anna_kiwi_save_menu_item_icon', 10, 2 );
