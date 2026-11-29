<?php
/**
 * Page not found. There's no Figma frame for this page; it uses the
 * existing heading, text and button styles.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<div class="not-found">
		<p class="not-found__eyebrow"><?php esc_html_e( 'Error 404', 'sky-jewelry' ); ?></p>
		<h1 class="not-found__heading"><?php esc_html_e( 'Page not found', 'sky-jewelry' ); ?></h1>
		<p class="not-found__text"><?php esc_html_e( 'The page you were looking for has moved or no longer exists. Try a search, or start again from the home page.', 'sky-jewelry' ); ?></p>
		<?php get_search_form(); ?>
		<a class="button button--large" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'sky-jewelry' ); ?></a>
	</div>
</main>

<?php
get_footer();
