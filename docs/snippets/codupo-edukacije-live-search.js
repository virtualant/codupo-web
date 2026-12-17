<script>
/*
 * CODUPO: edukacije live search (Elementor Custom Code)
 *
 * Mjesto: Elementor Pro > Custom Code > novi zapis. Location "Body - End",
 * Display Conditions "Specific > Stranica Edukacije" (post 483) iz padajućeg
 * izbornika, ništa drugo. Ne ide u Code Snippets - free verzija Code
 * Snippets ne može poslužiti <script>, pa je PHP dio (REST ruta) zaseban
 * zapis, vidi docs/snippets/codupo-edukacije-live-search.php.
 *
 * ENDPOINT je fiksan string jer Custom Code ne izvršava PHP - mora se ručno
 * uskladiti ako se ruta ikad preimenuje u PHP datoteci iznad.
 *
 * POPRAVAK 17. 12. 2026.: dropdown se dodavao kao dijete pravog Elementor
 * `.elementor-search-form__container` elementa, koji ima ugrađeni
 * `overflow:hidden` i fiksnu visinu (Elementorov vlastiti CSS, ne naš) - zato
 * se dropdown nije vidio iako je ispravno postojao u DOM-u i imao rezultate.
 * Sad se dodaje kao dijete VANJSKOG widget omota (`.elementor-widget-search-form`),
 * koji ima `overflow:visible` i identičnu poziciju/širinu kao kontejner -
 * isti vizualni rezultat, bez odsijecanja.
 */
(function () {
	'use strict';

	var ENDPOINT = '/wp-json/codupo/v1/edukacija-search';
	var CATEGORIES = [
		{ label: 'Usklađenost', url: '/edukacije/uskladenost/' },
		{ label: 'Akademija usklađenosti', url: '/edukacije/compliance-akademija/' },
		{ label: 'Certifikacijski programi', url: '/edukacije/certifikacijski-programi/' },
		{ label: 'In-house edukacije', url: '/edukacije/in-house-edukacije/' }
	];

	function debounce( fn, wait ) {
		var t;
		return function () {
			var args = arguments, ctx = this;
			clearTimeout( t );
			t = setTimeout( function () { fn.apply( ctx, args ); }, wait );
		};
	}

	function buildDropdown( container ) {
		var dropdown = document.createElement( 'div' );
		dropdown.className = 'codupo-search-results';
		dropdown.style.cssText = 'display:none;position:absolute;top:100%;left:0;right:0;z-index:40;background:#fff;border:1px solid rgba(0,0,0,.1);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.08);margin-top:4px;max-height:320px;overflow:auto;';
		if ( ! container.style.position ) {
			container.style.position = 'relative';
		}
		container.appendChild( dropdown );
		return dropdown;
	}

	function renderResults( dropdown, results ) {
		dropdown.innerHTML = '';
		if ( ! results.length ) {
			var empty = document.createElement( 'div' );
			empty.style.cssText = 'padding:16px;';
			var msg = document.createElement( 'p' );
			msg.style.cssText = 'margin:0 0 8px;color:#666;';
			msg.textContent = 'Nema rezultata.';
			empty.appendChild( msg );
			CATEGORIES.forEach( function ( c ) {
				var a = document.createElement( 'a' );
				a.href = c.url;
				a.textContent = c.label;
				a.style.cssText = 'display:block;padding:6px 0;color:inherit;text-decoration:underline;';
				empty.appendChild( a );
			} );
			dropdown.appendChild( empty );
			dropdown.style.display = 'block';
			return;
		}
		results.forEach( function ( r ) {
			var a = document.createElement( 'a' );
			a.href = r.url;
			a.textContent = r.title;
			a.style.cssText = 'display:block;padding:10px 16px;color:inherit;text-decoration:none;border-bottom:1px solid rgba(0,0,0,.06);';
			a.addEventListener( 'mouseenter', function () { a.style.background = 'rgba(0,0,0,.03)'; } );
			a.addEventListener( 'mouseleave', function () { a.style.background = ''; } );
			dropdown.appendChild( a );
		} );
		dropdown.style.display = 'block';
	}

	function fetchResults( q, dropdown ) {
		fetch( ENDPOINT + '?q=' + encodeURIComponent( q ) )
			.then( function ( res ) { return res.json(); } )
			.then( function ( results ) { renderResults( dropdown, results ); } )
			.catch( function () { dropdown.style.display = 'none'; } );
	}

	function init() {
		var input = document.querySelector( '.elementor-search-form__input' );
		if ( ! input ) { return; }
		var container = input.closest( '.elementor-widget-search-form' ) || input.closest( '.elementor-search-form__container' ) || input.parentNode;
		var dropdown = buildDropdown( container );

		var onInput = debounce( function () {
			var q = input.value.trim();
			if ( q.length < 2 ) {
				dropdown.style.display = 'none';
				return;
			}
			fetchResults( q, dropdown );
		}, 250 );

		input.addEventListener( 'input', onInput );
		document.addEventListener( 'click', function ( e ) {
			if ( ! container.contains( e.target ) ) { dropdown.style.display = 'none'; }
		} );
		input.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) { dropdown.style.display = 'none'; }
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
})();
</script>
