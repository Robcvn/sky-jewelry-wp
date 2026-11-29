<?php
/**
 * One education entry: hero, a section list beside the article (a floating
 * jump menu on mobile), the body, and the Next Resource card.
 *
 * Figma: Resource Detail (desktop 3565:101773; mobile 3587:129748, with the
 * jump menu in 4142:57639). The Qualities widget and Best Sellers are left
 * out because this build has no shop.
 *
 * @package Sky_Jewelry
 */

get_header();
?>

<main id="main-content" class="site-main">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$topic      = sky_education_topic();
		$subtitle   = get_field( 'subtitle' );
		$hero_image = get_field( 'hero_image' ) ? get_field( 'hero_image' ) : sky_option( 'education_hero_image' );
		$sections   = sky_content_sections();
		$nav_label  = get_field( 'nav_label' ) ? get_field( 'nav_label' ) : get_the_title();
		?>

		<header class="page-hero page-hero--photo">
			<?php if ( $hero_image ) : ?>
				<?php echo wp_get_attachment_image( $hero_image, 'full', false, array( 'class' => 'page-hero__image', 'sizes' => '100vw', 'loading' => 'eager', 'alt' => '' ) ); ?>
			<?php endif; ?>

			<a class="pill-button page-hero__back" href="<?php echo esc_url( get_post_type_archive_link( 'sky_education' ) ); ?>">
				<?php sky_icon( 'arrow-right', 'icon-flip' ); ?>
				<?php esc_html_e( 'All Resources', 'sky-jewelry' ); ?>
			</a>

			<div class="page-hero__caption">
				<?php if ( $topic ) : ?>
					<a class="page-hero__topic" href="<?php echo esc_url( get_term_link( $topic ) ); ?>"><?php echo esc_html( $topic->name ); ?></a>
				<?php endif; ?>
				<h1 class="page-hero__heading"><?php the_title(); ?></h1>
				<?php if ( $subtitle ) : ?>
					<p class="page-hero__intro"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="article-layout">
			<?php if ( $sections ) : ?>
				<?php get_template_part( 'template-parts/section-nav', null, array( 'label' => $nav_label, 'sections' => $sections ) ); ?>
			<?php endif; ?>

			<div class="article-layout__main">
				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php get_template_part( 'template-parts/education/next-resource', null, array( 'post' => get_field( 'next_resource' ) ) ); ?>
			</div>
		</div>
	<?php endwhile; ?>
</main>

<?php
get_footer();
