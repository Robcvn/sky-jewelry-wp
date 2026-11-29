<?php
/**
 * Section: Feature grid. Five photo cards, each one link with a title and a
 * line of link text over the photo. The first card is wide.
 *
 * Figma: Home, under Design Your Own (desktop 3565:101384, mobile 3587:124595).
 *
 * @package Sky_Jewelry
 */

$cards   = get_sub_field( 'cards' );
$heading = get_sub_field( 'heading' );
if ( ! $cards ) {
	return;
}
?>

<section class="feature-grid"<?php echo $heading ? '' : ' aria-label="' . esc_attr__( 'Features', 'sky-jewelry' ) . '"'; ?>>
	<?php if ( $heading ) : ?>
		<h2 class="screen-reader-text"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<ul class="feature-grid__list">
		<?php foreach ( $cards as $card ) : ?>
			<?php
			$link = $card['link'];
			if ( empty( $link['url'] ) ) {
				continue;
			}
			$new_tab = '_blank' === $link['target'];
			?>
			<li class="feature-grid__item">
				<a class="feature-card" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener"' : ''; ?>>
					<?php echo wp_get_attachment_image( $card['image'], 'large', false, array( 'class' => 'feature-card__image', 'sizes' => '(min-width: 64rem) 824px, 100vw', 'alt' => '' ) ); ?>
					<span class="feature-card__title"><?php echo esc_html( $card['title'] ); ?></span>
					<span class="feature-card__cta"><?php echo esc_html( $link['title'] ); ?></span>
					<?php echo $new_tab ? sky_new_tab_note() : ''; // Escaped inside sky_new_tab_note(). ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
