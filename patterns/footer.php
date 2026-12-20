<?php
/**
 * Title: Footer
 * Slug: shelterkit-theme/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport width: 1280
 * Description: The footer: the logo, tagline and social links; the shelter's name, address, phone and email with buttons to call, email and get directions; the Footer menu; and the copyright line.
 *
 * The shelter's details come from Settings > Shelter Details, through the
 * ShelterKit plugins' block bindings, and each is left out when blank. Without
 * a ShelterKit plugin the whole column is left out. The links column shows the
 * menu titled "Footer" and is left out when there is no such menu. The social
 * links show once their addresses are filled in, in the Site Editor.
 *
 * @package ShelterKit_Theme
 */

$shelterkit_details = shelterkit_theme_has_details();
$shelterkit_menu    = shelterkit_theme_menu_id( 'footer' );
$shelterkit_name    = shelterkit_theme_detail( 'name' );
$shelterkit_name    = '' !== $shelterkit_name ? $shelterkit_name : get_bloginfo( 'name' );
$shelterkit_buttons = array(
	'phone'   => __( 'Call', 'shelterkit-theme' ),
	'email'   => __( 'Email', 'shelterkit-theme' ),
	'address' => __( 'Directions', 'shelterkit-theme' ),
);
foreach ( array_keys( $shelterkit_buttons ) as $shelterkit_key ) {
	if ( ! shelterkit_theme_has_detail( $shelterkit_key ) ) {
		unset( $shelterkit_buttons[ $shelterkit_key ] );
	}
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Footer', 'Name of the footer group', 'shelterkit-theme' ); ?>"},"backgroundColor":"accent-5","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|70","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="margin-top:var(--wp--preset--spacing--70);margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:site-logo {"width":72} /-->

<!-- wp:site-tagline {"fontSize":"small"} /-->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-small-icon-size is-style-logos-only"><!-- wp:social-link {"service":"facebook"} /-->

<!-- wp:social-link {"service":"instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->
<?php if ( $shelterkit_details ) : ?>

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:heading {"metadata":{"bindings":{"content":{"source":"shelterkit/profile","args":{"key":"name"}}}},"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $shelterkit_name ); ?></h2>
<!-- /wp:heading -->
	<?php foreach ( array( 'address', 'phone', 'email' ) as $shelterkit_key ) : ?>
		<?php if ( shelterkit_theme_has_detail( $shelterkit_key ) ) : ?>

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"shelterkit/profile","args":{"key":"<?php echo esc_attr( $shelterkit_key ); ?>"}}}},"fontSize":"small"} -->
<p class="has-small-font-size"></p>
<!-- /wp:paragraph -->
		<?php endif; ?>
	<?php endforeach; ?>
	<?php if ( $shelterkit_buttons ) : ?>

<!-- wp:buttons {"className":"shelterkit-footer-actions","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons shelterkit-footer-actions">
		<?php foreach ( $shelterkit_buttons as $shelterkit_key => $shelterkit_label ) : ?>
<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"shelterkit/profile","args":{"key":"<?php echo esc_attr( $shelterkit_key ); ?>"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html( $shelterkit_label ); ?></a></div>
<!-- /wp:button -->
		<?php endforeach; ?>
</div>
<!-- /wp:buttons -->
	<?php endif; ?></div>
<!-- /wp:column -->
<?php endif; ?>
<?php if ( $shelterkit_menu ) : ?>

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Quick links', 'shelterkit-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ref":<?php echo (int) $shelterkit_menu; ?>,"overlayMenu":"never","fontSize":"small","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'Accessible name of the footer navigation', 'shelterkit-theme' ); ?>"} /--></div>
<!-- /wp:column -->
<?php endif; ?></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Legal Line', 'Name of the group holding the copyright line', 'shelterkit-theme' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<?php if ( $shelterkit_details ) : ?>
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"shelterkit/profile","args":{"key":"copyright"}}}},"fontSize":"small"} -->
<p class="has-small-font-size">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . $shelterkit_name ); ?></p>
<!-- /wp:paragraph -->
	<?php if ( shelterkit_theme_has_detail( 'tax_id' ) ) : ?>

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"shelterkit/profile","args":{"key":"tax_id_line"}}}},"fontSize":"small"} -->
<p class="has-small-font-size"></p>
<!-- /wp:paragraph -->
	<?php endif; ?>
<?php else : ?>
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . $shelterkit_name ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
