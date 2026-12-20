<?php
/**
 * Title: Navigation Overlay
 * Slug: shelterkit-theme/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 1280
 * Description: The menu that opens from the header's menu button on phones: buttons to the adoptable pets, the donation page and the shelter's phone, then the whole Primary menu with every section open.
 *
 * Each button is left out when what it links to is missing: ShelterKit Pets,
 * a Donation Page in ShelterKit Donations, or a phone in Shelter Details.
 *
 * @package ShelterKit_Theme
 */

$shelterkit_links = shelterkit_theme_destinations();
$shelterkit_menu  = shelterkit_theme_menu_id( 'primary' );
$shelterkit_phone = shelterkit_theme_has_detail( 'phone' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Navigation Overlay', 'Name of the navigation overlay group', 'shelterkit-theme' ); ?>"},"style":{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40","top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"dimensions":{"minHeight":"100vh"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="min-height:100vh;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Action Bar', 'Name of the action bar group', 'shelterkit-theme' ); ?>"},"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Navigation Content', 'Name of the navigation content group', 'shelterkit-theme' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
<?php if ( $shelterkit_links['pets'] || $shelterkit_links['donate'] || $shelterkit_phone ) : ?>
<!-- wp:buttons {"className":"shelterkit-overlay-actions","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons shelterkit-overlay-actions">
	<?php if ( $shelterkit_links['pets'] ) : ?>
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $shelterkit_links['pets'] ); ?>"><?php esc_html_e( 'Meet the pets', 'shelterkit-theme' ); ?></a></div>
<!-- /wp:button -->
	<?php endif; ?>
	<?php if ( $shelterkit_links['donate'] ) : ?>
<!-- wp:button {"backgroundColor":"base","textColor":"accent-3","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent-3"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-3-color has-base-background-color has-text-color has-background has-link-color wp-element-button" href="<?php echo esc_url( $shelterkit_links['donate'] ); ?>"><?php esc_html_e( 'Donate', 'shelterkit-theme' ); ?></a></div>
<!-- /wp:button -->
	<?php endif; ?>
	<?php if ( $shelterkit_phone ) : ?>
<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"shelterkit/profile","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Call us', 'shelterkit-theme' ); ?></a></div>
<!-- /wp:button -->
	<?php endif; ?>
</div>
<!-- /wp:buttons -->
<?php endif; ?>

<!-- wp:navigation {<?php echo $shelterkit_menu ? '"ref":' . (int) $shelterkit_menu . ',' : ''; ?>"showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","className":"shelterkit-overlay-menu","fontSize":"large","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'shelterkit-theme' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
