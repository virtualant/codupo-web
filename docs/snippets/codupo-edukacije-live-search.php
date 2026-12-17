<?php
/**
 * CODUPO: edukacije live search (REST ruta, Code Snippets)
 *
 * Samo backend. JS dio (dropdown, upiti, prikaz) ide ZASEBNO u Elementor
 * Custom Code (Body - End, Display Condition: stranica Edukacije, post 483),
 * vidi docs/snippets/codupo-edukacije-live-search.js - Code Snippets (free
 * verzija) ne može nositi <script>, pa se JS mora ispisati na drugom mjestu.
 *
 * Ruta `codupo/v1/edukacija-search?q=...` - traži SAMO post type "edukacija",
 * objavljeno, do 8 rezultata, vraća [{title, url}]. `permission_callback`
 * je javan (`__return_true`) jer vraća samo objavljene naslove/URL-ove koje
 * WP pretraga i inače javno izlaže.
 *
 * Code Snippets - vlasnik dodaje/ažurira ručno. docs/snippets/ je izvor
 * istine - ova datoteka mora odgovarati kodu u WP adminu, vidi
 * docs/WORDPRESS.md.
 */

add_action( 'rest_api_init', function () {
	register_rest_route(
		'codupo/v1',
		'/edukacija-search',
		[
			'methods'             => 'GET',
			'callback'            => 'codupo_edukacija_search_callback',
			'permission_callback' => '__return_true',
			'args'                => [
				'q' => [
					'type'     => 'string',
					'required' => true,
				],
			],
		]
	);
} );

function codupo_edukacija_search_callback( $request ) {
	$q = trim( (string) $request->get_param( 'q' ) );
	if ( mb_strlen( $q ) < 2 ) {
		return new WP_REST_Response( [], 200 );
	}

	$query = new WP_Query(
		[
			'post_type'      => 'edukacija',
			'post_status'    => 'publish',
			's'              => $q,
			'posts_per_page' => 8,
			'no_found_rows'  => true,
		]
	);

	$results = [];
	foreach ( $query->posts as $post ) {
		$results[] = [
			'title' => get_the_title( $post ),
			'url'   => get_permalink( $post ),
		];
	}

	return new WP_REST_Response( $results, 200 );
}
