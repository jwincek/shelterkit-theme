# AGENTS.md

How coding agents should work on the ShelterKit theme. It is a child of
Ipsum, so Ipsum's AGENTS.md and DESIGN.md apply here too. They are in Ipsum's
folder (`../ipsum/` when both themes are installed). This file covers only
what ShelterKit changes and what is easy to get wrong. README.md says what the
theme does and how a site is set up.

## What the theme is for

The theme is for any animal shelter or rescue, so two rules come before all
others:

- **Nothing about a particular shelter goes in the theme:** no name, address,
  phone, color, menu or page ID. The theme reads them from settings:
  - Shelter Details, the ShelterKit plugins' shared profile, gives the name,
    address, phone, email and Brand color;
  - ShelterKit Donations gives the Donation Page;
  - saved menus titled **Primary** and **Footer** give the menus.

  Anything one site needs beyond these belongs in that site's own plugin or
  in its Site Editor edits.
- **It works with any mix of ShelterKit plugins, or none.** Before showing a
  piece, check for what it needs, with `shelterkit_theme_has_detail()`,
  `shelterkit_theme_destinations()` or `shelterkit_theme_menu_id()`, and leave
  the piece out when that is missing. Never print an empty button, an empty
  heading or placeholder text.

## Key files

- `functions.php` - All of the theme's PHP: the Brand color palette, the
  helpers that read Shelter Details, where the buttons link to, menus by
  slug, the "More in this section" list, breadcrumbs, and the color
  descriptions for Ipsum's design guide ability.
- `patterns/*.php` - The header, footer, phone menu and the two page
  templates. As in Ipsum, `parts/*.html` and `templates/*.html` are one-line
  delegates: edit the pattern they name.
- `theme.json` - The whole palette, including `on-accent`, and the
  breadcrumbs' type style.
- `style.css` - The theme header, and the CSS that `theme.json` can't
  express. Each group of rules has a comment saying why it exists.

## Decisions

- **Patterns are PHP that runs every time they render,** on the front end and
  in the editors. They read the settings then, so a changed setting shows on
  the next page load. Once staff edit a template part in the Site Editor,
  WordPress keeps their copy and the pattern no longer runs for that part.
- **Raise `Version` in `style.css` when you add a pattern file.** WordPress
  caches each theme's list of pattern files until the version changes, so a
  new pattern renders blank until then. Editing an existing pattern doesn't
  need it.
- **The Brand color is applied in PHP,** by `shelterkit_theme_brand_colors()`
  on `wp_theme_json_data_theme`.
  - That filter sees only this theme's `theme.json`, before Ipsum's is merged
    under it. So `theme.json` must define every palette color, and the filter
    replaces the palette whole.
  - `accent-1` is always the Brand color, and `on-accent` is the text on it.
  - Use the palette slugs, never a hex value.
- **Menus are found by slug,** `primary` and `footer`, through
  `shelterkit_theme_menu_id()`, and the pattern prints the ID as the
  Navigation block's `ref`. IDs differ between copies of a site, and without
  a `ref` core falls back to the newest menu.
- **Agents on a live site learn the colors from Ipsum's design guide
  ability** (`ipsum/get-design-guide`). This theme replaces Ipsum's
  `ipsum_get_color_roles()` in `functions.php`, because here the accent is
  the Brand color. A new palette color needs its description there.
- **Block markup:**
  - Ipsum's rule against reformatting it applies.
  - Every pattern must pass the block editor's validation, so staff never see
    "invalid content".
  - Markup inside a PHP condition must be valid whichever way the condition
    goes.
- The text domain is `shelterkit-theme`, and functions and filters start with
  `shelterkit_theme_`.

## Checking a change

There is no CI yet, so check by hand:

- **Coding standards:** the `phpcs` command in README.md.
- **Without the plugins:** render the pages with the ShelterKit plugins off,
  for example with wp-cli's `--skip-plugins`. Every piece the plugins feed
  should drop out cleanly, with no errors.
- **Block validation:** in the block editor, run each pattern's output through
  `wp.blocks.parse()` and check that every block, inner blocks included, has
  `isValid` set and none is `core/missing`.
- **Phones:** no page should scroll sideways at 390 pixels wide.

## Markdown

This repository's Markdown is hard-wrapped at about 78 columns, except table
rows. That differs from Ipsum, whose Markdown is soft-wrapped.
