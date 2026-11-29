<?php
/**
 * Section: Latest posts. Three post cards chosen in the section, or the
 * three newest posts when none are chosen.
 *
 * Figma: Home "Latest From the Blog" (desktop 3565:101463, mobile 3587:124680).
 *
 * @package Sky_Jewelry
 */

$eyebrow = get_sub_field( 'eyebrow' );
$link    = get_sub_field( 'link' );
$chosen  = get_sub_field( 'posts' );

$query_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( $chosen ) {
	$query_args['post__in'] = $chosen;
	$query_args['orderby']  = 'post__in'; // Keep the order picked in the admin.
}

$posts_query = new WP_Query( $query_args );
if ( ! $posts_query->have_posts() ) {
	return;
}
?>

<section class="latest-posts">
	<div class="latest-posts__inner">
		<header class="section-header">
			<div class="section-header__text">
				<?php if ( $eyebrow ) : ?>
					<p class="section-header__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<h2 class="section-header__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h2>
			</div>
			<?php sky_link( $link, 'button section-header__button' ); ?>
		</header>

		<div class="card-row">
			<?php
			while ( $posts_query->have_posts() ) {
				$posts_query->the_post();
				get_template_part( 'template-parts/card-post' );
			}
			wp_reset_postdata();
			?>
		</div>

		<?php sky_link( $link, 'button section-footer-button' ); ?>
	</div>
</section>
