/**
 * Side tabs: start inside the header band, ease to the middle of the window
 * as the page scrolls, stop 24px above the footer, and turn white where they
 * sit over the theme colour.
 */
( function () {
	'use strict';
	var tabs = document.querySelector( '.wp-block-anna-kiwi-side-tabs' );
	if ( ! tabs ) {
		return;
	}
	var header = document.querySelector( '.wp-site-blocks > header' );
	var footer = document.querySelector( '.wp-site-blocks > footer .is-style-surface' ) || document.querySelector( '.wp-site-blocks > footer' );
	var links = tabs.querySelectorAll( '.anna-kiwi-tab' );
	var queued = false;

	// Read the background behind a point, skipping the tabs and the dot field.
	function isBand( y ) {
		var els = document.elementsFromPoint( window.innerWidth - 20, y );
		for ( var i = 0; i < els.length; i++ ) {
			if ( tabs.contains( els[ i ] ) || els[ i ].tagName === 'CANVAS' ) {
				continue;
			}
			var m = /rgba?\(([\d.]+), ([\d.]+), ([\d.]+)(?:, ([\d.]+))?/.exec( getComputedStyle( els[ i ] ).backgroundColor );
			if ( ! m || ( m[ 4 ] !== undefined && +m[ 4 ] === 0 ) ) {
				continue;
			}
			var light = ( 0.2126 * m[ 1 ] + 0.7152 * m[ 2 ] + 0.0722 * m[ 3 ] ) / 255;
			return light >= 0.4 && ! ( m[ 1 ] > 250 && m[ 2 ] > 250 && m[ 3 ] > 250 );
		}
		return false;
	}

	function tint() {
		links.forEach( function ( a ) {
			var r = a.getBoundingClientRect();
			a.classList.toggle( 'is-on-band', isBand( r.top + r.height / 2 ) );
		} );
	}

	function place() {
		queued = false;
		if ( ! tabs.offsetHeight ) {
			return;
		}
		var th = tabs.offsetHeight;
		var hh = header ? header.offsetHeight : 0;
		var start = Math.max( 16, hh - th - 24 );
		var middle = Math.max( 16, ( window.innerHeight - th ) / 2 );
		var p = Math.min( 1, Math.max( 0, window.scrollY / Math.max( 1, hh ) ) );
		p = p * p * ( 3 - 2 * p );
		var top = start + ( middle - start ) * p;
		if ( footer ) {
			top = Math.min( top, footer.getBoundingClientRect().top - th - 24 );
		}
		tabs.style.top = Math.round( top ) + 'px';
		tabs.classList.add( 'is-placed' );
		tint();
	}

	function queue() {
		if ( ! queued ) {
			queued = true;
			requestAnimationFrame( place );
		}
	}

	window.addEventListener( 'scroll', queue, { passive: true } );
	window.addEventListener( 'resize', queue, { passive: true } );
	// Colours fade for 0.4s when the mode changes, so look again afterwards.
	new MutationObserver( function () {
		queue();
		setTimeout( queue, 450 );
	} ).observe( document.documentElement, { attributes: true, attributeFilter: [ 'data-theme', 'data-mode' ] } );
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( queue );
	}
	place();
} )();
