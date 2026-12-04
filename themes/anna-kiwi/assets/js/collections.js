/**
 * Collections rail: the arrow buttons move one view of whole cards and turn
 * off at either end.
 */
( function () {
	'use strict';
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '.wp-block-anna-kiwi-collections' ).forEach( function ( block ) {
		var rail = block.querySelector( '[data-rail]' );
		var prev = block.querySelector( '[data-rail-prev]' );
		var next = block.querySelector( '[data-rail-next]' );
		if ( ! rail ) {
			return;
		}

		function update() {
			var focused = document.activeElement;
			prev.disabled = rail.scrollLeft <= 2;
			next.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 2;
			// A disabled button drops focus, so hand it to the other one.
			if ( focused === next && next.disabled && ! prev.disabled ) {
				prev.focus();
			} else if ( focused === prev && prev.disabled && ! next.disabled ) {
				next.focus();
			}
		}

		function step( dir ) {
			var gap = parseFloat( getComputedStyle( rail ).columnGap ) || 0;
			rail.scrollBy( { left: dir * ( rail.clientWidth + gap ), behavior: calm.matches ? 'auto' : 'smooth' } );
		}

		prev.addEventListener( 'click', function () {
			step( -1 );
		} );
		next.addEventListener( 'click', function () {
			step( 1 );
		} );
		rail.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update, { passive: true } );
		update();
	} );
} )();
