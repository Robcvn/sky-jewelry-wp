<?php
/**
 * Support section: Contact. Locations with opening hours, contact cards,
 * and the "Send us a Message" Contact Form 7 form.
 *
 * Figma: the hidden desktop contact section (3565:101937) and the mobile
 * Sky Guarantee frame (3587:129907).
 *
 * @package Sky_Jewelry
 */

$locations = get_sub_field( 'locations' );
$cards     = get_sub_field( 'cards' );
$form      = get_sub_field( 'form' );
?>

<section class="support-section" id="<?php echo esc_attr( sanitize_title( get_sub_field( 'anchor' ) ) ); ?>">
	<h2 class="support-section__heading"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>

	<?php if ( $locations ) : ?>
		<div class="contact-locations">
			<h3 class="contact-locations__heading"><?php echo esc_html( get_sub_field( 'locations_heading' ) ); ?></h3>
			<div class="contact-locations__list">
				<?php foreach ( $locations as $location ) : ?>
					<div class="contact-location">
						<p class="contact-location__address"><?php echo nl2br( esc_html( $location['address'] ) ); ?></p>
						<?php if ( $location['hours'] ) : ?>
							<div>
								<p class="contact-location__label"><?php esc_html_e( 'Business Hours', 'sky-jewelry' ); ?></p>
								<p class="contact-location__hours"><?php echo nl2br( esc_html( $location['hours'] ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $cards ) : ?>
		<?php get_template_part( 'template-parts/support/card-list', null, array( 'cards' => $cards, 'columns' => 2 ) ); ?>
	<?php endif; ?>

	<?php if ( $form ) : ?>
		<div class="support-form" id="support-form">
			<h3 class="support-form__heading"><?php echo esc_html( get_sub_field( 'form_heading' ) ); ?></h3>
			<?php echo do_shortcode( '[contact-form-7 id="' . absint( $form ) . '"]' ); ?>
		</div>
	<?php endif; ?>
</section>
