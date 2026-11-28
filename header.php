<?php
/**
 * Site header: top bar, header rows, mega menu and mobile menu.
 *
 * Figma: Header in every page frame (desktop 3565:101345, mobile 3587:124573),
 * Mega Menu / Education 3565:99790, Nav / Main 3587:124730.
 *
 * @package Sky_Jewelry
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'sky-jewelry' ); ?></a>

<?php get_template_part( 'template-parts/header/top-bar' ); ?>

<header class="site-header" id="site-header">
	<div class="site-header__top">
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu">
			<span class="menu-toggle__open"><?php sky_icon( 'menu' ); ?></span>
			<span class="menu-toggle__close"><?php sky_icon( 'close' ); ?></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sky-jewelry' ); ?></span>
		</button>

		<?php get_template_part( 'template-parts/header/utility-nav' ); ?>

		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" width="160" height="20" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		</a>

		<div class="site-header__actions">
			<a class="icon-button search-link" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>">
				<?php sky_icon( 'search' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'sky-jewelry' ); ?></span>
			</a>
		</div>
	</div>

	<?php get_template_part( 'template-parts/header/primary-nav' ); ?>
	<?php get_template_part( 'template-parts/header/mobile-menu' ); ?>
</header>
