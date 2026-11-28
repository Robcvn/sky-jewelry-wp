<?php
/**
 * Small helpers used by the templates.
 *
 * @package Sky_Jewelry
 */

/**
 * Print an SVG icon from assets/icons/.
 *
 * The icon files ship with the theme. They are still run through wp_kses()
 * with an SVG allowlist, so output stays escaped like everything else.
 *
 * @param string $name  File name without .svg, e.g. 'chevron-down'.
 * @param string $class Optional extra class for the <svg>.
 */
function sky_icon( $name, $class = '' ) {
	$file = get_template_directory() . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $file ) ) {
		return;
	}

	$svg = file_get_contents( $file );

	// Hide decorative icons from screen readers and add the theme's class.
	$classes = trim( 'icon icon-' . $name . ' ' . $class );
	$svg     = preg_replace( '/<svg\b/', '<svg class="' . esc_attr( $classes ) . '" aria-hidden="true" focusable="false"', $svg, 1 );

	echo wp_kses( $svg, sky_svg_allowed_tags() );
}

/**
 * The SVG elements and attributes the icon files use.
 *
 * @return array
 */
function sky_svg_allowed_tags() {
	$shape = array(
		'd'               => true,
		'fill'            => true,
		'fill-rule'       => true,
		'clip-rule'       => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'cx'              => true,
		'cy'              => true,
		'r'               => true,
		'rx'              => true,
		'ry'              => true,
		'x'               => true,
		'y'               => true,
		'x1'              => true,
		'y1'              => true,
		'x2'              => true,
		'y2'              => true,
		'width'           => true,
		'height'          => true,
		'points'          => true,
		'transform'       => true,
		'opacity'         => true,
	);

	return array(
		'svg'      => array(
			'class'       => true,
			'aria-hidden' => true,
			'focusable'   => true,
			'xmlns'       => true,
			'width'       => true,
			'height'      => true,
			'viewbox'     => true,
			'fill'        => true,
			'stroke'      => true,
		),
		'g'        => $shape,
		'path'     => $shape,
		'circle'   => $shape,
		'ellipse'  => $shape,
		'rect'     => $shape,
		'line'     => $shape,
		'polyline' => $shape,
		'polygon'  => $shape,
	);
}

/**
 * Read a field from the Site settings page.
 *
 * Wraps get_field( $name, 'option' ) so templates still work, using the
 * fallback, if Secure Custom Fields is switched off or the field is empty.
 *
 * @param string $name     Field name.
 * @param mixed  $fallback Value to use when the field is empty.
 * @return mixed
 */
function sky_option( $name, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}

	$value = get_field( $name, 'option' );
	return ( null === $value || '' === $value || false === $value ) ? $fallback : $value;
}

/**
 * Allow only <em> in a heading field, for headings with one italic word
 * such as "<em>the</em> Story Behind Sky Jewelry".
 *
 * @param string $text Heading text from a field.
 * @return string
 */
function sky_heading_html( $text ) {
	return wp_kses( $text, array( 'em' => array() ) );
}
