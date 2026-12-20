<?php
/**
 * ShelterKit theme functions.
 *
 * Ipsum does the layout and typography. This child theme fits it to a
 * shelter's site: colors from the shelter's Brand color, a header with
 * buttons to the adoptable pets and the donation page, a footer with the
 * shelter's contact details, and page navigation.
 *
 * Everything the ShelterKit plugins provide is optional. Without a plugin, or
 * with its setting empty, the piece it feeds is left out: no Donate button
 * without a donation page, no contact details without Shelter Details.
 *
 * The patterns decide what to show each time they are rendered, in the
 * editors too, so a change to a setting shows up on the next page load. Once
 * staff edit a template part in the Site Editor, WordPress keeps their copy
 * and the pattern no longer runs for that part.
 *
 * @package ShelterKit_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ipsum's Base color, which text has to stand out against.
 */
const SHELTERKIT_THEME_BASE = '#fcfcfc';

/**
 * Enqueues this theme's stylesheet after Ipsum's.
 *
 * Ipsum enqueues only its own stylesheet, by its parent theme path. Inlined
 * like Ipsum's, so it adds no render-blocking request.
 *
 * @return void
 */
function shelterkit_theme_enqueue_styles() {
	wp_enqueue_style(
		'shelterkit-theme-style',
		get_stylesheet_uri(),
		array( 'ipsum-style' ),
		wp_get_theme()->get( 'Version' )
	);
	wp_style_add_data( 'shelterkit-theme-style', 'path', get_stylesheet_directory() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'shelterkit_theme_enqueue_styles' );

/**
 * Returns one of the shelter's details from Settings > Shelter Details, or an
 * empty string when it is blank or no ShelterKit plugin is active.
 *
 * @param string $key The detail: name, phone, email, tax_id, brand_color and
 *                    the other keys ShelterKit_Profile knows.
 * @return string The detail.
 */
function shelterkit_theme_detail( $key ) {
	if ( ! class_exists( 'ShelterKit_Profile' ) || ! is_callable( array( 'ShelterKit_Profile', 'get' ) ) ) {
		return '';
	}
	return trim( (string) ShelterKit_Profile::get( $key ) );
}

/**
 * Whether a ShelterKit plugin provides the Shelter Details block bindings.
 *
 * @return bool True when the bindings can be used.
 */
function shelterkit_theme_has_details() {
	return function_exists( 'get_block_bindings_source' ) && null !== get_block_bindings_source( 'shelterkit/profile' );
}

/**
 * Whether a Shelter Details field is filled in and its block binding usable.
 *
 * @param string $key The binding key: name, address, phone, email, tax_id.
 *                    The address counts as filled in with a street or a town.
 * @return bool True when a block bound to it would show something.
 */
function shelterkit_theme_has_detail( $key ) {
	if ( ! shelterkit_theme_has_details() ) {
		return false;
	}
	if ( 'address' === $key ) {
		return '' !== shelterkit_theme_detail( 'street_address' ) . shelterkit_theme_detail( 'locality' );
	}
	return '' !== shelterkit_theme_detail( $key );
}

/**
 * Returns the addresses the header and the overlay link to, each empty when
 * the plugin behind it is off or not set up.
 *
 * @return array{pets: string, donate: string} The addresses.
 */
function shelterkit_theme_destinations() {
	$pets = post_type_exists( 'vcps_pet' ) ? get_post_type_archive_link( 'vcps_pet' ) : '';

	// ShelterKit Donations' Donation Page setting. Its helper returns an empty
	// string when no page is chosen, rather than guessing at /donate/.
	$donate_helper = 'Starter_Shelter\Helpers\get_donation_page_url';
	$donate        = function_exists( $donate_helper ) ? (string) call_user_func( $donate_helper ) : '';

	$links = array(
		'pets'   => $pets ? (string) $pets : '',
		'donate' => $donate,
	);

	/**
	 * Filters where the header's and the overlay's buttons link to.
	 *
	 * A site can point them elsewhere, such as to a donation page that
	 * ShelterKit Donations does not know about. An empty address leaves its
	 * button out.
	 *
	 * @param array{pets: string, donate: string} $links The addresses.
	 */
	$links = (array) apply_filters( 'shelterkit_theme_destinations', $links );

	return array(
		'pets'   => (string) ( $links['pets'] ?? '' ),
		'donate' => (string) ( $links['donate'] ?? '' ),
	);
}

/**
 * Returns the ID of the saved menu with the given slug, or 0.
 *
 * The patterns name menus by slug rather than ID, because a menu's ID differs
 * between copies of a site. A menu titled "Primary" in the Site Editor gets
 * the slug primary. Without a menu, the Navigation block shows the newest
 * saved menu, or a list of the site's pages when there is none.
 *
 * @param string $slug The menu's slug: primary or footer.
 * @return int The menu's post ID, or 0 when there is none.
 */
function shelterkit_theme_menu_id( $slug ) {
	$menus = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
			'fields'         => 'ids',
		)
	);
	return $menus ? (int) $menus[0] : 0;
}

