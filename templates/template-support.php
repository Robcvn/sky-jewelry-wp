<?php
/**
 * Template Name: Support
 *
 * The Sky Guarantee page: hero, section list, contact, support offerings,
 * FAQs and the Education block. Until those sections are added, the page
 * shows its title and content.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<div class="container page-plain">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
