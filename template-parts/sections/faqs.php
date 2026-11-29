<?php
/**
 * Section: FAQs. Heading, text and a button beside an accordion of questions.
 *
 * Figma: Home "Sky Jewelry FAQs" (desktop 3565:101496, mobile 3587:124714).
 *
 * @package Sky_Jewelry
 */

$text = get_sub_field( 'text' );
?>

<section class="faqs">
	<div class="faqs__inner">
		<div class="faqs__caption">
			<h2 class="faqs__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h2>
			<?php if ( $text ) : ?>
				<p class="faqs__text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
			<?php sky_link( get_sub_field( 'link' ), 'button button--large' ); ?>
		</div>

		<?php get_template_part( 'template-parts/accordion', null, array( 'items' => get_sub_field( 'items' ) ) ); ?>
	</div>
</section>
