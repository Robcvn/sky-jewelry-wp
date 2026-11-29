<?php
/**
 * "Next Resource": a card for the entry chosen in the Next resource field.
 *
 * Figma: Resource Detail, the row under the article (3565:101894).
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type int|WP_Post|null $post The next education entry.
 * }
 */

$next = get_post( $args['post'] ?? null );
if ( ! $next || 'publish' !== $next->post_status ) {
	return;
}
?>

<aside class="next-resource" aria-labelledby="next-resource-title">
	<a class="next-resource__media" href="<?php echo esc_url( get_permalink( $next ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo get_the_post_thumbnail( $next, 'medium_large', array( 'class' => 'next-resource__image', 'alt' => '' ) ); ?>
	</a>
	<div class="next-resource__caption">
		<p class="next-resource__eyebrow"><?php esc_html_e( 'Next Resource', 'sky-jewelry' ); ?></p>
		<h2 class="next-resource__title" id="next-resource-title"><?php echo esc_html( get_the_title( $next ) ); ?></h2>
		<p class="next-resource__excerpt"><?php echo esc_html( get_the_excerpt( $next ) ); ?></p>
		<a class="text-button" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
			<?php esc_html_e( 'Read Now', 'sky-jewelry' ); ?>
			<span class="screen-reader-text"><?php echo esc_html( ': ' . get_the_title( $next ) ); ?></span>
			<?php sky_icon( 'chevron-right' ); ?>
		</a>
	</div>
</aside>
