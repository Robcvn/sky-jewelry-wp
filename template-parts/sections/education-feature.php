<?php
/**
 * Section: Education feature. One large education entry card and up to
 * four small ones, under a heading with a button.
 *
 * Used as a page section (fields read with get_sub_field()), and by
 * other templates, which pass the same values in $args instead. The
 * Education Center passes 'variant' => 'centered': a larger centred
 * heading and no button (Figma 7117:90744).
 *
 * Figma: Home Education Center (desktop 3565:101430, mobile 3587:124642).
 *
 * @package Sky_Jewelry
 */

if ( ! empty( $args ) ) {
	$heading = $args['heading'] ?? '';
	$text    = $args['text'] ?? '';
	$link    = $args['link'] ?? null;
	$entries = $args['entries'] ?? array();
	$variant = $args['variant'] ?? '';
} else {
	$heading = get_sub_field( 'heading' );
	$text    = get_sub_field( 'text' );
	$link    = get_sub_field( 'link' );
	$entries = get_sub_field( 'entries' );
	$variant = '';
}

if ( empty( $entries ) ) {
	return;
}

$featured = array_shift( $entries );
?>

<section class="education-feature">
	<div class="education-feature__inner">
		<header class="section-header section-header--ruled<?php echo 'centered' === $variant ? ' section-header--centered' : ''; ?>">
			<div class="section-header__text">
				<h2 class="section-header__heading"><?php echo sky_heading_html( $heading ); ?></h2>
				<?php if ( $text ) : ?>
					<p class="section-header__intro"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
			</div>
			<?php sky_link( $link, 'button section-header__button' ); ?>
		</header>

		<div class="education-feature__grid">
			<?php get_template_part( 'template-parts/card-resource', null, array( 'post' => $featured, 'size' => 'large' ) ); ?>

			<?php if ( $entries ) : ?>
				<div class="education-feature__list">
					<?php foreach ( $entries as $entry ) : ?>
						<?php get_template_part( 'template-parts/card-resource', null, array( 'post' => $entry ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php sky_link( $link, 'button section-footer-button' ); ?>
	</div>
</section>
