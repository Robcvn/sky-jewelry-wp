<?php
/**
 * Theme functions.
 *
 * This file only loads the files in inc/, one job per file.
 *
 * @package Sky_Jewelry
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/queries.php';
require get_template_directory() . '/inc/menus.php';
require get_template_directory() . '/inc/options.php';
require get_template_directory() . '/inc/forms.php';
