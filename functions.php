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
require get_template_directory() . '/inc/options.php';
