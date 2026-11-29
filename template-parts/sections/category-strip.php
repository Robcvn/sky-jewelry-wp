<?php
/**
 * Section: Category strip. A full-width row of square photo tiles, each a
 * link with its label on a small frosted pill. Scrolls sideways on mobile.
 *
 * Figma: Home, under the hero (desktop 3565:101371, mobile 3587:124586).
 *
 * @package Sky_Jewelry
 */

$tiles   = get_sub_field( 'tiles' );
$heading = get_sub_field( 'heading' );
if ( ! $tiles ) {
	return;
}
?>

<section class="category-strip"<?php echo $heading ? '' : ' aria-label="' . esc_attr__( 'Categories', 'sky-jewelry' ) . '"'; ?>>
	<?php if ( $heading ) : ?>
		<h2 class="screen-reader-text"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<ul class="category-strip__list">
		<?php foreach ( $tiles as $tile ) : ?>
			<?php
			$link = $tile['link'];
			if ( empty( $link['url'] ) ) {
				continue;
			}
			$new_tab = '_blank' === $link['target'];
			?>
			<li>
				<a class="category-tile" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener"' : ''; ?>>
					<?php echo wp_get_attachment_image( $tile['image'], 'medium_large', false, array( 'class' => 'category-tile__image', 'sizes' => '(min-width: 64rem) 20vw, 260px', 'alt' => '' ) ); ?>
					<span class="category-tile__label"><?php echo esc_html( $link['title'] ); ?></span>
					<?php echo $new_tab ? sky_new_tab_note() : ''; // Escaped inside sky_new_tab_note(). ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
