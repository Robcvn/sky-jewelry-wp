<?php
/**
 * Section: Design Your Own. A ring setting with a stone above it, between two
 * cards (Setting, Stone) whose buttons go to a ring builder.
 *
 * Desktop shows the cards either side of the photo; the heading is read by
 * screen readers only. Mobile shows the photo, the heading and text, and the
 * two buttons.
 *
 * Figma: Home, Design Your Own (desktop 3565:101377, mobile 3587:124594).
 *
 * @package Sky_Jewelry
 */

$cards   = get_sub_field( 'cards' );
$text    = get_sub_field( 'text' );
$diamond = get_sub_field( 'diamond_image' );
$setting = get_sub_field( 'setting_image' );
$heading = sky_heading_html( get_sub_field( 'heading' ) );
?>

<section class="dyo">
	<div class="dyo__inner">
		<div class="dyo__intro">
			<h2 class="dyo__heading"><?php echo $heading; // Escaped by sky_heading_html(). ?></h2>
			<?php if ( $text ) : ?>
				<p class="dyo__text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>

		<div class="dyo__media">
			<?php if ( $setting ) : ?>
				<?php echo wp_get_attachment_image( $setting, 'large', false, array( 'class' => 'dyo__setting', 'sizes' => '(min-width: 64rem) 372px, 180px' ) ); ?>
			<?php endif; ?>
			<?php if ( $diamond ) : ?>
				<?php echo wp_get_attachment_image( $diamond, 'medium', false, array( 'class' => 'dyo__diamond', 'sizes' => '(min-width: 64rem) 119px, 57px' ) ); ?>
			<?php endif; ?>
		</div>

		<?php foreach ( (array) $cards as $card ) : ?>
			<div class="dyo-card">
				<?php sky_icon( $card['icon'] ); ?>
				<h3 class="dyo-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
				<?php if ( $card['text'] ) : ?>
					<p class="dyo-card__text"><?php echo esc_html( $card['text'] ); ?></p>
				<?php endif; ?>
				<?php sky_link( $card['link'], 'button button--large dyo-card__button' ); ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
