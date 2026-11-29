<?php
/**
 * "You Should Also Read": three other recent posts under a blog post, with
 * a button to the blog. Uses the same layout and card as Home's Latest posts.
 *
 * Figma: Post Detail, the section above the footer (3565:102075).
 *
 * @package Sky_Jewelry
 */

$related = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $related->have_posts() ) {
	return;
}

$posts_page = (int) get_option( 'page_for_posts' );
$link       = array(
	'url'    => $posts_page ? get_permalink( $posts_page ) : home_url( '/' ),
	'title'  => __( 'View all Posts', 'sky-jewelry' ),
	'target' => '',
);
?>

<section class="latest-posts latest-posts--related">
	<div class="latest-posts__inner">
		<header class="section-header">
			<div class="section-header__text">
				<h2 class="section-header__heading"><?php esc_html_e( 'You Should Also Read', 'sky-jewelry' ); ?></h2>
			</div>
			<?php sky_link( $link, 'button section-header__button' ); ?>
		</header>

		<div class="card-row">
			<?php
			while ( $related->have_posts() ) {
				$related->the_post();
				get_template_part( 'template-parts/card-post' );
			}
			wp_reset_postdata();
			?>
		</div>

		<?php sky_link( $link, 'button section-footer-button' ); ?>
	</div>
</section>
