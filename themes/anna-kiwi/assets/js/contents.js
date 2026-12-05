/**
 * On this page: place the contents list in a free margin, mark the section being read,
 * and fill the rail and the top line. Printed only with inc/contents.php.
 *
 * @package anna-kiwi
 */
( function () {
	'use strict';
	var nav = document.querySelector( '.ak-contents' );
	if ( ! nav ) {
		return;
	}
	var fold = nav.querySelector( 'details' );
	var prose = nav.parentElement;
	var page = document.documentElement;
	var line = document.createElement( 'div' );
	line.className = 'ak-read-line';
	line.setAttribute( 'aria-hidden', 'true' );
	line.appendChild( document.createElement( 'span' ) );
	document.body.appendChild( line );
	var links = Array.prototype.slice.call( nav.querySelectorAll( 'a[href^="#"]' ) );
	var heads = links.map( function ( a ) { return document.getElementById( a.getAttribute( 'href' ).slice( 1 ) ); } );
	var roomRight = window.matchMedia( '(min-width: 1100px)' );
	var roomLeft = window.matchMedia( '(min-width: 1350px)' );
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var ticking = false;

	// The notes column is busy when the post has sidenotes or wide figures that reach into it.
	function notesBusy() {
		return !! prose.querySelector( '.sidenote, .footnote-sidenote, [role="note"], .alignwide, .alignfull' );
	}

	function place() {
		if ( ! notesBusy() && roomRight.matches ) {
			return 'right';
		}
		if ( roomLeft.matches ) {
			return 'left';
		}
		return 'fold';
	}

	function layout() {
		var where = place();
		page.setAttribute( 'data-ak-contents', where );
		// In a margin the list is always open; the folded row starts closed so it stays out of the way.
		fold.open = where !== 'fold';
		update();
	}

	function update() {
		ticking = false;
		var vh = window.innerHeight;
		var box = prose.getBoundingClientRect();
		var read = Math.min( 1, Math.max( 0, ( vh * 0.4 - box.top ) / Math.max( 1, box.height - vh * 0.3 ) ) );
		page.style.setProperty( '--read', read.toFixed( 4 ) );
		var current = -1;
		heads.forEach( function ( h, i ) {
			if ( h && h.getBoundingClientRect().top < vh * 0.35 ) {
				current = i;
			}
		} );
		links.forEach( function ( a, i ) {
			if ( i === current ) {
				a.setAttribute( 'aria-current', 'location' );
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
	}

	function onScroll() {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( update );
		}
	}

	links.forEach( function ( a, i ) {
		a.addEventListener( 'click', function ( e ) {
			var h = heads[ i ];
			if ( ! h ) {
				return;
			}
			e.preventDefault();
			// Close the folded list first: closing it after the scroll moves the heading up by the list's height.
			if ( page.getAttribute( 'data-ak-contents' ) === 'fold' ) {
				fold.open = false;
			}
			h.scrollIntoView( { behavior: calm.matches ? 'auto' : 'smooth', block: 'start' } );
			history.replaceState( null, '', '#' + h.id );
			h.setAttribute( 'tabindex', '-1' );
			h.focus( { preventScroll: true } );
		} );
	} );

	roomRight.addEventListener( 'change', layout );
	roomLeft.addEventListener( 'change', layout );
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	layout();
}() );
