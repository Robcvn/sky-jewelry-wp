<?php
/**
 * A row of five stars for a rating, with the rating as text for screen readers.
 * Stars past the rating (rounded) are faded.
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type float $stars Rating from 0 to 5.
 * }
 */

$stars  = (float) ( $args['stars'] ?? 5 );
$filled = (int) round( $stars );
?>

<p class="stars">
	<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
		<?php sky_icon( 'star', $i > $filled ? 'is-empty' : '' ); ?>
	<?php endfor; ?>
	<span class="screen-reader-text">
		<?php
		/* translators: %s: rating, e.g. 4.9 */
		echo esc_html( sprintf( __( 'Rated %s out of 5', 'sky-jewelry' ), number_format_i18n( $stars, $stars === floor( $stars ) ? 0 : 1 ) ) );
		?>
	</span>
</p>
