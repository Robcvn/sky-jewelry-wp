<?php
/**
 * Search results: posts, education entries and pages (inc/queries.php sets
 * the post types), as cards, with the search form at the top.
 *
 * There's no Figma frame for this page; it reuses the Blog List's heading,
 * card grid and pagination.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">

	<div class="blog-intro">
		<header class="section-header section-header--ruled section-header--centered">
			<div class="section-header__text">
				<h1 class="section-header__heading">
					<?php
					if ( get_search_query() ) {
						/* translators: %s: the search terms */
						printf( esc_html__( 'Results for “%s”', 'sky-jewelry' ), esc_html( get_search_query() ) );
					} else {
						esc_html_e( 'Search', 'sky-jewelry' );
					}
					?>
				</h1>
				<?php get_search_form(); ?>
			</div>
		</header>
	</div>

	<div class="archive-body archive-body--flush">
		<?php if ( get_search_query() && have_posts() ) : ?>
			<p class="toolbar__count" role="status">
				<?php
				/* translators: %s: number of results */
				printf( esc_html( _n( '%s result', '%s results', (int) $wp_query->found_posts, 'sky-jewelry' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) );
				?>
			</p>
			<div class="post-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card-post' );
				}
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php elseif ( get_search_query() ) : ?>
			<p class="archive-empty"><?php esc_html_e( 'Nothing matched your search. Try other words, or browse the Education Center and the blog.', 'sky-jewelry' ); ?></p>
		<?php endif; ?>
	</div>

</main>

<?php
get_footer();
