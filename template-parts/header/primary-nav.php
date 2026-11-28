<?php
/**
 * Desktop category row and the Education mega menu.
 *
 * Built from the 'primary' menu:
 * - a top-level item with no children is a plain link (the five topic links);
 * - a top-level item with children (Education) opens a mega menu. Its children
 *   are the column headings and its grandchildren the links in each column.
 *
 * Figma: Header main nav row, Mega Menu / Education 3565:99790.
 *
 * @package Sky_Jewelry
 */

$items = sky_get_menu_items( 'primary' );
if ( ! $items ) {
	return;
}
?>
<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Main', 'sky-jewelry' ); ?>">
	<ul class="primary-nav__list">
		<?php foreach ( sky_menu_children( $items, 0 ) as $item ) : ?>
			<?php
			$columns    = sky_menu_children( $items, $item->ID );
			$is_current = sky_menu_item_is_current( $item );
			?>
			<?php if ( $columns ) : ?>
				<?php $panel_id = 'mega-menu-' . $item->ID; ?>
				<li class="primary-nav__item has-mega<?php echo $is_current ? ' is-current' : ''; ?>">
					<button class="primary-nav__link" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
						<?php echo esc_html( $item->title ); ?>
					</button>

					<div class="mega-menu" id="<?php echo esc_attr( $panel_id ); ?>">
						<div class="mega-menu__columns">
							<?php foreach ( $columns as $column ) : ?>
								<div class="mega-menu__column">
									<p class="mega-menu__heading"><?php echo esc_html( $column->title ); ?></p>
									<ul class="mega-menu__links">
										<?php foreach ( sky_menu_children( $items, $column->ID ) as $link ) : ?>
											<li><a class="mega-menu__link" href="<?php echo esc_url( $link->url ); ?>"><?php echo esc_html( $link->title ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endforeach; ?>

							<?php get_template_part( 'template-parts/header/menu-blog', null, array( 'class' => 'mega-menu__column mega-menu__column--blog' ) ); ?>
						</div>

						<a class="mega-menu__all text-button" href="<?php echo esc_url( $item->url ); ?>">
							<?php
							/* translators: %s: menu item title, e.g. Education */
							echo esc_html( sprintf( __( 'All %s', 'sky-jewelry' ), $item->title ) );
							?>
							<?php sky_icon( 'chevron-right' ); ?>
						</a>
					</div>
				</li>
			<?php else : ?>
				<li class="primary-nav__item<?php echo $is_current ? ' is-current' : ''; ?>">
					<a class="primary-nav__link" href="<?php echo esc_url( $item->url ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $item->title ); ?>
					</a>
				</li>
			<?php endif; ?>
		<?php endforeach; ?>
	</ul>
</nav>
