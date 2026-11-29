<?php
/**
 * Section: Image and text. A square photo beside a heading, text, optional
 * label and text pairs, and up to two buttons. On mobile the photo is on top.
 *
 * Figma: Home "About Sky Jewelry" (desktop 3565:101475, mobile 3587:124693),
 * Our Story sections (5110:36308, 5110:36780).
 *
 * @package Sky_Jewelry
 */

$image   = get_sub_field( 'image' );
$text    = get_sub_field( 'text' );
$details = get_sub_field( 'details' );
$links   = get_sub_field( 'links' );

$classes = array(
	'media-text',
	'media-text--image-' . ( 'left' === get_sub_field( 'image_position' ) ? 'left' : 'right' ),
);
if ( 'large' === get_sub_field( 'text_size' ) ) {
	$classes[] = 'media-text--large';
}
?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div class="media-text__inner">
		<div class="media-text__media">
			<?php if ( $image ) : ?>
				<?php echo wp_get_attachment_image( $image, 'large', false, array( 'class' => 'media-text__image', 'sizes' => '(min-width: 64rem) 612px, 100vw' ) ); ?>
			<?php endif; ?>
		</div>

		<div class="media-text__caption">
			<div class="media-text__intro<?php echo $details ? ' media-text__intro--ruled' : ''; ?>">
				<h2 class="media-text__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( $text ) : ?>
					<p class="media-text__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $details ) : ?>
				<dl class="media-text__details">
					<?php foreach ( $details as $detail ) : ?>
						<div class="media-text__detail">
							<dt class="media-text__label"><?php echo esc_html( $detail['label'] ); ?></dt>
							<dd class="media-text__text"><?php echo esc_html( $detail['text'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $links ) : ?>
				<div class="media-text__buttons">
					<?php foreach ( $links as $row ) : ?>
						<?php sky_link( $row['link'], 'button button--large' ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
