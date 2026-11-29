<?php
/**
 * One blog post: back link, category, title, date and read time, a wide
 * photo, the body, then "You Should Also Read".
 *
 * Figma: Post Detail (desktop 3565:102017, mobile 3587:130026). Best Sellers
 * and the product buttons on photos are left out because this build has no shop.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$categories = get_the_category();
		$posts_page = (int) get_option( 'page_for_posts' );
		?>

		<article <?php post_class( 'post-article' ); ?>>
			<header class="post-article__header">
				<a class="text-button" href="<?php echo esc_url( $posts_page ? get_permalink( $posts_page ) : home_url( '/' ) ); ?>">
					<?php sky_icon( 'arrow-right', 'icon-flip' ); ?>
					<?php esc_html_e( 'All Posts', 'sky-jewelry' ); ?>
				</a>

				<div class="post-article__caption">
					<?php if ( $categories ) : ?>
						<a class="post-article__category" href="<?php echo esc_url( add_query_arg( 'topic', $categories[0]->slug, get_permalink( $posts_page ) ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
					<?php endif; ?>
					<h1 class="post-article__title"><?php the_title(); ?></h1>
					<p class="meta post-article__meta">
						<span class="meta__item"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></span>
						<span class="meta__item"><?php echo esc_html( sky_read_time() ); ?></span>
					</p>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="post-article__image">
					<?php the_post_thumbnail( 'full', array( 'sizes' => '(min-width: 64rem) 1034px, 100vw' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content post-article__body">
				<?php the_content(); ?>
			</div>
		</article>

		<?php get_template_part( 'template-parts/related-posts' ); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
