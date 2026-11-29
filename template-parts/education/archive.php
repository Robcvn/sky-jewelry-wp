<?php
/**
 * The Education Center list, for the archive and for topic pages:
 * hero, topic tiles (and subtopics), toolbar, grid, pagination, Featured
 * Education and the guarantee strip.
 *
 * Figma: Education Center (desktop 3565:101629, with the toolbar from
 * 6963:54748 and subtopics from 6963:55696; mobile 3587:129570, 7074:91849).
 *
 * @package Sky_Jewelry
 */

$current_term = get_queried_object() instanceof WP_Term ? get_queried_object() : null;
$heading      = $current_term ? $current_term->name : sky_option( 'education_heading', __( 'Education Center', 'sky-jewelry' ) );
$intro        = $current_term && $current_term->description ? $current_term->description : sky_option( 'education_intro' );
$hero_image   = sky_option( 'education_hero_image' );

// The topic dropdown: "All Topics", then each topic with its subtopics.
$topic_options = array( '' => __( 'All Topics', 'sky-jewelry' ) );
$topics        = get_terms(
	array(
		'taxonomy' => 'sky_education_topic',
		'parent'   => 0,
		'orderby'  => 'term_id',
	)
);
foreach ( $topics as $topic ) {
	$group = array( $topic->slug => sprintf( /* translators: %s: topic name */ __( 'All %s', 'sky-jewelry' ), $topic->name ) );
	foreach ( get_terms( array( 'taxonomy' => 'sky_education_topic', 'parent' => $topic->term_id, 'orderby' => 'term_id' ) ) as $subtopic ) {
		$group[ $subtopic->slug ] = $subtopic->name;
	}
	$topic_options[ $topic->name ] = $group;
}
?>

<main id="main-content" class="site-main education-archive">

	<header class="page-hero">
		<?php if ( $hero_image ) : ?>
			<?php echo wp_get_attachment_image( $hero_image, 'full', false, array( 'class' => 'page-hero__image', 'sizes' => '100vw', 'loading' => 'eager', 'alt' => '' ) ); ?>
		<?php endif; ?>
		<div class="page-hero__caption">
			<h1 class="page-hero__heading"><?php echo esc_html( $heading ); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="page-hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<div class="archive-body">
		<?php get_template_part( 'template-parts/education/topic-tiles', null, array( 'current' => $current_term ) ); ?>

		<?php
		get_template_part(
			'template-parts/archive-toolbar',
			null,
			array(
				'action'        => get_post_type_archive_link( 'sky_education' ),
				'topic_name'    => 'sky_education_topic',
				'topic_options' => $topic_options,
				'topic_current' => $current_term ? $current_term->slug : '',
				'class'         => 'toolbar--desktop-only',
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
			<p class="archive-empty"><?php esc_html_e( 'No entries found for this topic yet.', 'sky-jewelry' ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	get_template_part(
		'template-parts/sections/education-feature',
		null,
		array(
			'heading' => sky_option( 'education_featured_heading', __( 'Featured Education', 'sky-jewelry' ) ),
			'text'    => sky_option( 'education_featured_text' ),
			'link'    => null,
			'entries' => sky_option( 'education_featured_entries', array() ),
			'variant' => 'centered',
		)
	);
	?>

	<?php get_template_part( 'template-parts/guarantee-strip', null, array( 'tone' => 'ivory' ) ); ?>

</main>
