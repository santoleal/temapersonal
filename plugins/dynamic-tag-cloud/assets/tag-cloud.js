/**
 * Dynamic Tag Cloud - vanilla JS 3D tag cloud.
 * Moves with the mouse (lerped follow + idle drift), no dependencies.
 * Hover a tag to bring it to the front (focus mode).
 * Plugin creado para alivianar la función de otros plugins del mercado
 */
( function () {
	'use strict';

	// --- Tuning constants -------------------------------------------------
	var FOV = 1.7; // perspective strength (lower = deeper)
	var DRIFT = 0.0035; // idle rotation per frame
	var LERP = 0.06; // smoothing toward target
	var MAX_TILT_Y = 2.2; // radians, horizontal mouse tilt
	var MAX_TILT_X = 1.0; // radians, vertical mouse tilt
	var FOCUS_DWELL = 120; // ms the pointer must rest on a tag before focusing
	var OPACITY_MIN = 0.45; // opacity of the furthest tags
	var RADIUS_RATIO = 0.45; // sphere radius vs min(widget width, height)
	// ----------------------------------------------------------------------

	function prefersReducedMotion() {
		return window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	/** Even distribution of N points on a sphere (Fibonacci lattice). */
	function fibonacciSphere( count ) {
		var points = [];
		var golden = Math.PI * ( 3 - Math.sqrt( 5 ) );
		for ( var i = 0; i < count; i++ ) {
			var y = count === 1 ? 0 : 1 - ( i / ( count - 1 ) ) * 2;
			var r = Math.sqrt( Math.max( 0, 1 - y * y ) );
			var theta = golden * i;
			points.push( { x: Math.cos( theta ) * r, y: y, z: Math.sin( theta ) * r } );
		}
		return points;
	}

	/** Equivalent of `target` closest to `current` (avoids multi-turn spins). */
	function nearestEquivalent( target, current ) {
		var twoPi = Math.PI * 2;
		return target + Math.round( ( current - target ) / twoPi ) * twoPi;
	}

	function initWidget( root ) {
		if ( root.classList.contains( 'dtc-ready' ) ) {
			return;
		}

		var list = root.querySelector( '.dtc-list' );
		if ( ! list ) {
			return;
		}

		var links = list.querySelectorAll( 'a' );
		if ( ! links.length ) {
			return;
		}

		var width = root.clientWidth;
		var height = root.clientHeight;
		if ( ! width || ! height ) {
			return;
		}

		var baseSize = parseFloat( root.getAttribute( 'data-text-size' ) ) || 16;

		// Relative weights come from the server-side font sizes (pt, 6-50 scale).
		var weights = [];
		for ( var i = 0; i < links.length; i++ ) {
			var fs = parseFloat( window.getComputedStyle( links[ i ] ).fontSize );
			weights.push( isNaN( fs ) ? baseSize : fs );
		}
		var minW = Math.min.apply( null, weights );
		var maxW = Math.max.apply( null, weights );
		var spreadW = maxW - minW;

		var stage = document.createElement( 'div' );
		stage.className = 'dtc-stage';
		root.appendChild( stage );

		var points = fibonacciSphere( links.length );
		var items = [];

		for ( var j = 0; j < links.length; j++ ) {
			var a = links[ j ];
			var p = points[ j ];
			var factor = spreadW > 0 ? 0.55 + 0.95 * ( ( weights[ j ] - minW ) / spreadW ) : 1;
			a.style.fontSize = ( baseSize * factor ).toFixed( 2 ) + 'px';
			a.classList.add( 'dtc-tag' );
			stage.appendChild( a );
			items.push( {
				el: a,
				x: p.x,
				y: p.y,
				z: p.z,
				w: 0,
				h: 0,
				// Angles that bring this tag to the exact front-center of the sphere.
				fy: Math.atan2( -p.x, p.z ),
				fx: Math.atan2( p.y, Math.sqrt( p.x * p.x + p.z * p.z ) )
			} );
		}

		// Measure once, fonts are applied.
		for ( var k = 0; k < items.length; k++ ) {
			items[ k ].w = items[ k ].el.offsetWidth;
			items[ k ].h = items[ k ].el.offsetHeight;
		}

		root.classList.add( 'dtc-ready' );

		var baseY = 0;
		var offX = 0;
		var offY = 0;
		var rotY = 0;
		var rotX = 0;
		var focusItem = null;
		var focusTimer = null;
		var rafId = null;
		var running = false;
		var reduced = prefersReducedMotion();

		function measure() {
			width = root.clientWidth;
			height = root.clientHeight;
		}

		function render() {
			var cosY = Math.cos( rotY );
			var sinY = Math.sin( rotY );
			var cosX = Math.cos( rotX );
			var sinX = Math.sin( rotX );
			var cx = width / 2;
			var cy = height / 2;
			var radius = Math.min( width, height ) * RADIUS_RATIO;
			var opacitySpan = 1 - OPACITY_MIN;

			for ( var i = 0; i < items.length; i++ ) {
				var it = items[ i ];

				// Rotate around Y, then X.
				var x1 = it.x * cosY + it.z * sinY;
				var z1 = -it.x * sinY + it.z * cosY;
				var y2 = it.y * cosX - z1 * sinX;
				var z2 = it.y * sinX + z1 * cosX;

				var persp = FOV / ( FOV - z2 );
				var px = cx + x1 * radius * persp;
				var py = cy + y2 * radius * persp;

				it.el.style.transform =
					'translate(' + ( px - ( it.w * persp ) / 2 ).toFixed( 1 ) + 'px,' +
					( py - ( it.h * persp ) / 2 ).toFixed( 1 ) + 'px) scale(' +
					persp.toFixed( 3 ) + ')';
				it.el.style.zIndex = String( Math.round( ( z2 + 1 ) * 500 ) );
				it.el.style.opacity = ( OPACITY_MIN + opacitySpan * ( ( z2 + 1 ) / 2 ) ).toFixed( 2 );
			}
		}

		function frame() {
			var targetY;
			var targetX;

			if ( focusItem ) {
				// Bring the focused tag to the front; drift is paused.
				targetY = nearestEquivalent( focusItem.fy, rotY );
				targetX = focusItem.fx;
			} else {
				baseY += DRIFT;
				targetY = baseY + offY;
				targetX = offX;
			}

			rotY += ( targetY - rotY ) * LERP;
			rotX += ( targetX - rotX ) * LERP;
			render();
			rafId = window.requestAnimationFrame( frame );
		}

		function setFocus( item ) {
			if ( focusItem === item ) {
				return;
			}
			if ( focusItem ) {
				focusItem.el.classList.remove( 'dtc-focused' );
			}
			focusItem = item;
			if ( ! focusItem ) {
				return;
			}
			focusItem.el.classList.add( 'dtc-focused' );
			if ( reduced ) {
				// No animation: jump straight to the focused orientation.
				rotY = focusItem.fy;
				rotX = focusItem.fx;
				render();
			}
		}

		function clearFocus() {
			if ( ! focusItem ) {
				return;
			}
			baseY = rotY; // resume drift from the current rotation, no jump
			setFocus( null );
		}

		function itemForElement( el ) {
			for ( var i = 0; i < items.length; i++ ) {
				if ( items[ i ].el === el ) {
					return items[ i ];
				}
			}
			return null;
		}

		function tagFromEvent( e ) {
			var el = e.target;
			if ( ! el || ! el.closest ) {
				return null;
			}
			var tag = el.closest( '.dtc-tag' );
			return tag ? itemForElement( tag ) : null;
		}

		function onPointerOver( e ) {
			var item = tagFromEvent( e );
			if ( ! item ) {
				// Empty area: cancel any pending focus, keep the current one.
				if ( focusTimer ) {
					clearTimeout( focusTimer );
					focusTimer = null;
				}
				return;
			}
			if ( item === focusItem ) {
				return;
			}
			if ( focusTimer ) {
				clearTimeout( focusTimer );
			}
			focusTimer = setTimeout( function () {
				focusTimer = null;
				setFocus( item );
			}, FOCUS_DWELL );
		}

		function onFocusIn( e ) {
			var item = tagFromEvent( e );
			if ( ! item ) {
				return;
			}
			if ( focusTimer ) {
				clearTimeout( focusTimer );
				focusTimer = null;
			}
			setFocus( item );
		}

		function onFocusOut( e ) {
			var next = e.relatedTarget;
			if ( next && root.contains( next ) ) {
				return; // moved to another tag inside the widget
			}
			clearFocus();
		}

		function onPointerMove( e ) {
			var rect = root.getBoundingClientRect();
			var nx = ( ( e.clientX - rect.left ) / rect.width - 0.5 ) * 2;
			var ny = ( ( e.clientY - rect.top ) / rect.height - 0.5 ) * 2;
			nx = Math.max( -1, Math.min( 1, nx ) );
			ny = Math.max( -1, Math.min( 1, ny ) );
			offY = nx * MAX_TILT_Y;
			offX = -ny * MAX_TILT_X;
		}

		function onPointerLeave() {
			offX = 0;
			offY = 0;
			if ( focusTimer ) {
				clearTimeout( focusTimer );
				focusTimer = null;
			}
			clearFocus();
		}

		function onResize() {
			measure();
			if ( ! running ) {
				render();
			}
		}

		// Focus interactions work in both normal and reduced-motion modes.
		root.addEventListener( 'pointerover', onPointerOver );
		root.addEventListener( 'focusin', onFocusIn );
		root.addEventListener( 'focusout', onFocusOut );
		root.addEventListener( 'pointerleave', onPointerLeave );

		if ( reduced ) {
			rotY = 0.5;
			rotX = 0.12;
			render();
		} else {
			root.addEventListener( 'pointermove', onPointerMove );
			running = true;
			rafId = window.requestAnimationFrame( frame );
		}

		if ( window.ResizeObserver ) {
			new ResizeObserver( onResize ).observe( root );
		} else {
			window.addEventListener( 'resize', onResize );
		}

		// Silence unused-var linters in strict setups.
		void rafId;
	}

	function init() {
		var widgets = document.querySelectorAll( '.dtc-widget' );
		for ( var i = 0; i < widgets.length; i++ ) {
			try {
				initWidget( widgets[ i ] );
			} catch ( err ) {
				// Fail silently: the static tag list stays visible as fallback.
			}
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
