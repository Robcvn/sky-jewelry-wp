<?php
/**
 * A grid of icon cards: icon, title, text and an optional link. Used by the
 * Contact and Icon cards support sections.
 *
 * Figma: Icon Block in the Sky Guarantee frames (3565:101969, 3565:101984,
 * 3565:101952; mobile 3587:129957).
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type array $cards   Rows with icon, title, text and link (SCF Link array).
 *     @type int   $columns 2 or 3 on desktop.
 * }
 */

$cards   = $args['cards'] ?? array();
$columns = 2 === (int) ( $args['columns'] ?? 3 ) ? 2 : 3;
?>

<ul class="icon-cards icon-cards--<?php echo esc_attr( $columns ); ?>">
	<?php foreach ( $cards as $card ) : ?>
		<li class="icon-card">
			<?php sky_icon( $card['icon'] ); ?>
			<div class="icon-card__text">
				<h3 class="icon-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
				<?php if ( $card['text'] ) : ?>
					<p class="icon-card__body"><?php echo esc_html( $card['text'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $card['link']['url'] ) ) : ?>
				<a class="text-button icon-card__link" href="<?php echo esc_url( $card['link']['url'], array( 'http', 'https', 'mailto', 'tel', 'sms' ) ); ?>">
					<?php echo esc_html( $card['link']['title'] ); ?>
					<?php sky_icon( 'chevron-right' ); ?>
				</a>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
