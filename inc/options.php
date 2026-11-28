<?php
/**
 * The Site settings page.
 *
 * The page itself is registered here. Its fields are a field group in
 * acf-json/ whose location rule is "Options Page is equal to Site Settings".
 *
 * @package Sky_Jewelry
 */

/**
 * Register the Site settings options page.
 */
function sky_register_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Site Settings', 'sky-jewelry' ),
			'menu_title' => __( 'Site Settings', 'sky-jewelry' ),
			'menu_slug'  => 'sky-site-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 61,
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'sky_register_options_page' );
