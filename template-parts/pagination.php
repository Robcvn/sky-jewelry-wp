<?php
/**
 * Pagination for the main query: Prev at the left, page numbers in the
 * middle, Next at the right. paginate_links() builds the numbers (with "…"
 * gaps); Prev and Next stay in place, greyed out on the first or last page.
 *
 * Figma: the pagination row under the Education Center grid (6963:54776).
 *
 * @package Sky_Jewelry
 */

global $wp_query;

$total = (int) $wp_query->max_num_pages;
if ( $total < 2 ) {
	return;
}

$current = max( 1, (int) get_query_var( 'paged' ) );
$numbers = paginate_links(
	array(
		'current'   => $current,
		'total'     => $total,
		'mid_size'  => 1,
		'end_size'  => 1,
		'prev_next' => false,
		'type'      => 'array',
	)
);
?>

<nav class="pagination" aria-label="<?php esc_attr_e( 'Pages', 'sky-jewelry' ); ?>">
	<?php if ( $current > 1 ) : ?>
		<a class="pagination__step text-button" href="<?php echo esc_url( get_pagenum_link( $current - 1 ) ); ?>"><?php sky_icon( 'chevron-left' ); ?><?php esc_html_e( 'Prev', 'sky-jewelry' ); ?></a>
	<?php else : ?>
		<span class="pagination__step text-button is-disabled" aria-hidden="true"><?php sky_icon( 'chevron-left' ); ?><?php esc_html_e( 'Prev', 'sky-jewelry' ); ?></span>
	<?php endif; ?>

	<div class="pagination__numbers">
		<?php
		foreach ( $numbers as $link ) {
			echo wp_kses_post( $link ); // Built by paginate_links(), already escaped.
		}
		?>
	</div>

	<?php if ( $current < $total ) : ?>
		<a class="pagination__step text-button" href="<?php echo esc_url( get_pagenum_link( $current + 1 ) ); ?>"><?php esc_html_e( 'Next', 'sky-jewelry' ); ?><?php sky_icon( 'chevron-right' ); ?></a>
	<?php else : ?>
		<span class="pagination__step text-button is-disabled" aria-hidden="true"><?php esc_html_e( 'Next', 'sky-jewelry' ); ?><?php sky_icon( 'chevron-right' ); ?></span>
	<?php endif; ?>
</nav>
