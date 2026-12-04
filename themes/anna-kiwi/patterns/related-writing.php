<?php
/**
 * Title: Related writing
 * Slug: anna-kiwi/related-writing
 * Categories: anna-kiwi
 * Description: Three posts that share a tag with this one, leaving out the previous and next posts.
 * Post Types: post
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Related writing"},"align":"wide","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"is-style-full-stop","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"l"} -->
<h2 class="wp-block-heading is-style-full-stop has-l-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( 'Related writing', 'anna-kiwi' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"namespace":"anna-kiwi/related-writing","className":"is-style-leader-list"} -->
<div class="wp-block-query is-style-leader-list"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"metadata":{"name":"Post row"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"500","lineHeight":"1.3"}},"fontSize":"m"} /-->

<!-- wp:post-terms {"term":"category","textColor":"ink-soft","fontSize":"xs"} /-->

<!-- wp:post-date {"format":"j M Y","textColor":"ink-soft","fontSize":"xs"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
