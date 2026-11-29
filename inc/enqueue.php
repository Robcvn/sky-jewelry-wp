<?php
/**
 * Styles and scripts.
 *
 * @package Sky_Jewelry
 */

/**
 * Version a theme file by its last-modified time, so browsers fetch it again after each change.
 *
 * @param string $path Path inside the theme, e.g. 'assets/css/main.css'.
 * @return string|false
 */
function sky_asset_version( $path ) {
	$file = get_template_directory() . '/' . $path;
	return file_exists( $file ) ? (string) filemtime( $file ) : false;
}

/**
 * Load the fonts, the compiled stylesheet and the theme scripts.
 */
function sky_enqueue_assets() {
	// Body font IvyEpic, from the same Adobe Fonts kit the Sky demo uses.
	// The kit only serves domains added to it in Adobe Fonts.
	wp_enqueue_style( 'sky-adobe-fonts', 'https://use.typekit.net/xcs1hir.css', array(), null );

	wp_enqueue_style( 'sky-main', get_template_directory_uri() . '/assets/css/main.css', array( 'sky-adobe-fonts' ), sky_asset_version( 'assets/css/main.css' ) );
	wp_add_inline_style( 'sky-main', sky_heading_font_faces() );

	wp_enqueue_script(
		'sky-menu',
		get_template_directory_uri() . '/assets/js/menu.js',
		array(),
		sky_asset_version( 'assets/js/menu.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// Registered only: template-parts/archive-toolbar.php enqueues it where there's a toolbar.
	wp_register_script(
		'sky-filters',
		get_template_directory_uri() . '/assets/js/filters.js',
		array(),
		sky_asset_version( 'assets/js/filters.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// Registered only: template-parts/section-nav.php enqueues it where there's a section list.
	wp_register_script(
		'sky-section-nav',
		get_template_directory_uri() . '/assets/js/section-nav.js',
		array(),
		sky_asset_version( 'assets/js/section-nav.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// Registered only: template-parts/accordion.php enqueues it on pages that have an accordion.
	wp_register_script(
		'sky-accordion',
		get_template_directory_uri() . '/assets/js/accordion.js',
		array(),
		sky_asset_version( 'assets/js/accordion.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'sky_enqueue_assets' );

/**
 * Connect to the Adobe Fonts server early, since the body text waits for it.
 *
 * @param array  $urls          URLs to print for this relation type.
 * @param string $relation_type The relation type, e.g. 'preconnect'.
 * @return array
 */
function sky_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://use.typekit.net',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sky_resource_hints', 10, 2 );

/**
 * @font-face rules for BD Megalona, the heading font, for the files that exist.
 *
 * The font is licensed, so its .woff2 files are not in Git: they're copied
 * into assets/fonts/ on each machine. A rule is only printed when its file is
 * there, so browsers never request a missing file. Until then, headings use
 * the fallback fonts in $font-heading (assets/scss/_variables.scss).
 *
 * @return string CSS for wp_add_inline_style().
 */
function sky_heading_font_faces() {
	$faces = array(
		'BDMegalona-Thin'             => array( 100, 'normal' ),
		'BDMegalona-ExtraLight'       => array( 200, 'normal' ),
		'BDMegalona-UltraLight'       => array( 250, 'normal' ),
		'BDMegalona-Light'            => array( 300, 'normal' ),
		'BDMegalona-ThinItalic'       => array( 100, 'italic' ),
		'BDMegalona-ExtraLightItalic' => array( 200, 'italic' ),
		'BDMegalona-LightItalic'      => array( 300, 'italic' ),
	);

	$css = '';
	foreach ( $faces as $file => $face ) {
		$path = 'assets/fonts/' . $file . '.woff2';
		if ( ! file_exists( get_template_directory() . '/' . $path ) ) {
			continue;
		}
		$css .= sprintf(
			"@font-face{font-family:'BD Megalona';src:url('%s') format('woff2');font-weight:%d;font-style:%s;font-display:swap}
",
			esc_url( get_template_directory_uri() . '/' . $path ),
			$face[0],
			$face[1]
		);
	}

	return $css;
}
