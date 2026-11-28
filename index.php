<?php
/**
 * Fallback template.
 *
 * WordPress uses this file only when no more specific template in the
 * hierarchy matches the request.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main" tabindex="-1">
	<div class="container page-plain">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'entry' ); ?>>
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'sky-jewelry' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
