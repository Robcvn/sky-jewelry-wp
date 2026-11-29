<?php
/**
 * The Flexible Content loop: prints each section of the current page.
 *
 * Each layout has its own template part, named after the layout with
 * hyphens: the layout "hero_module" prints template-parts/sections/hero-module.php.
 * Inside those files, get_sub_field() reads the current section's fields.
 *
 * @package Sky_Jewelry
 */

if ( ! function_exists( 'have_rows' ) ) {
	return;
}

while ( have_rows( 'sections' ) ) {
	the_row();
	get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
}
