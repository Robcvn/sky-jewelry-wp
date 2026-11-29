<?php
/**
 * The featured post at the top of the blog: a large photo beside "category |
 * date | read time", the title, the excerpt and a Read More button.
 *
 * Figma: Blog List, the section under the heading (desktop 3565:101718,
 * mobile 3587:129687).
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type int $post Post ID.
 * }
 */

$lead = get_post( $args['post'] ?? 0 );
if ( ! $lead ) {
	return;
}

$categories = get_the_category( $lead->ID );
$url        = get_permalink( $lead );
?>

<article class="featured-post">
	<a class="featured-post__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo get_the_post_thumbnail( $lead, 'large', array( 'class' => 'featured-post__image', 'alt' => '' ) ); ?>
	</a>

	<div class="featured-post__caption">
		<p class="meta">
			<?php if ( $categories ) : ?>
				<span class="meta__item"><?php echo esc_html( $categories[0]->name ); ?></span>
			<?php endif; ?>
			<span class="meta__item"><time datetime="<?php echo esc_attr( get_the_date( 'c', $lead ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $lead ) ); ?></time></span>
			<span class="meta__item"><?php echo esc_html( sky_read_time( $lead ) ); ?></span>
		</p>
		<h2 class="featured-post__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $lead ) ); ?></a></h2>
		<p class="featured-post__excerpt"><?php echo esc_html( get_the_excerpt( $lead ) ); ?></p>
		<a class="button button--large" href="<?php echo esc_url( $url ); ?>">
			<?php esc_html_e( 'Read More', 'sky-jewelry' ); ?>
			<span class="screen-reader-text"><?php echo esc_html( ': ' . get_the_title( $lead ) ); ?></span>
		</a>
	</div>
</article>
