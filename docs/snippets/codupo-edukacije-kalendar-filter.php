<?php
/**
 * CODUPO: filtar kalendara + naslovi mjeseci (Edukacije, post 483)
 *
 * Zamjenjuje raniju docs/snippets/codupo-month-headings.js (spojeno u JEDNU
 * skriptu jer filtar kategorije mora znati koji su termini trenutno
 * vidljivi da bi ispravno sakrio/prikazao naslov mjeseca). Vlasnikov Code
 * Snippets je besplatna verzija bez tipa "JavaScript" - zato se <script>
 * ispisuje kroz wp_footer, kao PHP snippet (scope: samo stranica Edukacije,
 * post_id 483).
 *
 * Tagovi filtra (.tag u .tag-row) nemaju poseban data atribut sa slugom -
 * JS ih prepoznaje po TEKSTU ("Sve"/"Usklađenost"/"Akademija usklađenosti"/
 * "Certifikacijski programi"), mapiranom na stvarni slug taksonomije
 * "Kategorija edukacije". Svaka Kartica termina (komponenta 473) ima
 * skriveni element s klasom "termin-kategorija" (shortcode
 * [codupo_taxonomy_slug], dodan u docs/snippets/codupo-loopitem-shortcodes.php
 * - MORA biti u istom Code Snippetu kao i taj shortcode, inače kartice
 * ispisuju doslovno "[codupo_taxonomy_slug]").
 *
 * Code Snippets - NOVI zapis (vlasnik dodaje ručno, scope: global ili samo
 * na stranici Edukacije - PHP snippet sam provjerava is_page(483), pa radi
 * i kao globalni). docs/snippets/ je izvor istine - ova datoteka mora
 * odgovarati kodu u WP adminu, vidi docs/WORDPRESS.md.
 */

add_action( 'wp_footer', 'codupo_edukacije_kalendar_filter' );
function codupo_edukacije_kalendar_filter() {
	if ( ! is_page( 483 ) ) {
		return;
	}
	?>
	<script>
	(function () {
		'use strict';

		var CATEGORY_MAP = {
			'Sve': null,
			'Usklađenost': 'uskladenost',
			'Akademija usklađenosti': 'compliance-akademija',
			'Certifikacijski programi': 'certifikacijski-programi'
		};

		function clearHeadings( container ) {
			container.querySelectorAll( 'h3.month-heading' ).forEach( function ( h ) { h.remove(); } );
		}

		function applyMonthHeadings( container ) {
			var cards = container.querySelectorAll( '.card-event' );
			var lastMonth = null;
			cards.forEach( function ( card ) {
				if ( card.style.display === 'none' ) { return; }
				var monthEl = card.querySelector( '.termin-mjesec' );
				if ( ! monthEl ) { return; }
				var monthText = monthEl.textContent.trim();
				if ( ! monthText || monthText === lastMonth ) { return; }
				lastMonth = monthText;
				var heading = document.createElement( 'h3' );
				heading.className = 'month-heading';
				heading.textContent = monthText;
				card.parentNode.insertBefore( heading, card );
			} );
		}

		function refreshHeadings( container ) {
			clearHeadings( container );
			applyMonthHeadings( container );
		}

		function isOwnMutation( mutations ) {
			return mutations.every( function ( m ) {
				var nodes = Array.prototype.slice.call( m.addedNodes ).concat( Array.prototype.slice.call( m.removedNodes ) );
				return nodes.every( function ( n ) {
					return n.nodeType === 1 && n.classList && n.classList.contains( 'month-heading' );
				} );
			} );
		}

		function applyFilter( container, slug ) {
			var cards = container.querySelectorAll( '.card-event' );
			cards.forEach( function ( card ) {
				var catEl = card.querySelector( '.termin-kategorija' );
				var cardSlug = catEl ? catEl.textContent.trim() : '';
				var show = ! slug || cardSlug === slug;
				card.style.display = show ? '' : 'none';
			} );
			refreshHeadings( container );
		}

		function initFilter( container ) {
			var tagRow = container.querySelector( '.tag-row' );
			if ( ! tagRow ) { return; }
			var tags = Array.prototype.slice.call( tagRow.querySelectorAll( '.tag' ) );

			var defaultTag = tags.filter( function ( t ) { return t.textContent.trim() === 'Sve'; } )[ 0 ];
			if ( defaultTag ) { defaultTag.classList.add( 'is-active' ); }

			tags.forEach( function ( tag ) {
				tag.addEventListener( 'click', function () {
					tags.forEach( function ( t ) { t.classList.remove( 'is-active' ); } );
					tag.classList.add( 'is-active' );
					var label = tag.textContent.trim();
					var slug = Object.prototype.hasOwnProperty.call( CATEGORY_MAP, label ) ? CATEGORY_MAP[ label ] : null;
					applyFilter( container, slug );
				} );
			} );
		}

		function init() {
			var container = document.querySelector( '#kalendar' );
			if ( ! container ) { return; }
			refreshHeadings( container );
			initFilter( container );

			var observer = new MutationObserver( function ( mutations ) {
				if ( isOwnMutation( mutations ) ) { return; }
				refreshHeadings( container );
			} );
			observer.observe( container, { childList: true, subtree: true } );
		}

		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', init );
		} else {
			init();
		}
	})();
	</script>
	<?php
}
