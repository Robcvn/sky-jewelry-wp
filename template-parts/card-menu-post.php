<?php
/**
 * Small post card used in the Education menu: 64px image, topic and date, title.
 *
 * Figma: Post Card (small) in Mega Menu / Education 3565:99824.
 * Uses the current post in the loop.
 *
 * @package Sky_Jewelry
 */

$categories = get_the_category();
$topic      = $categories ? $categories[0]->name : '';
?>
<a class="menu-post" href="<?php the_permalink(); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'sky-menu-thumb', array( 'class' => 'menu-post__image' ) ); ?>
	<?php else : ?>
		<span class="menu-post__image" aria-hidden="true"></span>
	<?php endif; ?>
	<span class="menu-post__caption">
		<span class="meta">
			<?php if ( $topic ) : ?>
				<span class="meta__item"><?php echo esc_html( $topic ); ?></span>
			<?php endif; ?>
			<span class="meta__item"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
		</span>
		<span class="menu-post__title"><?php the_title(); ?></span>
	</span>
</a>
