/**
 * Dot field: a fixed canvas behind the page. The dots breathe slowly and
 * bloom around the cursor. At most 30 frames a second, paused while the tab
 * is hidden. It never starts with reduced motion or Save-Data; the still CSS
 * dot background in style.css shows instead. Dots are softer behind the
 * reading column.
 */
( function () {
	'use strict';
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches || ( navigator.connection && navigator.connection.saveData ) ) {
		return;
	}

	var canvas = document.createElement( 'canvas' );
	var ctx = canvas.getContext && canvas.getContext( '2d' );
	if ( ! ctx || ! window.Path2D ) {
		return;
	}
	canvas.setAttribute( 'aria-hidden', 'true' );
	canvas.style.cssText = 'position:fixed;inset:0;z-index:-1;pointer-events:none';
	document.body.prepend( canvas );

	var root = document.documentElement;
	var GRID = 22;
	var RADIUS = 170 * 170;
	var P = { x: -9999, y: -9999, tx: -9999, ty: -9999, k: 0, inside: false };
	var W = 0;
	var H = 0;
	var D = 1;
	var paper = '#fff';
	var cols = [];
	var column = null; // [left, right] of the reading column.
	var raf = 0;

	// Let the canvas parse any CSS colour (hex, rgb, color-mix) into [r, g, b].
	function rgb( value ) {
		ctx.fillStyle = '#000';
		ctx.fillStyle = value.trim() || '#000';
		var hex = ctx.fillStyle;
		var m = /^#(..)(..)(..)$/.exec( hex );
		if ( m ) {
			return [ 1, 2, 3 ].map( function ( i ) {
				return parseInt( m[ i ], 16 );
			} );
		}
		m = /(\d+),\s*(\d+),\s*(\d+)/.exec( hex );
		return m ? [ +m[ 1 ], +m[ 2 ], +m[ 3 ] ] : [ 214, 214, 214 ];
	}

	function mix( a, b, t ) {
		return 'rgb(' + a.map( function ( v, i ) {
			return Math.round( v + ( b[ i ] - v ) * t );
		} ).join( ',' ) + ')';
	}

	function colours() {
		var cs = getComputedStyle( root );
		var ink = rgb( cs.getPropertyValue( '--wp--preset--color--ink' ) );
		var band = rgb( cs.getPropertyValue( '--wp--preset--color--band' ) );
		var pap = rgb( cs.getPropertyValue( '--wp--preset--color--paper' ) );
		var fg = rgb( cs.getPropertyValue( '--wp--custom--fg' ) );
		var night = root.getAttribute( 'data-mode' ) === 'night';
		var deep = band.map( function ( v, i ) {
			return Math.round( v + ( ink[ i ] - v ) * 0.12 );
		} );
		paper = mix( pap, pap, 0 );
		cols = night ?
			[ mix( pap, fg, 0.16 ), mix( pap, band, 0.22 ), mix( pap, band, 0.36 ), mix( pap, fg, 0.08 ) ] :
			[ mix( pap, ink, 0.2 ), mix( band, deep, 0.4 ), mix( band, deep, 1 ), mix( pap, ink, 0.1 ) ];
		draw( performance.now() / 1000 );
	}

	function noise( x, y ) {
		function h( i, j ) {
			var n = Math.sin( i * 127.1 + j * 311.7 ) * 43758.5453;
			return n - Math.floor( n );
		}
		var i = Math.floor( x );
		var j = Math.floor( y );
		var fx = x - i;
		var fy = y - j;
		var u = fx * fx * ( 3 - 2 * fx );
		var v = fy * fy * ( 3 - 2 * fy );
		var a = h( i, j );
		var b = h( i + 1, j );
		var c = h( i, j + 1 );
		var d = h( i + 1, j + 1 );
		return a + ( b - a ) * u + ( c - a ) * v + ( a - b - c + d ) * u * v;
	}

	function size() {
		W = window.innerWidth;
		H = window.innerHeight;
		D = Math.min( window.devicePixelRatio || 1, 2 );
		canvas.width = Math.round( W * D );
		canvas.height = Math.round( H * D );
		var content = document.querySelector( '.wp-block-post-content' );
		var r = content && content.getBoundingClientRect();
		column = r && r.width ? [ r.left - GRID, r.right + GRID ] : null;
		draw( performance.now() / 1000 );
	}

	function draw( t ) {
		if ( ! W || ! cols.length ) {
			return;
		}
		var tt = t * 0.12;
		var paths = [ new Path2D(), new Path2D(), new Path2D(), new Path2D() ];
		ctx.setTransform( D, 0, 0, D, 0, 0 );
		ctx.fillStyle = paper;
		ctx.fillRect( 0, 0, W, H );
		for ( var gy = 0, py = GRID / 2; py < H + GRID; py += GRID, gy++ ) {
			for ( var gx = 0, px = GRID / 2; px < W + GRID; px += GRID, gx++ ) {
				var soft = column && px > column[ 0 ] && px < column[ 1 ];
				var r = 0.6 + noise( gx * 0.045 + tt, gy * 0.045 - tt * 0.7 ) * 0.9;
				var w = 0;
				if ( P.k > 0.01 ) {
					var dx = px - P.x;
					var dy = py - P.y;
					w = Math.exp( -( dx * dx + dy * dy ) / RADIUS ) * P.k * ( soft ? 0.4 : 1 );
					r += w * 0.6;
				}
				var b = soft && w < 0.15 ? 3 : w < 0.15 ? 0 : w < 0.5 ? 1 : 2;
				if ( soft ) {
					r *= 0.75;
				}
				paths[ b ].moveTo( px + r, py );
				paths[ b ].arc( px, py, r, 0, 6.2832 );
			}
		}
		for ( var i = 0; i < 4; i++ ) {
			ctx.fillStyle = cols[ i ];
			ctx.fill( paths[ i ] );
		}
	}

	var last = 0;
	var acc = 0;
	function frame( now ) {
		var dt = Math.min( 0.05, ( now - last ) / 1000 );
		last = now;
		acc += dt;
		P.x += ( P.tx - P.x ) * Math.min( 1, dt * 1.6 );
		P.y += ( P.ty - P.y ) * Math.min( 1, dt * 1.6 );
		P.k += ( ( P.inside ? 1 : 0 ) - P.k ) * Math.min( 1, dt * 1.2 );
		if ( acc >= 1 / 30 ) {
			acc = 0;
			draw( now / 1000 );
		}
		raf = requestAnimationFrame( frame );
	}

	function start() {
		if ( ! raf ) {
			last = performance.now();
			raf = requestAnimationFrame( frame );
		}
	}

	function stop() {
		cancelAnimationFrame( raf );
		raf = 0;
	}

	window.addEventListener( 'pointermove', function ( e ) {
		P.tx = e.clientX;
		P.ty = e.clientY;
		if ( ! P.inside ) {
			P.x = P.tx;
			P.y = P.ty;
		}
		P.inside = e.pointerType === 'mouse';
	}, { passive: true } );
	root.addEventListener( 'pointerleave', function () {
		P.inside = false;
	} );
	document.addEventListener( 'visibilitychange', function () {
		if ( document.hidden ) {
			stop();
		} else {
			start();
		}
	} );
	window.addEventListener( 'resize', size, { passive: true } );
	new MutationObserver( colours ).observe( root, { attributes: true, attributeFilter: [ 'data-theme', 'data-mode' ] } );

	colours();
	size();
	if ( ! document.hidden ) {
		start();
	}
} )();
