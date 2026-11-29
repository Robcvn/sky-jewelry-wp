<?php
/**
 * "Popular Topics": a tile for All Topics and for each topic, linking to its
 * topic page. On a topic or subtopic page, that topic's tile is marked and its
 * subtopics show below as links, with their entry counts.
 *
 * Figma: Popular Topics in 6963:54748 (tiles), 6963:55696 (subtopics),
 * mobile 3587:129570 and 7074:91849.
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type WP_Term|null $current The topic or subtopic being viewed, or null for all.
 * }
 */

$current = $args['current'] ?? null;

// The topic whose tile is marked: the current term, or its parent if it's a subtopic.
$active_topic = null;
if ( $current ) {
	$active_topic = $current->parent ? get_term( $current->parent, 'sky_education_topic' ) : $current;
}

$topics = get_terms(
	array(
		'taxonomy' => 'sky_education_topic',
		'parent'   => 0,
		'orderby'  => 'term_id', // The order the topics were added in: Diamonds first, as in Figma.
	)
);
?>

<nav class="topic-tiles" aria-labelledby="popular-topics-label">
	<p class="topic-tiles__label" id="popular-topics-label"><?php esc_html_e( 'Popular Topics', 'sky-jewelry' ); ?></p>

	<ul class="topic-tiles__list">
		<li>
			<a class="topic-tile" href="<?php echo esc_url( get_post_type_archive_link( 'sky_education' ) ); ?>"<?php echo $active_topic ? '' : ' aria-current="page"'; ?>>
				<?php sky_icon( 'topic-grid' ); ?>
				<span class="topic-tile__label"><?php esc_html_e( 'All Topics', 'sky-jewelry' ); ?></span>
			</a>
		</li>
		<?php foreach ( $topics as $topic ) : ?>
			<?php $is_active = $active_topic && $active_topic->term_id === $topic->term_id; ?>
			<li>
				<a class="topic-tile" href="<?php echo esc_url( get_term_link( $topic ) ); ?>"<?php echo $is_active ? ' aria-current="page"' : ''; ?>>
					<?php sky_icon( (string) get_field( 'icon', $topic ) ); ?>
					<span class="topic-tile__label"><?php echo esc_html( $topic->name ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( $active_topic ) : ?>
		<?php $subtopics = get_terms( array( 'taxonomy' => 'sky_education_topic', 'parent' => $active_topic->term_id, 'orderby' => 'term_id' ) ); ?>
		<?php if ( $subtopics ) : ?>
			<ul class="subtopics" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: topic name */ __( '%s subtopics', 'sky-jewelry' ), $active_topic->name ) ); ?>">
				<?php foreach ( $subtopics as $subtopic ) : ?>
					<li>
						<a class="subtopic" href="<?php echo esc_url( get_term_link( $subtopic ) ); ?>"<?php echo $current && $current->term_id === $subtopic->term_id ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $subtopic->name ); ?>
							<span class="subtopic__count">(<?php echo esc_html( number_format_i18n( $subtopic->count ) ); ?>)</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php endif; ?>
</nav>