/**
 * Normalizes a hex color to #rrggbb, or returns '' for anything else.
 *
 * @param string $color The color.
 * @return string The color, lower case, six digits, or ''.
 */
function shelterkit_theme_hex( $color ) {
	$color = strtolower( trim( (string) $color ) );
	if ( preg_match( '/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $color, $digits ) ) {
		$color = '#' . $digits[1] . $digits[1] . $digits[2] . $digits[2] . $digits[3] . $digits[3];
	}
	return preg_match( '/^#[0-9a-f]{6}$/', $color ) ? $color : '';
}

/**
 * Returns a color's relative luminance, as WCAG defines it.
 *
 * @param string $hex A #rrggbb color.
 * @return float The luminance, from 0 for black to 1 for white.
 */
function shelterkit_theme_luminance( $hex ) {
	$linear = array();
	foreach ( str_split( substr( $hex, 1 ), 2 ) as $channel ) {
		$value    = hexdec( $channel ) / 255;
		$linear[] = $value <= 0.04045 ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
	}
	return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
}

/**
 * Returns the WCAG contrast ratio of two colors.
 *
 * @param string $first  A #rrggbb color.
 * @param string $second A #rrggbb color.
 * @return float The ratio, from 1 to 21.
 */
function shelterkit_theme_contrast( $first, $second ) {
	$lighter = max( shelterkit_theme_luminance( $first ), shelterkit_theme_luminance( $second ) );
	$darker  = min( shelterkit_theme_luminance( $first ), shelterkit_theme_luminance( $second ) );
	return ( $lighter + 0.05 ) / ( $darker + 0.05 );
}

/**
 * Returns the palette colors a Brand color sets, by slug.
 *
 * The brand color is always the accent: the Donate button and Ipsum's other
 * accents. When it is dark enough for body text (7:1 against the base, WCAG's
 * stricter level), it also becomes the ink: text, headings, borders and the
 * surface tint, as shades of it. A lighter brand color, an orange say, leaves
 * the ink black, which it could not replace. Text on the accent is the base
 * color or black, whichever reads on it.
 *
 * @param string $brand The Brand color.
 * @return array<string, string> Colors by palette slug, or nothing when the
 *                               brand color is blank or not a hex color.
 */
function shelterkit_theme_brand_palette( $brand ) {
	$brand = shelterkit_theme_hex( $brand );
	if ( '' === $brand ) {
		return array();
	}

	$ratio = shelterkit_theme_contrast( $brand, SHELTERKIT_THEME_BASE );
	$ink   = $ratio >= 7 ? $brand : '#000000';

	return array(
		'contrast'  => $ink . 'bf',
		'accent-1'  => $brand,
		'on-accent' => $ratio >= 4.5 ? SHELTERKIT_THEME_BASE : '#000000',
		'accent-3'  => $ink,
		'accent-5'  => $ink . '08',
		'accent-6'  => $ink . '33',
	);
}

/**
 * Colors the theme's palette from the shelter's Brand color.
 *
 * It changes the theme's own colors only, so a palette chosen in the Site
 * Editor's Styles still wins, and the ShelterKit blocks take the same Brand
 * color themselves.
 *
 * @param WP_Theme_JSON_Data $theme_json This theme's theme.json data, before
 *                                       Ipsum's is merged under it.
 * @return WP_Theme_JSON_Data The data, with the brand colors.
 */
function shelterkit_theme_brand_colors( $theme_json ) {
	$colors = shelterkit_theme_brand_palette( shelterkit_theme_detail( 'brand_color' ) );
	if ( ! $colors ) {
		return $theme_json;
	}

	$data    = $theme_json->get_data();
	$palette = $data['settings']['color']['palette']['theme'] ?? array();
	foreach ( $palette as $index => $entry ) {
		if ( isset( $colors[ $entry['slug'] ] ) ) {
			$palette[ $index ]['color'] = $colors[ $entry['slug'] ];
		}
	}

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array( 'color' => array( 'palette' => $palette ) ),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'shelterkit_theme_brand_colors' );

/**
 * What each palette color is for, as Ipsum's design guide ability
 * (`ipsum/get-design-guide`) tells agents that build on a site.
 *
 * Ipsum defines this function only if a child theme has not, and a child
 * theme's functions.php loads first, so this one replaces Ipsum's. Ipsum's
 * descriptions are kept where they still hold. The accent's changes, because
 * here it is the shelter's Brand color, and Text on Accent is this theme's
 * own color. A new palette color needs its description here.
 *
 * @return array<string, string> Descriptions, keyed by palette slug.
 */
function ipsum_get_color_roles() { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Replaces Ipsum's pluggable function, so it keeps Ipsum's name.
	return array(
		'base'      => __( 'The page background.', 'shelterkit-theme' ),
		'contrast'  => __( 'Body text, headings, links and buttons, on Base. It is translucent, and takes the Brand color when that is dark, so on any other background use Strong Contrast.', 'shelterkit-theme' ),
		'accent-1'  => __( 'The shelter\'s Brand color. Change it in Settings > Shelter Details rather than here: the ShelterKit plugins\' blocks use it too. It fills the header\'s Donate button. Keep it for the main action on a page, such as donating or meeting the pets, and for small highlights, with Text on Accent on it.', 'shelterkit-theme' ),
		'on-accent' => __( 'Text and icons on Accent: white or black, whichever reads better on the Brand color.', 'shelterkit-theme' ),
		'accent-3'  => __( 'The strongest contrast with the background, not an accent: hover states, and the background of inverted sections such as the phone menu, with Base for the text. It is the Brand color when that is dark.', 'shelterkit-theme' ),
		'accent-5'  => __( 'A subtle, translucent wash behind quotes, tags and table headers. It works on any background; keep Contrast text on it.', 'shelterkit-theme' ),
		'accent-6'  => __( 'Faint, translucent lines, such as borders, list markers and table rules. Not for text.', 'shelterkit-theme' ),
	);
}

/**
 * Returns the page whose child pages the "More in this section" list shows:
 * the current page's top ancestor, or the page itself when it is the top of
 * its section. Returns 0 where there is no section to list.
 *
 * There is none on the front page, outside pages, in a section with no other
 * published pages, and under the shop, whose child pages are the cart,
 * checkout and account screens.
 *
 * @return int The section's page ID, or 0.
 */
function shelterkit_theme_section_page_id() {
	static $section = null;
	if ( null !== $section ) {
		return $section;
	}
	$section = 0;

	if ( ! is_page() || is_front_page() ) {
		return $section;
	}

	$page      = get_queried_object();
	$ancestors = get_post_ancestors( $page );
	$top       = $ancestors ? (int) end( $ancestors ) : (int) $page->ID;

	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) === $top ) {
		return $section;
	}

	// Two are enough to tell whether any page besides the current one is there.
	$children = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_parent'    => $top,
			'posts_per_page' => 2,
			'fields'         => 'ids',
		)
	);
	if ( array_diff( array_map( 'intval', $children ), array( (int) $page->ID ) ) ) {
		$section = $top;
	}

	return $section;
}

