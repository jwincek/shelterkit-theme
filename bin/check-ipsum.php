<?php
/**
 * Checks that this theme still fits a given copy of Ipsum, its parent.
 *
 * Run from the theme's folder:
 *
 *     php bin/check-ipsum.php /path/to/ipsum
 *
 * CI runs it against the newest Ipsum on WordPress.org, so a change in an
 * Ipsum release that would break this theme fails the build before shelters
 * get that release. It checks three things:
 *
 * 1. None of the style variations WordPress would offer under this theme
 *    sets a color palette. The colors come from the shelter's Brand color,
 *    and picking an Ipsum palette would replace it. Each Ipsum palette is
 *    hidden by a file of the same name in styles/colors/. It reproduces
 *    core's rules (WP_Theme_JSON_Resolver::get_style_variations()): a child
 *    file hides any parent file with the same file name, and a file with
 *    `blockTypes` is not offered as a style variation.
 * 2. Every color, spacing, font size and font family preset that this
 *    theme's files use is defined, by Ipsum's theme.json or this theme's.
 *    Ipsum turns WordPress's default presets off, so nothing else defines
 *    them.
 * 3. The Ipsum code this theme relies on is still there: the `ipsum-style`
 *    handle its stylesheet loads after, and `ipsum_get_color_roles()` as a
 *    function a child theme can replace.
 *
 * A command-line tool for development, not part of the theme.
 *
 * @package ShelterKit_Theme
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$shelterkit_theme_dir = dirname( __DIR__ );
$shelterkit_ipsum_dir = rtrim( $argv[1] ?? '', '/' );

if ( '' === $shelterkit_ipsum_dir || ! is_file( $shelterkit_ipsum_dir . '/theme.json' ) ) {
	fwrite( STDERR, "Usage: php bin/check-ipsum.php /path/to/ipsum\n" );
	exit( 2 );
}

$shelterkit_failures = array();
$shelterkit_notes    = array();

/**
 * Decodes a JSON file into an array, or null when it isn't a JSON object.
 *
 * @param string $path The file.
 * @return array<mixed>|null The data.
 */
function shelterkit_theme_read_json( $path ) {
	$data = json_decode( (string) file_get_contents( $path ), true );
	return is_array( $data ) ? $data : null;
}

/**
 * Lists the JSON files under a theme's styles folder, keyed by path.
 *
 * @param string $dir The theme's folder.
 * @return string[] Paths.
 */
function shelterkit_theme_style_files( $dir ) {
	$files = array();
	if ( ! is_dir( $dir . '/styles' ) ) {
		return $files;
	}
	$iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir . '/styles', FilesystemIterator::SKIP_DOTS ) );
	foreach ( $iterator as $file ) {
		if ( 'json' === $file->getExtension() ) {
			$files[] = $file->getPathname();
		}
	}
	sort( $files );
	return $files;
}

// 1. Style variations.
$shelterkit_ipsum_version = '';
if ( preg_match( '/^\s*Version:\s*(\S+)/mi', (string) file_get_contents( $shelterkit_ipsum_dir . '/style.css' ), $shelterkit_match ) ) {
	$shelterkit_ipsum_version = $shelterkit_match[1];
}
$shelterkit_child_files  = shelterkit_theme_style_files( $shelterkit_theme_dir );
$shelterkit_parent_files = shelterkit_theme_style_files( $shelterkit_ipsum_dir );
$shelterkit_child_names  = array_map( 'basename', $shelterkit_child_files );
$shelterkit_parent_names = array_map( 'basename', $shelterkit_parent_files );

$shelterkit_offered = $shelterkit_child_files;
foreach ( $shelterkit_parent_files as $shelterkit_path ) {
	if ( ! in_array( basename( $shelterkit_path ), $shelterkit_child_names, true ) ) {
		$shelterkit_offered[] = $shelterkit_path;
	}
}

$shelterkit_variation_count = 0;
foreach ( $shelterkit_offered as $shelterkit_path ) {
	$shelterkit_data  = shelterkit_theme_read_json( $shelterkit_path );
	$shelterkit_label = str_replace( array( $shelterkit_theme_dir . '/', $shelterkit_ipsum_dir . '/' ), array( 'shelterkit-theme/', 'ipsum/' ), $shelterkit_path );
	if ( null === $shelterkit_data ) {
		$shelterkit_failures[] = "$shelterkit_label is not a JSON object, so WordPress would offer it as an empty style variation.";
		continue;
	}
	if ( isset( $shelterkit_data['blockTypes'] ) ) {
		continue;
	}
	++$shelterkit_variation_count;
	if ( isset( $shelterkit_data['settings']['color']['palette'] ) ) {
		$shelterkit_failures[] = "$shelterkit_label sets a color palette, which would replace the Brand color. If it is Ipsum's, hide it with a file of the same name in styles/colors/, like the others there.";
	}
}

foreach ( $shelterkit_child_files as $shelterkit_path ) {
	$shelterkit_name = basename( $shelterkit_path );
	if ( false !== strpos( $shelterkit_path, '/styles/colors/' ) && ! in_array( $shelterkit_name, $shelterkit_parent_names, true ) ) {
		$shelterkit_notes[] = "styles/colors/$shelterkit_name hides nothing: this Ipsum has no file of that name.";
	}
}

