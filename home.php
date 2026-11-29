<?php
/**
 * The blog: the page chosen as "Posts page" in Settings > Reading.
 * Heading, the featured post, toolbar, a grid of 12 posts, pagination and
 * the guarantee strip.
 *
 * The featured post is the newest sticky post (or the newest post). It shows
 * on the first unfiltered page, and inc/queries.php leaves it out of the grid.
 *
 * Figma: Blog List (desktop 3565:101703, mobile 3587:129657).
 *
 * @package Sky_Jewelry
 */

get_header();

$posts_page = (int) get_option( 'page_for_posts' );
$topic      = sanitize_title( (string) get_query_var( 'topic' ) );
$show_lead  = ! $topic && ! is_paged();

// The Topic dropdown lists the categories that have posts.
$topic_options = array( '' => __( 'All Topics', 'sky-jewelry' ) );
foreach ( get_categories( array( 'hide_empty' => true ) ) as $category ) {
	$topic_options[ $category->slug ] = $category->name;
}
?>

<main id="main-content" class="site-main">

	<div class="blog-intro">
		<header class="section-header section-header--ruled section-header--centered">
			<div class="section-header__text">
				<h1 class="section-header__heading"><?php echo esc_html( $posts_page ? get_the_title( $posts_page ) : __( 'Blog', 'sky-jewelry' ) ); ?></h1>
				<?php if ( sky_option( 'blog_intro' ) ) : ?>
					<p class="section-header__intro"><?php echo esc_html( sky_option( 'blog_intro' ) ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( $show_lead ) : ?>
			<?php get_template_part( 'template-parts/card-featured-post', null, array( 'post' => sky_featured_post_id() ) ); ?>
		<?php endif; ?>
	</div>

	<div class="archive-body archive-body--flush">
		<?php
		get_template_part(
			'template-parts/archive-toolbar',
			null,
			array(
				'action'        => $posts_page ? get_permalink( $posts_page ) : home_url( '/' ),
				'topic_name'    => 'topic',
				'topic_options' => $topic_options,
				'topic_current' => $topic,
			)
		);
		?>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card-post' );
				}
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<p class="archive-empty"><?php esc_html_e( 'No posts found for this topic yet.', 'sky-jewelry' ); ?></p>
		<?php endif; ?>
	</div>

	<?php get_template_part( 'template-parts/guarantee-strip', null, array( 'tone' => 'ivory' ) ); ?>

</main>

<?php
get_footer();
