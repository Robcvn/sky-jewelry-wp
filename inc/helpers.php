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
		'd'                 => true,
		'fill'              => true,
		'fill-rule'         => true,
		'clip-rule'         => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'cx'                => true,
		'cy'                => true,
		'r'                 => true,
		'rx'                => true,
		'ry'                => true,
		'x'                 => true,
		'y'                 => true,
		'x1'                => true,
		'y1'                => true,
		'x2'                => true,
		'y2'                => true,
		'width'             => true,
		'height'            => true,
		'points'            => true,
		'transform'         => true,
		'opacity'           => true,
		'stroke-opacity'    => true,
		'stroke-miterlimit' => true,
		'id'                => true,
		'mask'              => true,
		'clip-path'         => true,
	);

	return array(
		// Some icons draw an inside stroke with a <mask>, or clip to their box.
		'defs'     => array(),
		'mask'     => array( 'id' => true, 'fill' => true ),
		'clippath' => array( 'id' => true ),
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

/**
 * Print a link from an SCF Link field (an array with url, title and target).
 *
 * @param array|null $link  Link field value.
 * @param string     $class CSS classes for the <a>.
 */
function sky_link( $link, $class = 'button' ) {
	if ( empty( $link['url'] ) ) {
		return;
	}

	$new_tab = ! empty( $link['target'] ) && '_blank' === $link['target'];
	printf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
		esc_attr( $class ),
		esc_url( $link['url'] ),
		$new_tab ? ' target="_blank" rel="noopener"' : '',
		esc_html( $link['title'] ),
		$new_tab ? sky_new_tab_note() : ''
	);
}

/**
 * Screen-reader text for a link that opens in a new tab, so the change of
 * window doesn't come as a surprise.
 *
 * @return string HTML.
 */
function sky_new_tab_note() {
	return '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'sky-jewelry' ) . '</span>';
}

/**
 * Reading time for a post, worked out from its word count at 200 words a minute.
 *
 * @param int|WP_Post|null $post Post, or the current post.
 * @return string e.g. "5 Min Read".
 */
function sky_read_time( $post = null ) {
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	$minutes = max( 1, (int) round( $words / 200 ) );

	/* translators: %d: minutes */
	return sprintf( _n( '%d Min Read', '%d Min Read', $minutes, 'sky-jewelry' ), $minutes );
}

/**
 * The top-level topic of an education entry (Diamonds, Engagement Rings, ...).
 *
 * An entry has a topic and a subtopic. This returns the topic: the term
 * with no parent, or the parent of the first subtopic.
 *
 * @param int|WP_Post|null $post Education entry, or the current post.
 * @return WP_Term|null
 */
function sky_education_topic( $post = null ) {
	$terms = get_the_terms( $post, 'sky_education_topic' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}

	foreach ( $terms as $term ) {
		if ( 0 === $term->parent ) {
			return $term;
		}
	}

	$parent = get_term( $terms[0]->parent, 'sky_education_topic' );
	return $parent instanceof WP_Term ? $parent : null;
}

/**
 * The sections of a post, for its section list: every level 2 Heading block
 * that has an HTML anchor (Block settings > Advanced > HTML anchor).
 *
 * The link text is the block's name, if one was set (List View > Rename),
 * so a long heading can have a short label; otherwise the heading text.
 *
 * @param int|WP_Post|null $post Post, or the current post.
 * @return array[] Each [ 'id' => anchor, 'label' => link text ].
 */
function sky_content_sections( $post = null ) {
	$sections = array();

	foreach ( parse_blocks( get_post_field( 'post_content', $post ) ) as $block ) {
		$attrs = $block['attrs'];
		if ( 'core/heading' !== $block['blockName'] || empty( $attrs['anchor'] ) || ( $attrs['level'] ?? 2 ) !== 2 ) {
			continue;
		}

		$label      = $attrs['metadata']['name'] ?? wp_strip_all_tags( $block['innerHTML'] );
		$sections[] = array(
			'id'    => $attrs['anchor'],
			'label' => trim( $label ),
		);
	}

	return $sections;
}
