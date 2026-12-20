<?php
/**
 * Title: Pages No Title
 * Slug: shelterkit-theme/hidden-page-no-title
 * Inserter: no
 * Description: The Pages No Title template, for landing pages such as a home page. Its content runs the full wide width, because such pages are laid out in wide bands rather than as a column of text.
 *
 * @package ShelterKit_Theme
 */

?>
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Body', 'Name of the main content area group', 'shelterkit-theme' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0"><!-- wp:post-content {"lock":{"move":false,"remove":true},"align":"wide","layout":{"type":"default"}} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->

<!-- wp:template-part {"slug":"search-bar","className":"is-style-sticky-bottom"} /-->
