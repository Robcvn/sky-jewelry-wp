<?php
/**
 * Section: Hero. Full-width photo with the page title (h1) and up to two
 * large links along the bottom.
 *
 * Figma: Home Hero (desktop 3565:101358, mobile 3587:124574),
 * Our Story Hero (5110:36292).
 *
 * @package Sky_Jewelry
 */

$image   = get_sub_field( 'image' );
$eyebrow = get_sub_field( 'eyebrow' );
$text    = get_sub_field( 'text' );
$buttons = get_sub_field( 'buttons' );
?>

<section class="hero">
	<?php if ( $image ) : ?>
		<?php
		echo wp_get_attachment_image(
			$image,
			'full',
			false,
			array(
				'class'         => 'hero__image',
				'sizes'         => '100vw',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
	<?php endif; ?>

	<div class="hero__caption">
		<?php if ( $eyebrow ) : ?>
			<p class="hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<h1 class="hero__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h1>

		<?php if ( $text ) : ?>
			<p class="hero__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $buttons ) : ?>
		<div class="hero__buttons">
			<?php foreach ( $buttons as $button ) : ?>
				<?php
				$link = $button['link'];
				if ( empty( $link['url'] ) ) {
					continue;
				}
				?>
				<a class="hero__button" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo '_blank' === $link['target'] ? ' target="_blank" rel="noopener"' : ''; ?>>
					<?php sky_icon( $button['icon'] ); ?>
					<span class="hero__button-label"><?php echo esc_html( $link['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
