<?php
/**
 * Title: Recent writing
 * Slug: anna-kiwi/recent-writing
 * Categories: anna-kiwi
 * Description: The seven newest posts as a leader list, with a link to all posts.
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Recent writing"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"is-style-full-stop","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"xl"} -->
<h2 class="wp-block-heading is-style-full-stop has-xl-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( 'Recent writing', 'anna-kiwi' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":11,"query":{"perPage":7,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"is-style-leader-list"} -->
<div class="wp-block-query is-style-leader-list"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"metadata":{"name":"Post row"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"500","lineHeight":"1.3"}},"fontSize":"m"} /-->

<!-- wp:post-terms {"term":"category","textColor":"ink-soft","fontSize":"xs"} /-->

<!-- wp:post-date {"format":"j M Y","textColor":"ink-soft","fontSize":"xs"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-buttons" style="padding-top:var(--wp--preset--spacing--20)"><!-- wp:button {"className":"is-style-text-link","metadata":{"bindings":{"text":{"source":"anna-kiwi/site-data","args":{"key":"all-posts-label"}},"url":{"source":"anna-kiwi/site-data","args":{"key":"posts-url"}}}}} -->
<div class="wp-block-button is-style-text-link"><a class="wp-block-button__link wp-element-button" href="/blog/">All posts →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
