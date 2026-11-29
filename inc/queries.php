<?php
/**
 * Changes to the main query, made before it runs (pre_get_posts).
 *
 * - Education archive and topic pages: 12 entries a page, newest first,
 *   or oldest first with ?order=asc.
 * - Blog: 12 posts a page, without the featured post shown above the grid,
 *   filtered by ?topic=<category slug>.
 * - Search: posts, education entries and pages.
 *
 * "order" is one of WordPress's own query variables, so ?order=asc already
 * reaches the query; these rules only make sure it's ASC or DESC.
 *
 * @package Sky_Jewelry
 */

/**
 * Let WordPress read ?topic= from the URL (used by the blog's Topic dropdown).
 *
 * @param string[] $vars Public query variables.
 * @return string[]
 */
function sky_query_vars( $vars ) {
	$vars[] = 'topic';
	return $vars;
}
add_filter( 'query_vars', 'sky_query_vars' );

/**
 * The featured post on the blog page: the newest sticky post, or else the
 * newest post.
 *
 * @return int Post ID, or 0 if there are no posts.
 */
function sky_featured_post_id() {
	$sticky = get_option( 'sticky_posts' );
	$args   = array(
		'post_type'           => 'post',
		'posts_per_page'      => 1,
		'fields'              => 'ids',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $sticky ) {
		$args['post__in'] = $sticky;
	}

	$ids = get_posts( $args );
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Adjust the main query for the education, blog and search pages.
 *
 * @param WP_Query $query The query about to run.
 */
function sky_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$order = 'asc' === strtolower( (string) $query->get( 'order' ) ) ? 'ASC' : 'DESC';

	if ( $query->is_post_type_archive( 'sky_education' ) || $query->is_tax( 'sky_education_topic' ) ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', $order );
		return;
	}

	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', $order );
		$query->set( 'ignore_sticky_posts', true ); // The featured post is shown on its own.

		$topic = sanitize_title( (string) $query->get( 'topic' ) );
		if ( $topic ) {
			$query->set( 'category_name', $topic );
		} else {
			// Without a topic filter, the featured post sits above the grid, so leave it out of the grid.
			$query->set( 'post__not_in', array( sky_featured_post_id() ) );
		}
		return;
	}

	if ( $query->is_search() ) {
		$query->set( 'post_type', array( 'post', 'sky_education', 'page' ) );
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'sky_pre_get_posts' );