/**
 * Points the section list's Page List block at the current section.
 *
 * The block takes a fixed parent page, so the page template's list, marked by
 * its class name, gets the current page's section here instead.
 *
 * @param array<string, mixed> $parsed_block The block being rendered.
 * @return array<string, mixed> The block, with its parent page set.
 */
function shelterkit_theme_section_pages( $parsed_block ) {
	if ( 'core/page-list' === $parsed_block['blockName']
		&& str_contains( (string) ( $parsed_block['attrs']['className'] ?? '' ), 'shelterkit-section-pages' )
	) {
		$parsed_block['attrs']['parentPageID'] = shelterkit_theme_section_page_id();
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'shelterkit_theme_section_pages' );

/**
 * Leaves out the section list, heading and all, where there is no section.
 *
 * @param string|null          $pre_render   The block's markup, if already decided.
 * @param array<string, mixed> $parsed_block The block being rendered.
 * @return string|null An empty string to skip the block, or $pre_render.
 */
function shelterkit_theme_hide_empty_section_nav( $pre_render, $parsed_block ) {
	if ( null === $pre_render
		&& 'core/group' === $parsed_block['blockName']
		&& str_contains( (string) ( $parsed_block['attrs']['className'] ?? '' ), 'shelterkit-section-nav' )
		&& 0 === shelterkit_theme_section_page_id()
	) {
		return '';
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'shelterkit_theme_hide_empty_section_nav', 10, 2 );

/**
 * Drops the front page from breadcrumb trails.
 *
 * Sites often keep their About pages under the page that is the front page,
 * whose trail would read "Home / Home / About". The first item already links
 * home.
 *
 * @param array<int, array<string, mixed>> $items The breadcrumb items.
 * @return array<int, array<string, mixed>> The items, without the front page
 *                                          after the first.
 */
function shelterkit_theme_breadcrumb_items( $items ) {
	$front_page = (int) get_option( 'page_on_front' );
	if ( ! $front_page || 'page' !== get_option( 'show_on_front' ) ) {
		return $items;
	}
	$front_url = untrailingslashit( (string) get_permalink( $front_page ) );

	$kept = array();
	foreach ( array_values( $items ) as $index => $item ) {
		if ( 0 === $index || empty( $item['url'] ) || untrailingslashit( $item['url'] ) !== $front_url ) {
			$kept[] = $item;
		}
	}
	return $kept;
}
add_filter( 'block_core_breadcrumbs_items', 'shelterkit_theme_breadcrumb_items' );
