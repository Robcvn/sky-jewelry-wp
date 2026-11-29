<?php
/**
 * The list of an article's sections: a sticky column beside the article on
 * desktop, and a floating "jump menu" button on mobile that opens the same
 * list. assets/js/section-nav.js marks the section being read and runs the
 * mobile button.
 *
 * Figma: the side list in Resource Detail (3565:101789) and the mobile
 * dropdown in 4142:57639. The Support page uses it too.
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type string $label    Heading over the list, e.g. "The 4Cs".
 *     @type array  $sections Each [ 'id' => anchor, 'label' => link text ].
 * }
 */

$label    = $args['label'] ?? '';
$sections = $args['sections'] ?? array();
if ( ! $sections ) {
	return;
}

wp_enqueue_script( 'sky-section-nav' );

$list_id = wp_unique_id( 'section-nav-' );
?>

<nav class="section-nav" aria-label="<?php echo esc_attr( $label ? $label : __( 'On this page', 'sky-jewelry' ) ); ?>" data-section-nav>
	<div class="section-nav__panel" id="<?php echo esc_attr( $list_id ); ?>">
		<?php if ( $label ) : ?>
			<p class="section-nav__label"><?php echo esc_html( $label ); ?></p>
		<?php endif; ?>
		<ul class="section-nav__list">
			<?php foreach ( $sections as $section ) : ?>
				<li>
					<a class="section-nav__link" href="#<?php echo esc_attr( $section['id'] ); ?>"><?php echo esc_html( $section['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php // Mobile only: opens the list above. Its text follows the section being read. ?>
	<button class="section-nav__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $list_id ); ?>">
		<span class="section-nav__current" data-prefix="<?php echo esc_attr( $label ); ?>">
			<?php echo esc_html( ( $label ? $label . ': ' : '' ) . $sections[0]['label'] ); ?>
		</span>
		<?php sky_icon( 'chevron-up' ); ?>
	</button>
</nav>
