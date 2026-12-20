<?php
/**
 * Title: Header
 * Slug: shelterkit-theme/header
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1280
 * Description: The header: the logo and site name, the Primary menu, and buttons to the adoptable pets and the donation page.
 *
 * The menu is the one titled "Primary". The pets button needs ShelterKit Pets
 * and the Donate button needs a Donation Page in ShelterKit Donations; each is
 * left out without them.
 *
 * @package ShelterKit_Theme
 */

$shelterkit_links = shelterkit_theme_destinations();
$shelterkit_menu  = shelterkit_theme_menu_id( 'primary' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Wrapper', 'Name of the group wrapping the header', 'shelterkit-theme' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Header Row', 'Name of the header row group', 'shelterkit-theme' ); ?>"},"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Logo and Name', 'Name of the group holding the site logo and title', 'shelterkit-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":56} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Menu and Buttons', 'Name of the group holding the main menu and the header buttons', 'shelterkit-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {<?php echo $shelterkit_menu ? '"ref":' . (int) $shelterkit_menu . ',' : ''; ?>"overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast","fontSize":"small","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'shelterkit-theme' ); ?>"} /-->
<?php if ( $shelterkit_links['pets'] || $shelterkit_links['donate'] ) : ?>

<!-- wp:buttons {"className":"shelterkit-header-actions","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-buttons shelterkit-header-actions">
	<?php if ( $shelterkit_links['pets'] ) : ?>
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $shelterkit_links['pets'] ); ?>"><?php esc_html_e( 'Meet the pets', 'shelterkit-theme' ); ?></a></div>
<!-- /wp:button -->
	<?php endif; ?>
	<?php if ( $shelterkit_links['donate'] ) : ?>
<!-- wp:button {"backgroundColor":"accent-1","textColor":"on-accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-on-accent-color has-accent-1-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $shelterkit_links['donate'] ); ?>"><?php esc_html_e( 'Donate', 'shelterkit-theme' ); ?></a></div>
<!-- /wp:button -->
	<?php endif; ?>
</div>
<!-- /wp:buttons -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
