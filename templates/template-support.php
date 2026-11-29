<?php
/**
 * Template Name: Support
 *
 * The Sky Guarantee page: hero, a section list beside the support sections
 * (Contact, Support Offerings, Additional Services, FAQs), then the
 * Education block. The sections come from the "support_sections" Flexible
 * Content field; each layout has a template part in template-parts/support/.
 *
 * Figma: Sky Guarantee (desktop 3565:101916, with the contact section from
 * the hidden layer 3565:101937; mobile 3587:129907).
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$hero_image     = get_field( 'hero_image' );
		$heading        = get_field( 'heading' ) ? get_field( 'heading' ) : get_the_title();
		$heading_mobile = get_field( 'heading_mobile' );
		$intro          = get_field( 'intro' );

		// The section list: one link per section, from its "Side list label" and "Anchor".
		$sections = array();
		foreach ( (array) get_field( 'support_sections' ) as $row ) {
			if ( ! empty( $row['anchor'] ) ) {
				$sections[] = array(
					'id'    => sanitize_title( $row['anchor'] ),
					'label' => $row['nav_label'] ? $row['nav_label'] : $row['heading'],
				);
			}
		}
		?>

		<header class="page-hero page-hero--photo page-hero--centered">
			<?php if ( $hero_image ) : ?>
				<?php echo wp_get_attachment_image( $hero_image, 'full', false, array( 'class' => 'page-hero__image', 'sizes' => '100vw', 'loading' => 'eager', 'alt' => '' ) ); ?>
			<?php endif; ?>
			<div class="page-hero__caption">
				<h1 class="page-hero__heading">
					<?php if ( $heading_mobile ) : ?>
						<span class="only-desktop"><?php echo sky_heading_html( $heading ); ?></span>
						<span class="only-mobile"><?php echo sky_heading_html( $heading_mobile ); ?></span>
					<?php else : ?>
						<?php echo sky_heading_html( $heading ); ?>
					<?php endif; ?>
				</h1>
				<?php if ( $intro ) : ?>
					<p class="page-hero__intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="article-layout article-layout--support">
			<?php get_template_part( 'template-parts/section-nav', null, array( 'label' => get_field( 'nav_label' ), 'sections' => $sections, 'variant' => 'bar' ) ); ?>

			<div class="article-layout__main support-sections">
				<?php
				if ( function_exists( 'have_rows' ) ) {
					while ( have_rows( 'support_sections' ) ) {
						the_row();
						get_template_part( 'template-parts/support/' . str_replace( '_', '-', get_row_layout() ) );
					}
				}
				?>
			</div>
		</div>

		<?php
		get_template_part(
			'template-parts/sections/education-feature',
			null,
			array(
				'heading' => sky_option( 'education_heading', __( 'Education Center', 'sky-jewelry' ) ),
				'text'    => sky_option( 'education_intro' ),
				'link'    => array(
					'url'    => get_post_type_archive_link( 'sky_education' ),
					'title'  => __( 'View all Resources', 'sky-jewelry' ),
					'target' => '',
				),
				'entries' => sky_option( 'education_featured_entries', array() ),
			)
		);
		?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
