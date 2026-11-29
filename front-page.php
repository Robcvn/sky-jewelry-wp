<?php
/**
 * Home: the page set as the front page (Settings > Reading), built from sections.
 *
 * Figma: Home (desktop 3565:101343, mobile 3587:124551).
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/sections' );
	}
	?>
</main>

<?php
get_footer();
