<?php
/**
 * Card: an education entry. "large" shows the photo, topic, title, excerpt
 * and a Read More button; "small" is one link with a square photo, topic
 * and title.
 *
 * Figma: Resource Card, LG and SM (inside Home's Education Center).
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type int|WP_Post $post Education entry.
 *     @type string      $size 'large' or 'small' (default).
 * }
 */

$entry = get_post( $args['post'] ?? null );
if ( ! $entry ) {
	return;
}

$size  = $args['size'] ?? 'small';
$topic = sky_education_topic( $entry );
$url   = get_permalink( $entry );
$title = get_the_title( $entry );
?>

<?php if ( 'large' === $size ) : ?>

	<article class="resource-card resource-card--large">
		<a class="resource-card__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo get_the_post_thumbnail( $entry, 'large', array( 'class' => 'resource-card__image', 'alt' => '' ) ); ?>
		</a>
		<div class="resource-card__caption">
			<?php if ( $topic ) : ?>
				<p class="resource-card__topic"><?php echo esc_html( $topic->name ); ?></p>
			<?php endif; ?>
			<h3 class="resource-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			<p class="resource-card__excerpt"><?php echo esc_html( get_the_excerpt( $entry ) ); ?></p>
			<a class="button" href="<?php echo esc_url( $url ); ?>">
				<?php esc_html_e( 'Read More', 'sky-jewelry' ); ?>
				<span class="screen-reader-text"><?php echo esc_html( ': ' . $title ); ?></span>
			</a>
		</div>
	</article>

<?php else : ?>

	<a class="resource-card resource-card--small" href="<?php echo esc_url( $url ); ?>">
		<span class="resource-card__media">
			<?php echo get_the_post_thumbnail( $entry, 'medium', array( 'class' => 'resource-card__image', 'alt' => '' ) ); ?>
		</span>
		<span class="resource-card__caption">
			<?php if ( $topic ) : ?>
				<span class="resource-card__topic"><?php echo esc_html( $topic->name ); ?></span>
			<?php endif; ?>
			<span class="resource-card__title"><?php echo esc_html( $title ); ?></span>
		</span>
		<span class="resource-card__arrow"><?php sky_icon( 'chevron-right-gold' ); ?></span>
	</a>

<?php endif; ?>
