<?php
/**
 * Card: the current post in the loop. Photo, then "category | date | read
 * time" for a blog post, or a topic badge for an education entry, then the
 * title, excerpt and Read More.
 *
 * Figma: Post Card (Home's Latest From the Blog, the Blog List, and the
 * Education Center grid, where it shows a badge instead of the meta line).
 *
 * @package Sky_Jewelry
 */

$is_entry   = 'sky_education' === get_post_type();
$topic      = $is_entry ? sky_education_topic() : null;
$categories = $is_entry ? array() : get_the_category();
?>

<article <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-card__image', 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card__caption">
		<div class="post-card__head">
			<?php if ( $is_entry ) : ?>
				<?php if ( $topic ) : ?>
					<p class="badge"><?php echo esc_html( $topic->name ); ?></p>
				<?php endif; ?>
			<?php elseif ( 'post' === get_post_type() ) : ?>
				<p class="meta">
					<?php if ( $categories ) : ?>
						<span class="meta__item"><?php echo esc_html( $categories[0]->name ); ?></span>
					<?php endif; ?>
					<span class="meta__item"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></span>
					<span class="meta__item"><?php echo esc_html( sky_read_time() ); ?></span>
				</p>
			<?php endif; ?>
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
