<?php
/**
 * Section: Statement. A short label over one large sentence.
 *
 * Figma: Our Story "The Foundations" (5110:36333).
 *
 * @package Sky_Jewelry
 */

$eyebrow = get_sub_field( 'eyebrow' );
?>

<section class="statement">
	<div class="statement__inner">
		<?php if ( $eyebrow ) : ?>
			<h2 class="statement__eyebrow"><?php echo esc_html( $eyebrow ); ?></h2>
		<?php endif; ?>
		<p class="statement__text"><?php echo esc_html( get_sub_field( 'statement' ) ); ?></p>
	</div>
</section>
