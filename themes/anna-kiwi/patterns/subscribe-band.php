<?php
/**
 * Title: Subscribe band
 * Slug: anna-kiwi/subscribe-band
 * Categories: anna-kiwi
 * Description: A band in the theme colour with a heading and the email subscribe form.
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Subscribe band"},"backgroundColor":"band","textColor":"ink","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-ink-color has-band-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"l"} -->
<h2 class="wp-block-heading has-l-font-size"><?php esc_html_e( 'New posts by email, now and then', 'anna-kiwi' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:jetpack/subscriptions {"subscribePlaceholder":"Enter your email","buttonText":"Subscribe","showSubscribersTotal":false,"buttonOnNewLine":false,"borderRadius":0,"borderWeight":1,"padding":12,"spacing":16,"fontSize":"s","buttonBackgroundColor":"ink","textColor":"white","emailFieldBackgroundColor":"white","borderColor":"ink"} /--></div>
<!-- /wp:group -->
