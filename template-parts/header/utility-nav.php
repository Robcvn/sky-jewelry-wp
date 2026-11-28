<?php
/**
 * Desktop utility links: Locations, Our Story, Support.
 *
 * Built from the 'utility' menu. The item with the CSS class
 * "js-contact-toggle" becomes a button that opens the contact dropdown.
 *
 * @package Sky_Jewelry
 */

$items = sky_get_menu_items( 'utility' );
if ( ! $items ) {
	return;
}
?>
<nav class="utility-nav" aria-label="<?php esc_attr_e( 'Utility', 'sky-jewelry' ); ?>">
	<ul class="utility-nav__list">
		<?php foreach ( sky_menu_children( $items, 0 ) as $item ) : ?>
			<li class="utility-nav__item">
				<?php if ( sky_menu_item_has_class( $item, 'js-contact-toggle' ) ) : ?>
					<button class="utility-nav__link" type="button" aria-expanded="false" aria-controls="contact-dropdown" data-contact-toggle>
						<?php echo esc_html( $item->title ); ?>
					</button>
					<?php get_template_part( 'template-parts/header/contact-dropdown' ); ?>
				<?php else : ?>
					<a class="utility-nav__link" href="<?php echo esc_url( $item->url ); ?>"<?php echo sky_menu_item_is_current( $item ) ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $item->title ); ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
