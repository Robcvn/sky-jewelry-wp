/**
 * Accordion: each question button opens or closes its answer panel.
 *
 * Markup (template-parts/accordion.php):
 *   <button class="accordion__button" aria-expanded="false" aria-controls="ID">
 *   <div class="accordion__panel" id="ID" hidden>
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '.accordion__button' );
		if ( ! button ) {
			return;
		}

		var panel = document.getElementById( button.getAttribute( 'aria-controls' ) );
		var isOpen = button.getAttribute( 'aria-expanded' ) === 'true';

		button.setAttribute( 'aria-expanded', String( ! isOpen ) );
		if ( panel ) {
			panel.hidden = isOpen;
		}
	} );
} )();
