<?php
/**
 * Title: Book feature
 * Slug: anna-kiwi/book-feature
 * Categories: anna-kiwi
 * Description: The book on a dark surface: cover, tag, title, subtitle and two buttons.
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Book feature"},"className":"is-style-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-surface" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:image {"aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-book-cover"} -->
<figure class="wp-block-image size-full is-style-book-cover"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wmcr-cover.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Cover of What Machines Can’t Replace by Anna McPhee', 'anna-kiwi' ); ?>" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"Book text"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-tag"} -->
<p class="is-style-tag"><?php esc_html_e( 'MY BOOK IS OUT NOW', 'anna-kiwi' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'What Machines Can’t Replace', 'anna-kiwi' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.3"}},"fontSize":"m"} -->
<p class="has-m-font-size" style="line-height:1.3"><?php esc_html_e( 'Why AI makes us more human.', 'anna-kiwi' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|10"}}}} -->
<div class="wp-block-buttons" style="padding-top:var(--wp--preset--spacing--10)"><!-- wp:button {"backgroundColor":"band","textColor":"ink"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ink-color has-band-background-color has-text-color has-background wp-element-button" href="https://whatmachinescantreplace.com/"><?php esc_html_e( 'Read a free chapter', 'anna-kiwi' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://whatmachinescantreplace.com/"><?php esc_html_e( 'Where to buy', 'anna-kiwi' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
