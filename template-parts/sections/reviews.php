<?php
/**
 * Section: Reviews. Heading, average rating and review cards on a leather band.
 *
 * Figma: Home "What our Clients are Saying" (desktop 3565:101443, mobile 3587:124658).
 *
 * @package Sky_Jewelry
 */

$rating  = get_sub_field( 'rating' );
$count   = get_sub_field( 'review_count' );
$reviews = get_sub_field( 'reviews' );
?>

<section class="reviews">
	<div class="reviews__inner">
		<header class="reviews__header">
			<h2 class="reviews__heading"><?php echo sky_heading_html( get_sub_field( 'heading' ) ); ?></h2>

			<?php if ( $rating ) : ?>
				<div class="reviews__summary">
					<p class="reviews__rating"><?php echo esc_html( number_format_i18n( (float) $rating, 1 ) ); ?></p>
					<div>
						<?php get_template_part( 'template-parts/stars', null, array( 'stars' => (float) $rating ) ); ?>
						<?php if ( $count ) : ?>
							<p class="reviews__count"><?php echo esc_html( $count ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</header>

		<?php if ( $reviews ) : ?>
			<ul class="card-row reviews__list">
				<?php foreach ( $reviews as $review ) : ?>
					<li class="review-card">
						<div class="review-card__top">
							<div>
								<p class="review-card__name"><?php echo esc_html( $review['name'] ); ?></p>
								<?php get_template_part( 'template-parts/stars', null, array( 'stars' => (int) $review['stars'] ) ); ?>
							</div>
							<p class="review-card__date"><?php echo esc_html( $review['date'] ); ?></p>
						</div>
						<p class="review-card__text"><?php echo esc_html( $review['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
