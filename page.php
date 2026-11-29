<?php
/**
 * A page. Pages built from sections (such as Our Story) print their sections;
 * pages without sections (the legal pages) print their title and content in
 * the blog article style.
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
			<article <?php post_class( 'post-article' ); ?>>
				<header class="post-article__header">
					<h1 class="post-article__title"><?php the_title(); ?></h1>
					<p class="meta">
						<span class="meta__item">
							<?php
							/* translators: %s: date the page was last changed */
							printf( esc_html__( 'Last updated %s', 'sky-jewelry' ), esc_html( get_the_modified_date( 'M j, Y' ) ) );
							?>
						</span>
					</p>
				</header>
				<div class="entry-content post-article__body">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endif; ?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
