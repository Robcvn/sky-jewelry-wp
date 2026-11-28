<?php
/**
 * Mobile menu, opened by the menu button below 1024px.
 *
 * Figma: Nav / Main 3587:124730 and Nav / Education 3587:125223.
 * Uses the same 'primary' and 'utility' menus as the desktop header.
 * A top-level item with children (Education) opens its own screen.
 *
 * @package Sky_Jewelry
 */

$primary = sky_get_menu_items( 'primary' );
$utility = sky_get_menu_items( 'utility' );
?>
<div class="mobile-menu" id="mobile-menu" data-close-label="<?php esc_attr_e( 'Close menu', 'sky-jewelry' ); ?>" hidden>
	<form class="mobile-menu__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="mobile-search"><?php esc_html_e( 'Search', 'sky-jewelry' ); ?></label>
		<input class="mobile-menu__search-input" id="mobile-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'sky-jewelry' ); ?>">
	</form>

	<nav class="mobile-menu__main" aria-label="<?php esc_attr_e( 'Main', 'sky-jewelry' ); ?>">
		<ul class="mobile-menu__list">
			<?php foreach ( sky_menu_children( $primary, 0 ) as $item ) : ?>
				<li>
					<?php if ( sky_menu_children( $primary, $item->ID ) ) : ?>
						<button class="mobile-menu__link" type="button" aria-expanded="false" aria-controls="mobile-sub-<?php echo esc_attr( $item->ID ); ?>" data-open-panel="mobile-sub-<?php echo esc_attr( $item->ID ); ?>">
							<?php echo esc_html( $item->title ); ?><?php sky_icon( 'chevron-right-gold' ); ?>
						</button>
					<?php else : ?>
						<a class="mobile-menu__link" href="<?php echo esc_url( $item->url ); ?>">
							<?php echo esc_html( $item->title ); ?><?php sky_icon( 'chevron-right-gold' ); ?>
						</a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<?php if ( $utility ) : ?>
		<ul class="mobile-menu__utility">
			<?php foreach ( sky_menu_children( $utility, 0 ) as $item ) : ?>
				<li>
					<a class="mobile-menu__utility-link" href="<?php echo esc_url( $item->url ); ?>">
						<?php
						// On desktop this item opens the contact dropdown; on mobile Figma calls it "Contact" and it goes to the contact section.
						echo esc_html( sky_menu_item_has_class( $item, 'js-contact-toggle' ) ? __( 'Contact', 'sky-jewelry' ) : $item->title );
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php foreach ( sky_menu_children( $primary, 0 ) as $item ) : ?>
		<?php
		$columns = sky_menu_children( $primary, $item->ID );
		if ( ! $columns ) {
			continue;
		}
		?>
		<div class="mobile-menu__sub" id="mobile-sub-<?php echo esc_attr( $item->ID ); ?>" data-sub-panel hidden>
			<button class="mobile-menu__back" type="button" data-close-panel>
				<?php sky_icon( 'chevron-left' ); ?>
				<span class="mobile-menu__back-title"><?php echo esc_html( $item->title ); ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Back to menu', 'sky-jewelry' ); ?></span>
			</button>

			<?php foreach ( $columns as $column ) : ?>
				<div class="mobile-menu__section">
					<p class="mega-menu__heading"><?php echo esc_html( $column->title ); ?></p>
					<ul class="mega-menu__links">
						<?php foreach ( sky_menu_children( $primary, $column->ID ) as $link ) : ?>
							<li><a class="mega-menu__link" href="<?php echo esc_url( $link->url ); ?>"><?php echo esc_html( $link->title ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>

			<?php get_template_part( 'template-parts/header/menu-blog', null, array( 'class' => 'mobile-menu__section mobile-menu__section--blog' ) ); ?>

			<a class="mobile-menu__all text-button" href="<?php echo esc_url( $item->url ); ?>">
				<?php
				/* translators: %s: menu item title, e.g. Education */
				echo esc_html( sprintf( __( 'All %s', 'sky-jewelry' ), $item->title ) );
				?>
				<?php sky_icon( 'chevron-right' ); ?>
			</a>
		</div>
	<?php endforeach; ?>
</div>
