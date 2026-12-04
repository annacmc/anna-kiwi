/**
 * Colour theme, day/night mode and the phone/tablet menu.
 *
 * The head script has already set data-theme and data-mode on <html>. This
 * module keeps the buttons in step, saves choices in localStorage
 * (anna-theme, anna-mode) and opens and closes the menu dialog.
 */
( function () {
	'use strict';
	var root = document.documentElement;
	var block = document.querySelector( '.wp-block-anna-kiwi-appearance-toggle' );
	var fallback = ( block && block.getAttribute( 'data-default-theme' ) ) || 'pink';
	var menu = document.getElementById( 'anna-kiwi-menu' );
	var opener = document.querySelector( '[data-menu-open]' );
	var dark = window.matchMedia( '(prefers-color-scheme: dark)' );

	function save( key, value ) {
		try {
			localStorage.setItem( key, value );
		} catch ( e ) {}
	}

	function saved( key ) {
		try {
			return localStorage.getItem( key );
		} catch ( e ) {
			return null;
		}
	}

	function sync() {
		var theme = root.getAttribute( 'data-theme' ) || fallback;
		var night = root.getAttribute( 'data-mode' ) === 'night';
		document.querySelectorAll( '[data-theme-pick]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', b.getAttribute( 'data-theme-pick' ) === theme ? 'true' : 'false' );
		} );
		document.querySelectorAll( '[data-mode-toggle]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-label', b.getAttribute( night ? 'data-label-day' : 'data-label-night' ) );
		} );
	}

	// Follow the system setting until the visitor picks a mode.
	dark.addEventListener( 'change', function ( e ) {
		if ( ! saved( 'anna-mode' ) ) {
			root.setAttribute( 'data-mode', e.matches ? 'night' : 'day' );
			sync();
		}
	} );

	document.addEventListener( 'click', function ( e ) {
		var pick = e.target.closest( '[data-theme-pick]' );
		if ( pick ) {
			root.setAttribute( 'data-theme', pick.getAttribute( 'data-theme-pick' ) );
			save( 'anna-theme', pick.getAttribute( 'data-theme-pick' ) );
			sync();
		}
		if ( e.target.closest( '[data-mode-toggle]' ) ) {
			var mode = root.getAttribute( 'data-mode' ) === 'night' ? 'day' : 'night';
			root.setAttribute( 'data-mode', mode );
			save( 'anna-mode', mode );
			sync();
		}
		if ( menu && e.target.closest( '[data-menu-open]' ) ) {
			menu.showModal();
			opener.setAttribute( 'aria-expanded', 'true' );
		}
		if ( menu && e.target.closest( '[data-menu-close]' ) ) {
			menu.close();
		}
	} );

	// Esc closes the dialog natively; both ways end here.
	if ( menu ) {
		menu.addEventListener( 'close', function () {
			if ( opener ) {
				opener.setAttribute( 'aria-expanded', 'false' );
				opener.focus();
			}
		} );
	}

	sync();
} )();
