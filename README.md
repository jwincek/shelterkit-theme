# ShelterKit theme

A WordPress theme for animal shelters and rescues, built as a child of
**Ipsum**, the WordPress 7.2 default theme. It is made to go with the
ShelterKit plugins (Pets, Donations, Events) and works without them: each
piece a plugin feeds is left out when the plugin is off or its setting is
empty.

## What it adds to Ipsum

| Part | What it shows | Where it comes from |
| --- | --- | --- |
| Colors | The accent, and the text color too when it is dark enough | **Brand color** in Settings > Shelter Details |
| Header | Logo, site name, the main menu, and "Meet the pets" and "Donate" buttons | The menu titled **Primary**; the pets list from ShelterKit Pets; the **Donation Page** set in ShelterKit Donations |
| Phone menu | The buttons and a "Call us" button, then the whole menu with every section open | The same, and the phone in Shelter Details |
| Footer | Logo, tagline, social links; the shelter's name, address, phone and email with Call, Email and Directions buttons; quick links; copyright and tax ID | Settings > General for the tagline; Shelter Details; the menu titled **Footer** |
| Pages | Breadcrumbs above the title; "More in this section" under the content | The page's parent pages |
| Pages No Title | Content the full wide width, for a home page laid out in bands | |
| Columns on pages | Blocks of columns widen past the text column, so they are not cramped | |

### How the Brand color is used

The Brand color is always the accent, which colors the Donate button. If it
is dark enough for body text, at 7:1 against the background, it also becomes
the text color, with lighter shades of it for borders and tints. A lighter
color such as orange leaves the text black. Text on the accent is white or
black, whichever reads on it. The ShelterKit blocks use the same Brand
color.

Ipsum's seven color palettes are hidden from the Site Editor's Styles,
because picking one would replace the Brand color and leave the ShelterKit
blocks in another color scheme. Colors changed by hand in Styles still win
over all of this. Ipsum's typography sets are still offered.

## Setting up a site

1. **Settings > Shelter Details:** fill in the name, address, phone and email,
   and pick a Brand color.
2. **ShelterKit Donations > Settings:** choose the Donation Page. Without it,
   the header has no Donate button.
3. **Appearance > Editor > Navigation:** make a menu titled **Primary** for the
   header, and one titled **Footer** for the footer's quick links. Without a
   Primary menu, the header shows the newest saved menu, or a list of pages.
   Without a Footer menu, the footer leaves out its links.
4. **Appearance > Editor > Patterns > Footer:** add the social links'
   addresses. Links with no address don't show.
5. **Settings > General:** the tagline shows under the logo in the footer.

Anything Shelter Details does not cover, such as opening hours or a second
location, goes into the footer through the Site Editor. WordPress then keeps
that copy of the footer, and changes to the theme's footer no longer reach it.

## For developers

- **Where the buttons link to** can be changed with the
  `shelterkit_theme_destinations` filter, which gets and returns
  `array( 'pets' => url, 'donate' => url )`. An empty address leaves its
  button out.
- **The patterns decide what to show each time they render**, in the editors
  too, so a changed setting shows on the next page load.
- **Raise `Version` in `style.css` whenever a pattern file is added.**
  WordPress caches each theme's list of pattern files until the version
  changes, so a new pattern renders blank until then.
- The menus are found by slug, not by ID, because IDs differ between copies
  of a site.

- **A new Ipsum color palette must be hidden** with a file of the same name
  in `styles/colors/`, like the seven there. AGENTS.md explains how.

Checks, from the theme's folder:

```sh
composer install
composer lint                      # coding standards and PHP 7.4
php bin/check-ipsum.php ../ipsum   # still fits this copy of Ipsum
```

CI runs these on every pull request and push to `main`, and weekly against
the newest Ipsum on WordPress.org. It also installs WordPress 7.2, the newest
Ipsum and this theme, and loads pages without the ShelterKit plugins and then
with ShelterKit Pets and Shelter Details, failing on a missing piece or any
PHP error from the theme.