// 2. Presets.
$shelterkit_defined = array(
	'color'       => array(),
	'spacing'     => array(),
	'font-size'   => array(),
	'font-family' => array(),
);
foreach ( array( $shelterkit_ipsum_dir, $shelterkit_theme_dir ) as $shelterkit_dir ) {
	$shelterkit_settings = shelterkit_theme_read_json( $shelterkit_dir . '/theme.json' )['settings'] ?? array();
	$shelterkit_lists    = array(
		'color'       => $shelterkit_settings['color']['palette'] ?? array(),
		'spacing'     => $shelterkit_settings['spacing']['spacingSizes'] ?? array(),
		'font-size'   => $shelterkit_settings['typography']['fontSizes'] ?? array(),
		'font-family' => $shelterkit_settings['typography']['fontFamilies'] ?? array(),
	);
	foreach ( $shelterkit_lists as $shelterkit_type => $shelterkit_presets ) {
		foreach ( $shelterkit_presets as $shelterkit_preset ) {
			if ( isset( $shelterkit_preset['slug'] ) ) {
				$shelterkit_defined[ $shelterkit_type ][] = (string) $shelterkit_preset['slug'];
			}
		}
	}
}

$shelterkit_patterns = array(
	'color'       => array(
		'/var:preset\|color\|([a-z0-9-]+)/',
		'/--wp--preset--color--([a-z0-9-]+)/',
		'/"(?:backgroundColor|textColor|borderColor|overlayColor)"\s*:\s*"([a-z0-9-]+)"/',
		'/\bhas-([a-z0-9-]+?)-(?:background-color|border-color|color)\b/',
	),
	'spacing'     => array(
		'/var:preset\|spacing\|([a-z0-9-]+)/',
		'/--wp--preset--spacing--([a-z0-9-]+)/',
	),
	'font-size'   => array(
		'/var:preset\|font-size\|([a-z0-9-]+)/',
		'/--wp--preset--font-size--([a-z0-9-]+)/',
		'/"fontSize"\s*:\s*"([a-z0-9-]+)"/',
		'/\bhas-([a-z0-9-]+?)-font-size\b/',
	),
	'font-family' => array(
		'/var:preset\|font-family\|([a-z0-9-]+)/',
		'/--wp--preset--font-family--([a-z0-9-]+)/',
		'/"fontFamily"\s*:\s*"([a-z0-9-]+)"/',
		'/\bhas-([a-z0-9-]+?)-font-family\b/',
	),
);
// Class names that look like presets but are core's own flags.
$shelterkit_not_presets = array( 'text', 'link', 'background', 'border', 'custom' );

$shelterkit_sources    = array_merge(
	glob( $shelterkit_theme_dir . '/patterns/*.php' ),
	glob( $shelterkit_theme_dir . '/parts/*.html' ),
	glob( $shelterkit_theme_dir . '/templates/*.html' ),
	array( $shelterkit_theme_dir . '/style.css', $shelterkit_theme_dir . '/theme.json' )
);
$shelterkit_used_count = 0;
foreach ( $shelterkit_patterns as $shelterkit_type => $shelterkit_regexes ) {
	$shelterkit_used = array();
	foreach ( $shelterkit_sources as $shelterkit_file ) {
		$shelterkit_text = (string) file_get_contents( $shelterkit_file );
		foreach ( $shelterkit_regexes as $shelterkit_regex ) {
			preg_match_all( $shelterkit_regex, $shelterkit_text, $shelterkit_found );
			foreach ( $shelterkit_found[1] as $shelterkit_slug ) {
				if ( ! in_array( $shelterkit_slug, $shelterkit_not_presets, true ) ) {
					$shelterkit_used[ $shelterkit_slug ][] = basename( $shelterkit_file );
				}
			}
		}
	}
	$shelterkit_used_count += count( $shelterkit_used );
	foreach ( $shelterkit_used as $shelterkit_slug => $shelterkit_files ) {
		if ( ! in_array( (string) $shelterkit_slug, $shelterkit_defined[ $shelterkit_type ], true ) ) {
			$shelterkit_failures[] = sprintf( 'The %s preset "%s" is used in %s, but neither theme.json defines it.', $shelterkit_type, $shelterkit_slug, implode( ', ', array_unique( $shelterkit_files ) ) );
		}
	}
}

// 3. Ipsum code.
$shelterkit_ipsum_php = '';
foreach ( array_merge( array( $shelterkit_ipsum_dir . '/functions.php' ), glob( $shelterkit_ipsum_dir . '/inc/*.php' ) ) as $shelterkit_file ) {
	$shelterkit_ipsum_php .= (string) file_get_contents( $shelterkit_file );
}
if ( ! preg_match( "/wp_(?:register|enqueue)_style\(\s*'ipsum-style'/", $shelterkit_ipsum_php ) && ! preg_match( "/'ipsum-style',/", $shelterkit_ipsum_php ) ) {
	$shelterkit_failures[] = "Ipsum no longer registers the 'ipsum-style' handle, which functions.php loads this theme's stylesheet after.";
}
if ( false === strpos( $shelterkit_ipsum_php, "function_exists( 'ipsum_get_color_roles' )" ) ) {
	$shelterkit_failures[] = 'Ipsum no longer lets a child theme replace ipsum_get_color_roles(), so the color descriptions in functions.php may clash with its own.';
}

// Report.
fwrite( STDOUT, sprintf( "Ipsum %s: %d style variations offered, %d presets in use.\n", '' !== $shelterkit_ipsum_version ? $shelterkit_ipsum_version : '(no version)', $shelterkit_variation_count, $shelterkit_used_count ) );
foreach ( $shelterkit_notes as $shelterkit_note ) {
	fwrite( STDOUT, "Note: $shelterkit_note\n" );
}
foreach ( $shelterkit_failures as $shelterkit_failure ) {
	fwrite( STDERR, "Failed: $shelterkit_failure\n" );
}
if ( $shelterkit_failures ) {
	exit( 1 );
}
fwrite( STDOUT, "OK: this theme fits this Ipsum.\n" );
