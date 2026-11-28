<?php
/**
 * Theme setup: supports, menus and image sizes.
 *
 * @package Sky_Jewelry
 */

/**
 * Register what the theme supports and where menus can go.
 */
function sky_setup() {
	// Let WordPress print the <title> tag.
	add_theme_support( 'title-tag' );

	// Featured images on posts, pages and education entries.
	add_theme_support( 'post-thumbnails' );

	// Output valid HTML5 markup for these core features.
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	add_theme_support( 'responsive-embeds' );

	// Square thumbnail for the post cards in the Education menu (64px, at 2x).
	add_image_size( 'sky-menu-thumb', 128, 128, true );

	register_nav_menus(
		array(
			'utility'        => __( 'Header: utility links (Locations, Our Story, Support)', 'sky-jewelry' ),
			'primary'        => __( 'Header: category links and Education menu', 'sky-jewelry' ),
			'footer_info'    => __( 'Footer: Information column', 'sky-jewelry' ),
			'footer_jewelry' => __( 'Footer: Jewelry column', 'sky-jewelry' ),
		)
	);
}
add_action( 'after_setup_theme', 'sky_setup' );
