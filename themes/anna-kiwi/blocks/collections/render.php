<?php
/**
 * Collections block: one card per child category of Blog.
 *
 * @package anna-kiwi
 *
 * @var array $attributes Block attributes.
 */

$anna_kiwi_parent = get_term_by( 'slug', sanitize_title( $attributes['parent'] ), 'category' );
if ( ! $anna_kiwi_parent ) {
	return;
}

$anna_kiwi_terms = get_terms(
	array(
		'taxonomy'   => 'category',
		'parent'     => $anna_kiwi_parent->term_id,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	)
);
if ( is_wp_error( $anna_kiwi_terms ) || ! $anna_kiwi_terms ) {
	return;
}

$anna_kiwi_id = wp_unique_id( 'anna-kiwi-collections-' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'aria-labelledby' => $anna_kiwi_id . '-title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="anna-kiwi-collections__head">
		<h2 class="anna-kiwi-collections__title" id="<?php echo esc_attr( $anna_kiwi_id . '-title' ); ?>"><?php esc_html_e( 'Collections', 'anna-kiwi' ); ?></h2>
		<div class="anna-kiwi-collections__pagers">
			<button type="button" class="anna-kiwi-collections__pager" aria-controls="<?php echo esc_attr( $anna_kiwi_id ); ?>" aria-label="<?php esc_attr_e( 'Previous collections', 'anna-kiwi' ); ?>" data-rail-prev disabled>&larr;</button>
			<button type="button" class="anna-kiwi-collections__pager" aria-controls="<?php echo esc_attr( $anna_kiwi_id ); ?>" aria-label="<?php esc_attr_e( 'More collections', 'anna-kiwi' ); ?>" data-rail-next>&rarr;</button>
		</div>
	</div>
	<ul class="anna-kiwi-collections__rail" id="<?php echo esc_attr( $anna_kiwi_id ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'Collections', 'anna-kiwi' ); ?>" data-rail>
		<?php foreach ( $anna_kiwi_terms as $anna_kiwi_index => $anna_kiwi_term ) : ?>
			<li class="anna-kiwi-collections__item">
				<a class="anna-kiwi-collections__card" href="<?php echo esc_url( get_term_link( $anna_kiwi_term ) ); ?>">
					<span class="anna-kiwi-collections__meta">
						<span>
							<?php
							/* translators: %s: collection number with a leading zero, such as 01. */
							echo esc_html( sprintf( __( 'Collection %s', 'anna-kiwi' ), str_pad( (string) ( $anna_kiwi_index + 1 ), 2, '0', STR_PAD_LEFT ) ) );
							?>
						</span>
						<span>
							<?php
							/* translators: %s: number of posts. */
							echo esc_html( sprintf( _n( '%s post', '%s posts', $anna_kiwi_term->count, 'anna-kiwi' ), number_format_i18n( $anna_kiwi_term->count ) ) );
							?>
						</span>
					</span>
					<span class="anna-kiwi-collections__body">
						<span class="anna-kiwi-collections__name"><?php echo esc_html( $anna_kiwi_term->name ); ?></span>
						<span class="anna-kiwi-collections__foot">
							<span class="anna-kiwi-collections__line"><?php echo esc_html( anna_kiwi_collection_line( $anna_kiwi_term ) ); ?></span>
							<span class="anna-kiwi-collections__arrow" aria-hidden="true">&rarr;</span>
						</span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
