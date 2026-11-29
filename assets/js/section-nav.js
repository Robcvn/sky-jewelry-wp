/**
 * Section list (template-parts/section-nav.php).
 *
 * - Marks the link of the section being read (aria-current), as you scroll.
 * - Mobile: the floating button opens and closes the list, shows the current
 *   section's name, and closes on a link click, Escape or a click outside.
 */
( function () {
	'use strict';

	document.querySelectorAll( '[data-section-nav]' ).forEach( function ( nav ) {
		var toggle = nav.querySelector( '.section-nav__toggle' );
		var panel = document.getElementById( toggle.getAttribute( 'aria-controls' ) );
		var current = nav.querySelector( '.section-nav__current' );
		var prefix = current.getAttribute( 'data-prefix' );
		var links = Array.prototype.slice.call( nav.querySelectorAll( '.section-nav__link' ) );

		function setOpen( open ) {
			toggle.setAttribute( 'aria-expanded', String( open ) );
			nav.classList.toggle( 'is-open', open );
		}

		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		panel.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				setOpen( false );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! nav.contains( event.target ) ) {
				setOpen( false );
			}
		} );

		// Watch the headings the links point to; the last one above the middle of the screen is "current".
		var targets = links
			.map( function ( link ) {
				return document.getElementById( decodeURIComponent( link.hash.slice( 1 ) ) );
			} )
			.filter( Boolean );

		function markCurrent() {
			var index = 0;
			targets.forEach( function ( target, i ) {
				if ( target.getBoundingClientRect().top < window.innerHeight / 2 ) {
					index = i;
				}
			} );
			links.forEach( function ( link, i ) {
				if ( i === index ) {
					link.setAttribute( 'aria-current', 'true' );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
			current.textContent = ( prefix ? prefix + ': ' : '' ) + links[ index ].textContent;
		}

		var ticking = false;
		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					ticking = true;
					window.requestAnimationFrame( function () {
						markCurrent();
						ticking = false;
					} );
				}
			},
			{ passive: true }
		);
		markCurrent();
	} );
} )();
