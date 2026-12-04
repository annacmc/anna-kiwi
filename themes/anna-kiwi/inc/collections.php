<?php
/**
 * Helpers for the collections block.
 *
 * @package anna-kiwi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The short line on a collection card.
 *
 * Uses the "Short line" term meta when the anna-kiwi-site plugin provides
 * one, and otherwise the first sentence of the category description.
 *
 * @param WP_Term $term Category.
 * @return string Plain text, not escaped.
 */
function anna_kiwi_collection_line( $term ) {
	$line = trim( (string) get_term_meta( $term->term_id, 'anna_kiwi_short_line', true ) );
	if ( '' !== $line ) {
		return $line;
	}

	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $term->description ), ENT_QUOTES, 'UTF-8' ) ) );

	// A sentence ends at . ! or ? followed by a space and a capital letter or a quote.
	if ( preg_match( '/^.+?[.!?](?=\s+["“‘(\p{Lu}]|$)/u', $text, $match ) ) {
		return $match[0];
	}

	return $text;
}
