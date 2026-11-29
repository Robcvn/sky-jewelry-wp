/**
 * Toolbar dropdowns (template-parts/archive-toolbar.php): submit the form as
 * soon as a Topic or Sort choice changes, and hide the Apply button, which is
 * only needed when JavaScript is off.
 */
( function () {
	'use strict';

	document.querySelectorAll( 'form[data-auto-submit]' ).forEach( function ( form ) {
		var apply = form.querySelector( '.toolbar__apply' );
		if ( apply ) {
			apply.hidden = true;
		}

		form.addEventListener( 'change', function () {
			// Leave out an empty topic, so "All Topics" gives a clean URL.
			form.querySelectorAll( 'select' ).forEach( function ( select ) {
				select.disabled = select.value === '';
			} );
			form.submit();
		} );
	} );
} )();
