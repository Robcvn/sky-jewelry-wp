<?php
/**
 * Support section: FAQ list. Heading, intro and the shared accordion.
 *
 * Figma: Sky FAQs, 3565:101988 (mobile 3587:129994).
 *
 * @package Sky_Jewelry
 */

$intro = get_sub_field( 'intro' );
?>

<section class="support-section" id="<?php echo esc_attr( sanitize_title( get_sub_field( 'anchor' ) ) ); ?>">
	<div class="support-section__intro">
		<h2 class="support-section__heading"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
		<?php if ( $intro ) : ?>
			<p class="support-section__text"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</div>

	<?php get_template_part( 'template-parts/accordion', null, array( 'items' => get_sub_field( 'items' ) ) ); ?>
</section>
