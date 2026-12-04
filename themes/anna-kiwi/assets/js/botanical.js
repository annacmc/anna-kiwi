/**
 * Botanical drawings draw themselves once, when 60% of each is in view.
 * Under reduced motion, or without IntersectionObserver, they stay drawn.
 */
( function () {
	'use strict';
	var drawings = document.querySelectorAll( '.anna-kiwi-botanical__drawing' );
	if ( ! drawings.length || ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-seen' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ threshold: 0.6 }
	);

	drawings.forEach( function ( svg ) {
		svg.classList.add( 'is-armed' );
		observer.observe( svg );
	} );
} )();
