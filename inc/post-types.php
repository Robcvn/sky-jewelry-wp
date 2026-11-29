<?php
/**
 * The Education Center: the sky_education post type and its topic taxonomy.
 *
 * URLs stay short and readable through each one's rewrite slug:
 * /education/ (archive), /education/<entry>/ and /education-topic/<topic>/.
 * After changing a slug, flush permalinks (Settings > Permalinks > Save, or
 * `wp rewrite flush`).
 *
 * @package Sky_Jewelry
 */

/**
 * Register the Education entry post type.
 */
function sky_register_education_post_type() {
	register_post_type(
		'sky_education',
		array(
			'labels'        => array(
				'name'               => __( 'Education', 'sky-jewelry' ),
				'singular_name'      => __( 'Education entry', 'sky-jewelry' ),
				'menu_name'          => __( 'Education', 'sky-jewelry' ),
				'add_new_item'       => __( 'Add New Education Entry', 'sky-jewelry' ),
				'edit_item'          => __( 'Edit Education Entry', 'sky-jewelry' ),
				'new_item'           => __( 'New Education Entry', 'sky-jewelry' ),
				'view_item'          => __( 'View Education Entry', 'sky-jewelry' ),
				'search_items'       => __( 'Search Education Entries', 'sky-jewelry' ),
				'not_found'          => __( 'No education entries found.', 'sky-jewelry' ),
				'not_found_in_trash' => __( 'No education entries found in Trash.', 'sky-jewelry' ),
				'all_items'          => __( 'All Entries', 'sky-jewelry' ),
				'archives'           => __( 'Education Center', 'sky-jewelry' ),
			),
			'public'        => true,
			'has_archive'   => 'education',
			'rewrite'       => array(
				'slug'       => 'education',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'  => true, // Needed for the block editor.
		)
	);
}
add_action( 'init', 'sky_register_education_post_type' );

/**
 * Register the topic taxonomy. Top-level terms are topics (Diamonds,
 * Engagement Rings, ...) and their children are subtopics (The 4Cs, ...).
 */
function sky_register_education_topic_taxonomy() {
	register_taxonomy(
		'sky_education_topic',
		'sky_education',
		array(
			'labels'            => array(
				'name'              => __( 'Topics', 'sky-jewelry' ),
				'singular_name'     => __( 'Topic', 'sky-jewelry' ),
				'search_items'      => __( 'Search Topics', 'sky-jewelry' ),
				'all_items'         => __( 'All Topics', 'sky-jewelry' ),
				'parent_item'       => __( 'Parent Topic', 'sky-jewelry' ),
				'parent_item_colon' => __( 'Parent Topic:', 'sky-jewelry' ),
				'edit_item'         => __( 'Edit Topic', 'sky-jewelry' ),
				'update_item'       => __( 'Update Topic', 'sky-jewelry' ),
				'add_new_item'      => __( 'Add New Topic', 'sky-jewelry' ),
				'new_item_name'     => __( 'New Topic Name', 'sky-jewelry' ),
				'menu_name'         => __( 'Topics', 'sky-jewelry' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'education-topic',
				'with_front'   => false,
				'hierarchical' => false,
			),
		)
	);
}
add_action( 'init', 'sky_register_education_topic_taxonomy' );
