<?php
/**
 * The Sky Jewelry Guarantee strip: eyebrow, heading and five icon blocks,
 * from Site settings (Guarantee strip tab).
 *
 * Figma: Education Center (desktop 3565:101691, mobile 3587:129646) and the
 * Blog List. The band colour follows each frame, passed in $args['tone'].
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type string $tone 'ivory' (default) or 'skin'.
 * }
 */

$items = sky_option( 'guarantee_items', array() );
if ( ! $items ) {
	return;
}

$tone    = ( $args['tone'] ?? 'ivory' ) === 'skin' ? 'skin' : 'ivory';
$eyebrow = sky_option( 'guarantee_eyebrow' );
?>

<section class="guarantee-strip guarantee-strip--<?php echo esc_attr( $tone ); ?>" aria-labelledby="guarantee-heading">
	<div class="guarantee-strip__inner">
		<div class="guarantee-strip__header">
			<?php if ( $eyebrow ) : ?>
				<p class="guarantee-strip__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h2 class="guarantee-strip__heading" id="guarantee-heading"><?php echo esc_html( sky_option( 'guarantee_heading', __( 'Sky Jewelry Guarantee', 'sky-jewelry' ) ) ); ?></h2>
		</div>

		<ul class="guarantee-strip__list">
			<?php foreach ( $items as $item ) : ?>
				<li class="guarantee-strip__item">
					<?php sky_icon( $item['guarantee_icon'] ); ?>
					<div>
						<h3 class="guarantee-strip__title"><?php echo esc_html( $item['guarantee_title'] ); ?></h3>
						<p class="guarantee-strip__text"><?php echo esc_html( $item['guarantee_text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
