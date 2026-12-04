<?php
/**
 * Title: Footer identity
 * Slug: anna-kiwi/footer-identity
 * Categories: anna-kiwi
 * Description: Portrait arch with a tagline tag, and the site title with a full stop.
 * Inserter: no
 *
 * @package anna-kiwi
 */

?>
<!-- wp:group {"metadata":{"name":"Footer identity"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"140px","aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-arch"} -->
<figure class="wp-block-image size-full is-resized is-style-arch"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/anna-portrait.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Anna McPhee, smiling, in a navy top', 'anna-kiwi' ); ?>" style="aspect-ratio:4/5;object-fit:cover;width:140px"/><figcaption class="wp-element-caption"><?php esc_html_e( 'ENGINEER, WRITER, AND SYSTEMS THINKER', 'anna-kiwi' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"Footer name"},"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:site-title {"level":0,"className":"is-style-full-stop","style":{"typography":{"lineHeight":"0.9"}},"fontSize":"xl","fontFamily":"display"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
