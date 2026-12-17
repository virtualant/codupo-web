<?php
/**
 * CODUPO: sinkronizacija termina
 * Kopira iz povezane Edukacije u Termin: naziv (post_title), permalink
 * (ACF polje edukacija_link_cache), kategoriju edukacije (taksonomija
 * kategorija-edukacije) te format/cijenu/napomenu uz cijenu (format_cache/
 * cijena_cache/cijena_napomena_cache) - potonja tri dodana jer Elementorov
 * ACF dynamic tag čita polje samo s trenutnog posta u Loop Itemu (get_field
 * bez post_id), ne može "skočiti" kroz Terminovo Post Object polje do
 * Edukacije, pa kartica termina treba lokalnu kopiju cijene/formata.
 * Radi u oba smjera: kad se sprema/kreira Termin, i kad se sprema/objavljuje
 * Edukacija (osvježi sve njezine Termine). Taksonomija "kategorija-edukacije"
 * potvrđena u docs/acf-import.json (dash, ne underscore).
 *
 * Code Snippets ID 7, scope: global. docs/snippets/ je izvor istine - ova
 * datoteka mora odgovarati kodu u WP adminu, vidi docs/WORDPRESS.md.
 */

function codupo_sync_termin( $termin_id ) {
	static $syncing = [];

	if ( get_post_type( $termin_id ) !== 'termin' ) {
		return;
	}
	if ( ! empty( $syncing[ $termin_id ] ) ) {
		return;
	}

	$edukacija    = get_field( 'edukacija', $termin_id );
	$edukacija_id = is_object( $edukacija ) ? $edukacija->ID : ( is_array( $edukacija ) ? ( $edukacija['ID'] ?? 0 ) : (int) $edukacija );

	if ( ! $edukacija_id || get_post_type( $edukacija_id ) !== 'edukacija' ) {
		return;
	}

	$syncing[ $termin_id ] = true;

	// Naziv: post_title Termina = naslov povezane Edukacije.
	$naziv = get_the_title( $edukacija_id );
	if ( $naziv && get_the_title( $termin_id ) !== $naziv ) {
		wp_update_post( [
			'ID'         => $termin_id,
			'post_title' => $naziv,
		] );
	}

	// Link: permalink Edukacije, keširan u skriveno ACF polje.
	$link = get_permalink( $edukacija_id );
	if ( $link && get_field( 'edukacija_link_cache', $termin_id ) !== $link ) {
		update_field( 'edukacija_link_cache', $link, $termin_id );
	}

	// Kategorija edukacije: ista taksonomija kao na Edukaciji.
	$kategorije = wp_get_object_terms( $edukacija_id, 'kategorija-edukacije', [ 'fields' => 'ids' ] );
	if ( ! is_wp_error( $kategorije ) ) {
		wp_set_object_terms( $termin_id, $kategorije, 'kategorija-edukacije', false );
	}

	// Format/cijena/napomena uz cijenu: na razini programa, isti za sve termine -
	// keširano na Terminu jer Elementor Loop Item ne može čitati preko relacije.
	$format = get_field( 'format', $edukacija_id );
	if ( get_field( 'format_cache', $termin_id ) !== $format ) {
		update_field( 'format_cache', $format, $termin_id );
	}

	$cijena = get_field( 'cijena', $edukacija_id );
	if ( get_field( 'cijena_cache', $termin_id ) != $cijena ) {
		update_field( 'cijena_cache', $cijena, $termin_id );
	}

	$cijena_napomena = get_field( 'cijena_napomena', $edukacija_id );
	if ( get_field( 'cijena_napomena_cache', $termin_id ) !== $cijena_napomena ) {
		update_field( 'cijena_napomena_cache', $cijena_napomena, $termin_id );
	}

	unset( $syncing[ $termin_id ] );
}

// 1. Admin spremanje kroz ACF formu (prioritet 20, nakon ACF-ovog vlastitog save-a).
add_action( 'acf/save_post', function ( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	codupo_sync_termin( $post_id );
}, 20 );

// 2. Bilo koje spremanje Termina - admin ILI programatski (wp_insert_post/wp_update_post +
//    update_field izvan ACF-ove forme) - kasni prioritet da ACF polja već budu spremljena.
add_action( 'save_post_termin', function ( $post_id, $post, $update ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	codupo_sync_termin( $post_id );
}, 999, 3 );

// 3. Obrnuti smjer: Edukacija spremljena ili prvi put objavljena -> osvježi sve njezine Termine.
function codupo_sync_termine_edukacije( $edukacija_id ) {
	if ( get_post_type( $edukacija_id ) !== 'edukacija' ) {
		return;
	}

	$termini = get_posts( [
		'post_type'      => 'termin',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => 'edukacija',
		'meta_value'     => $edukacija_id,
	] );

	foreach ( $termini as $termin_id ) {
		codupo_sync_termin( $termin_id );
	}
}

add_action( 'save_post_edukacija', function ( $post_id, $post, $update ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	codupo_sync_termine_edukacije( $post_id );
}, 999, 3 );

add_action( 'transition_post_status', function ( $new_status, $old_status, $post ) {
	if ( $post->post_type !== 'edukacija' ) {
		return;
	}
	if ( $new_status === 'publish' && $old_status !== 'publish' ) {
		codupo_sync_termine_edukacije( $post->ID );
	}
}, 10, 3 );
