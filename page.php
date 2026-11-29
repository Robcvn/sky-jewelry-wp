<?php
/**
 * A page. Pages built from sections (such as Our Story) print their sections;
 * pages without sections (such as the legal pages) print their title and content.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<?php if ( function_exists( 'have_rows' ) && have_rows( 'sections' ) ) : ?>
			<?php get_template_part( 'template-parts/sections' ); ?>
		<?php else : ?>
			<article <?php post_class( 'container page-plain' ); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endif; ?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
