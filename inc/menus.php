<?php
/**
 * Menu helpers for the header and footer.
 *
 * The header needs markup wp_nav_menu() can't give without a custom walker
 * (buttons that open the mega menu and the contact dropdown), so it reads the
 * menu items with wp_get_nav_menu_items() and prints them itself. The footer
 * menus are plain lists and use wp_nav_menu().
 *
 * @package Sky_Jewelry
 */

/**
 * Get all items of the menu assigned to a theme location.
 *
 * @param string $location Menu location, e.g. 'primary'.
 * @return WP_Post[] Menu items in menu order, or an empty array.
 */
function sky_get_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}

	$items = wp_get_nav_menu_items( $locations[ $location ] );
	return $items ? $items : array();
}

/**
 * Get the items whose parent is the given item. Use 0 for the top level.
 *
 * @param WP_Post[] $items     All items of one menu.
 * @param int       $parent_id The parent menu item ID.
 * @return WP_Post[]
 */
function sky_menu_children( $items, $parent_id ) {
	return array_values(
		array_filter(
			$items,
			function ( $item ) use ( $parent_id ) {
				return (int) $item->menu_item_parent === (int) $parent_id;
			}
		)
	);
}

/**
 * Does a menu item have a given CSS class (set in Appearance > Menus > CSS Classes)?
 *
 * @param WP_Post $item       Menu item.
 * @param string  $class_name Class to look for.
 * @return bool
 */
function sky_menu_item_has_class( $item, $class_name ) {
	return in_array( $class_name, (array) $item->classes, true );
}

/**
 * Is this menu item the page being viewed, or the section it belongs to?
 *
 * @param WP_Post $item Menu item.
 * @return bool
 */
function sky_menu_item_is_current( $item ) {
	global $wp;
	$current = trailingslashit( home_url( $wp->request ) );
	$url     = trailingslashit( strtok( $item->url, '#' ) );

	// Exact page, or a page inside the item's section (e.g. an entry under /education/).
	return $url === $current || ( home_url( '/' ) !== $url && str_starts_with( $current, $url ) );
}

/**
 * URL of the Support page (the Sky Guarantee page), with an optional #anchor.
 *
 * The page is chosen in Site Settings > Contact. If none is chosen, the page
 * with the slug "the-sky-guarantee" is used.
 *
 * @param string $anchor Section anchor, e.g. 'contact' or 'faqs'.
 * @return string
 */
function sky_support_url( $anchor = '' ) {
	$page = sky_option( 'support_page' );
	if ( ! $page ) {
		$page = get_page_by_path( 'the-sky-guarantee' );
	}

	$url = $page ? get_permalink( $page ) : home_url( '/the-sky-guarantee/' );
	return $anchor ? $url . '#' . $anchor : $url;
}
