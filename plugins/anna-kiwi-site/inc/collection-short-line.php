<?php
/**
 * A short line for each category, shown on the theme's collection cards.
 *
 * The anna-kiwi theme falls back to the first sentence of the category
 * description when this is empty.
 *
 * @package anna-kiwi-site
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the term meta, so the REST API and the editor can read it.
 */
function anna_kiwi_site_register_short_line() {
	register_term_meta(
		'category',
		'anna_kiwi_short_line',
		array(
			'type'              => 'string',
			'description'       => __( 'One short line for the collection card.', 'anna-kiwi-site' ),
			'single'            => true,
			'sanitize_callback' => 'sanitize_text_field',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'anna_kiwi_site_register_short_line' );

/**
 * Print the field on the Add Category screen.
 */
function anna_kiwi_site_short_line_add_field() {
	wp_nonce_field( 'anna_kiwi_short_line', 'anna_kiwi_short_line_nonce' );
	?>
	<div class="form-field">
		<label for="anna-kiwi-short-line"><?php esc_html_e( 'Short line', 'anna-kiwi-site' ); ?></label>
		<input type="text" id="anna-kiwi-short-line" name="anna_kiwi_short_line" value="" maxlength="140" />
		<p><?php esc_html_e( 'Shown on the collection card. Leave empty to use the first sentence of the description.', 'anna-kiwi-site' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'anna_kiwi_site_short_line_add_field' );

/**
 * Print the field on the Edit Category screen.
 *
 * @param WP_Term $term Category being edited.
 */
function anna_kiwi_site_short_line_edit_field( $term ) {
	$value = get_term_meta( $term->term_id, 'anna_kiwi_short_line', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="anna-kiwi-short-line"><?php esc_html_e( 'Short line', 'anna-kiwi-site' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'anna_kiwi_short_line', 'anna_kiwi_short_line_nonce' ); ?>
			<input type="text" id="anna-kiwi-short-line" name="anna_kiwi_short_line" value="<?php echo esc_attr( $value ); ?>" maxlength="140" />
			<p class="description"><?php esc_html_e( 'Shown on the collection card. Leave empty to use the first sentence of the description.', 'anna-kiwi-site' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'anna_kiwi_site_short_line_edit_field' );

/**
 * Save the field when a category is added or edited.
 *
 * @param int $term_id Category ID.
 */
function anna_kiwi_site_save_short_line( $term_id ) {
	if ( ! isset( $_POST['anna_kiwi_short_line'], $_POST['anna_kiwi_short_line_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['anna_kiwi_short_line_nonce'] ) ), 'anna_kiwi_short_line' ) || ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}

	$line = sanitize_text_field( wp_unslash( $_POST['anna_kiwi_short_line'] ) );
	if ( '' === $line ) {
		delete_term_meta( $term_id, 'anna_kiwi_short_line' );
	} else {
		update_term_meta( $term_id, 'anna_kiwi_short_line', $line );
	}
}
add_action( 'created_category', 'anna_kiwi_site_save_short_line' );
add_action( 'edited_category', 'anna_kiwi_site_save_short_line' );
