<?php
/**
 * "Explore Our Blog" column in the Education menu: the 3 newest posts.
 *
 * Used in the desktop mega menu and the mobile Education screen.
 * $args['class'] sets the wrapper's class.
 *
 * @package Sky_Jewelry
 */

$latest = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $latest->have_posts() ) {
	return;
}

$blog_url = get_permalink( get_option( 'page_for_posts' ) );
?>
<div class="<?php echo esc_attr( $args['class'] ?? 'menu-blog' ); ?>">
	<p class="mega-menu__heading"><?php esc_html_e( 'Explore Our Blog', 'sky-jewelry' ); ?></p>
	<ul class="menu-blog__list">
		<?php while ( $latest->have_posts() ) : ?>
			<?php $latest->the_post(); ?>
			<li><?php get_template_part( 'template-parts/card-menu-post' ); ?></li>
		<?php endwhile; ?>
	</ul>
	<?php if ( $blog_url ) : ?>
		<a class="menu-blog__all text-button" href="<?php echo esc_url( $blog_url ); ?>">
			<?php esc_html_e( 'All Blog Posts', 'sky-jewelry' ); ?><?php sky_icon( 'chevron-right' ); ?>
		</a>
	<?php endif; ?>
</div>
<?php
wp_reset_postdata();
