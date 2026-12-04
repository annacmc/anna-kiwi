<?php
/**
 * Title: Not found
 * Slug: anna-kiwi/not-found
 * Categories: anna-kiwi
 * Description: The 404 content: tag, heading, a short line, search and three recent posts.
 * Inserter: no
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Not found"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Not found intro"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Not found header"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-tag"} -->
<p class="is-style-tag">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-full-stop","fontSize":"xl"} -->
<h1 class="wp-block-heading is-style-full-stop has-xl-font-size"><?php esc_html_e( 'Page not found', 'anna-kiwi' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.3"}},"fontSize":"m"} -->
<p class="has-m-font-size" style="line-height:1.3"><?php esc_html_e( '[The link may be old, or the page may have moved. Try a search, or start with something recent.]', 'anna-kiwi' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"Search the blog","showLabel":false,"placeholder":"Search the blog","buttonText":"Search","buttonPosition":"button-outside","buttonUseIcon":false} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Placeholder: anna-kiwi/botanical, sprig (Prompt 4)"},"className":"is-style-placeholder","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-placeholder"><!-- wp:paragraph -->
<p>Placeholder for anna-kiwi/botanical (sprig variation). Built in Prompt 4. Hidden on the site.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Recent writing"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"is-style-full-stop","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"l"} -->
<h2 class="wp-block-heading is-style-full-stop has-l-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( 'Recent writing', 'anna-kiwi' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":13,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"is-style-leader-list"} -->
<div class="wp-block-query is-style-leader-list"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"metadata":{"name":"Post row"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":0,"isLink":true,"style":{"typography":{"fontWeight":"500","lineHeight":"1.3"}},"fontSize":"m"} /-->

<!-- wp:post-terms {"term":"category","textColor":"ink-soft","fontSize":"xs"} /-->

<!-- wp:post-date {"format":"j M Y","textColor":"ink-soft","fontSize":"xs"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
