<?php
/**
 * Toolbar above a card grid: "Showing X of Y", a Topic dropdown and a Sort
 * dropdown. It's a plain GET form, so it works without JavaScript (with the
 * Apply button); assets/js/filters.js submits it as soon as a choice changes.
 *
 * Figma: the toolbar in Education Center - Dropdown (6963:54748) and the Blog List.
 *
 * @package Sky_Jewelry
 *
 * @param array $args {
 *     @type string $action        Form URL (the unfiltered list).
 *     @type string $topic_name    Name of the topic field in the URL.
 *     @type array  $topic_options value => label, or group label => [ value => label ].
 *     @type string $topic_current Selected topic value.
 *     @type string $class         Extra class for the form.
 * }
 */

global $wp_query;

$order   = 'asc' === strtolower( (string) get_query_var( 'order' ) ) ? 'asc' : 'desc';
$current = $args['topic_current'] ?? '';

wp_enqueue_script( 'sky-filters' );

/**
 * Print one <option>, marked selected when it's the current value.
 */
$print_option = function ( $value, $label ) use ( $current ) {
	printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $label ) );
};
?>

<form class="toolbar <?php echo esc_attr( $args['class'] ?? '' ); ?>" method="get" action="<?php echo esc_url( $args['action'] ); ?>" data-auto-submit>
	<p class="toolbar__count" role="status">
		<?php
		/* translators: 1: entries on this page, 2: total entries */
		printf( esc_html__( 'Showing %1$s of %2$s', 'sky-jewelry' ), esc_html( number_format_i18n( $wp_query->post_count ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) );
		?>
	</p>

	<div class="toolbar__controls">
		<label class="dropdown">
			<span class="dropdown__label"><?php esc_html_e( 'Topic:', 'sky-jewelry' ); ?></span>
			<select class="dropdown__select" name="<?php echo esc_attr( $args['topic_name'] ); ?>">
				<?php foreach ( $args['topic_options'] as $value => $label ) : ?>
					<?php if ( is_array( $label ) ) : ?>
						<optgroup label="<?php echo esc_attr( $value ); ?>">
							<?php foreach ( $label as $sub_value => $sub_label ) : ?>
								<?php $print_option( $sub_value, $sub_label ); ?>
							<?php endforeach; ?>
						</optgroup>
					<?php else : ?>
						<?php $print_option( $value, $label ); ?>
					<?php endif; ?>
				<?php endforeach; ?>
			</select>
			<?php sky_icon( 'chevron-down' ); ?>
		</label>

		<label class="dropdown">
			<span class="dropdown__label"><?php esc_html_e( 'Sort by:', 'sky-jewelry' ); ?></span>
			<select class="dropdown__select" name="order">
				<option value="desc"<?php selected( $order, 'desc' ); ?>><?php esc_html_e( 'Latest', 'sky-jewelry' ); ?></option>
				<option value="asc"<?php selected( $order, 'asc' ); ?>><?php esc_html_e( 'Oldest', 'sky-jewelry' ); ?></option>
			</select>
			<?php sky_icon( 'chevron-down' ); ?>
		</label>

		<button class="toolbar__apply button" type="submit"><?php esc_html_e( 'Apply', 'sky-jewelry' ); ?></button>
	</div>
</form>
