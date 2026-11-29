<?php
/**
 * The search form, used wherever get_search_form() is called (the search
 * page and the 404 page). The field is named "s", so WordPress runs a search.
 *
 * @package Sky_Jewelry
 */

$field_id = wp_unique_id( 'search-field-' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Search for:', 'sky-jewelry' ); ?></label>
	<input class="form-input search-form__input" type="search" id="<?php echo esc_attr( $field_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'sky-jewelry' ); ?>">
	<button class="form-submit search-form__button" type="submit"><?php esc_html_e( 'Search', 'sky-jewelry' ); ?></button>
</form>
