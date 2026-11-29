<?php
/**
 * Support section: Icon cards (Support Offerings, Additional Services).
 * Heading, intro and a grid of cards, three across on desktop.
 *
 * Figma: Sky Guarantee 3565:101969 and 3565:101980 (mobile 3587:129975, 3587:129986).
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

	<?php get_template_part( 'template-parts/support/card-list', null, array( 'cards' => get_sub_field( 'cards' ), 'columns' => 3 ) ); ?>
</section>
