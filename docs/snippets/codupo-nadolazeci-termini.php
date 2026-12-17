<?php
/**
 * CODUPO: nadolazeći termini
 * Elementor Custom Query ID "nadolazeci_termini" - filtrira CPT "termin" na
 * objavljene termine s datum_pocetka >= danas, sortirano uzlazno po datumu.
 * Koristiti u Loop Grid/Carousel: Query -> Source = Custom, Custom Query ID
 * = nadolazeci_termini (kalendar/"najbliži termini" na Naslovnoj).
 *
 * Code Snippets ID 5, scope: global. docs/snippets/ je izvor istine - ova
 * datoteka mora odgovarati kodu u WP adminu, vidi docs/WORDPRESS.md.
 */

add_action( 'elementor/query/nadolazeci_termini', function ( $query ) {
	$query->set( 'post_type', 'termin' );
	$query->set( 'post_status', 'publish' );
	$query->set( 'meta_key', 'datum_pocetka' );
	$query->set( 'orderby', 'meta_value_num' );
	$query->set( 'order', 'ASC' );
	$query->set( 'meta_query', [
		[
			'key'     => 'datum_pocetka',
			'value'   => current_time( 'Ymd' ),
			'compare' => '>=',
			'type'    => 'NUMERIC',
		],
	] );
} );
