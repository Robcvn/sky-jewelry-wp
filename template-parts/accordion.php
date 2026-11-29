<?php
/**
 * Accordion of questions and answers. All items start closed.
 *
 * Each question is a <button aria-expanded> inside a heading; it shows or
 * hides its answer panel. assets/js/accordion.js does the toggling, and is
 * enqueued here so it only loads on pages that have an accordion.
 *
 * Figma: Accordion Item (inside Home's FAQs). Shared with the Support page.
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type array $items Rows with 'question' (text) and 'answer' (HTML from a WYSIWYG field).
 * }
 */

$items = $args['items'] ?? array();
if ( ! $items ) {
	return;
}

wp_enqueue_script( 'sky-accordion' );
?>

<div class="accordion">
	<?php foreach ( $items as $item ) : ?>
		<?php $id = wp_unique_id( 'accordion-' ); ?>
		<div class="accordion__item">
			<h3 class="accordion__heading">
				<button class="accordion__button" type="button" id="<?php echo esc_attr( $id ); ?>-button" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-panel">
					<span class="accordion__question"><?php echo esc_html( $item['question'] ); ?></span>
					<?php sky_icon( 'chevron-down' ); ?>
				</button>
			</h3>
			<div class="accordion__panel" id="<?php echo esc_attr( $id ); ?>-panel" role="region" aria-labelledby="<?php echo esc_attr( $id ); ?>-button" hidden>
				<?php echo wp_kses_post( $item['answer'] ); ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
