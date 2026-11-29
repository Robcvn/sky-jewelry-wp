<?php
/**
 * Section: Hero module. A wide photo with a light caption box rising from
 * its bottom edge.
 *
 * Figma: Home "the Engagement Collection" (desktop 3565:101390,
 * mobile 3587:124601) and "the Sky Guarantee" (3565:101485, 3587:124703).
 *
 * @package Sky_Jewelry
 */

$image   = get_sub_field( 'image' );
$eyebrow = get_sub_field( 'eyebrow' );
$text    = get_sub_field( 'text' );
?>

<section class="hero-module">
	<div class="hero-module__inner">
		<?php if ( $image ) : ?>
			<?php echo wp_get_attachment_image( $image, 'full', false, array( 'class' => 'hero-module__image', 'sizes' => '100vw' ) ); ?>
		<?php endif; ?>

		<div class="hero-module__caption">
			<?php if ( $eyebrow ) : ?>
				<p class="hero-module__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<h2 class="hero-module__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h2>

			<?php if ( $text ) : ?>
				<p class="hero-module__text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>

			<?php sky_link( get_sub_field( 'link' ), 'button button--large' ); ?>
		</div>
	</div>
</section>
