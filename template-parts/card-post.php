<?php
/**
 * Card: a blog post, for the current post in the loop. Photo, "category |
 * date | read time", title, excerpt and Read More.
 *
 * Figma: Post Card (inside Home's Latest From the Blog).
 *
 * @package Sky_Jewelry
 */

$categories = get_the_category();
?>

<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-card__image', 'alt' => '' ) ); ?>
	</a>

	<div class="post-card__caption">
		<div class="post-card__head">
			<p class="meta">
				<?php if ( $categories ) : ?>
					<span class="meta__item"><?php echo esc_html( $categories[0]->name ); ?></span>
				<?php endif; ?>
				<span class="meta__item"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></span>
				<span class="meta__item"><?php echo esc_html( sky_read_time() ); ?></span>
			</p>
			<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		</div>

		<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

		<a class="text-button" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read More', 'sky-jewelry' ); ?>
			<span class="screen-reader-text"><?php echo esc_html( ': ' . get_the_title() ); ?></span>
			<?php sky_icon( 'chevron-right' ); ?>
		</a>
	</div>
</article>
