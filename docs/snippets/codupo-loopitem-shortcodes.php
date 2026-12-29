<?php
/**
 * CODUPO: shortcode-ovi za kartice edukacija
 * Pomoćni shortcodeovi za Loop Item kartice (Kartica termina/Kartica edukacije),
 * SAMO za ono što Elementorov MCP build-composition/manage-elements alat ne
 * prihvaća kao nativni dynamic tag na e-paragraph/e-heading elementima
 * (potvrđeno čitanjem stvarnog dopuštenog popisa tagova u schema odgovoru -
 * samo "acf-text" je dopušten iz ACF obitelji, nema "post-terms" ni posebnog
 * ACF Date/datetime taga). Gdje je nativni tag radio (ACF Select/Number/Text
 * polje kroz "acf-text", s "before"/"after" postavkama koje se automatski
 * preskaču kad je polje prazno), shortcode je UKLONJEN u korist nativne
 * Elementor dinamičke oznake izravno na elementu - ostala su samo tri
 * shortcodea za koja nema nikakve nativne zamjene:
 *
 * - codupo_taxonomy_terms: nema nativnog "Post Terms" dynamic taga na popisu
 *   dopuštenih tagova za ove V4/atomic widgete.
 * - codupo_acf_date: nema nativnog ACF Date Field taga na istom popisu, a
 *   generički "acf-text" ne formatira date_picker vrijednost (ispisao bi
 *   sirovi "Ymd" zapis) - treba custom PHP formatiranje.
 * - codupo_termin_datum_raspon: spaja DVA ACF polja (datum_pocetka i
 *   uvjetno datum_zavrsetka) u jedan uvjetan string unutar jednog retka; V4
 *   atomic elementi nemaju Display Conditions niti mogućnost uvjetnog
 *   spajanja dva dynamic taga u jedan tekstualni element (potvrđeno - nema
 *   takvog propa u e-paragraph/e-heading shemi).
 * - codupo_taxonomy_slug (dodano 17. 12. 2026., Korak 7): skriveni element na
 *   Kartici termina za JS filtar kalendara na Edukacijama (post 483) - vraća
 *   SLUG prvog termina taksonomije (ne naziv, za pouzdano podudaranje s JS
 *   gumbima filtra), gdje codupo_taxonomy_terms vraća čitljiv naziv.
 *
 * Lokal je "hr" pa date_i18n() vraća hrvatske nazive mjeseci (npr. "prosinac",
 * "pro"). codupo_acf_date se privremeno prebacuje na jezik weba jer bi inače
 * prijavljeni korisnik s engleskim profilom vidio engleske kratice (28. 12. 2026.).
 *
 * Code Snippets - NOVI zapis (vlasnik dodaje ručno, scope: global).
 * docs/snippets/ je izvor istine - ova datoteka mora odgovarati kodu u WP
 * adminu, vidi docs/WORDPRESS.md.
 */

function codupo_taxonomy_terms( $atts ) {
	$atts = shortcode_atts( [
		'taxonomy' => 'kategorija-edukacije',
		'sep'      => ', ',
	], $atts, 'codupo_taxonomy_terms' );

	$terms = get_the_terms( get_the_ID(), $atts['taxonomy'] );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return esc_html( implode( $atts['sep'], wp_list_pluck( $terms, 'name' ) ) );
}
add_shortcode( 'codupo_taxonomy_terms', 'codupo_taxonomy_terms' );

function codupo_acf_date( $atts ) {
	$atts = shortcode_atts( [
		'field'  => '',
		'format' => 'j. n. Y.',
	], $atts, 'codupo_acf_date' );

	if ( ! $atts['field'] ) {
		return '';
	}

	$raw = get_field( $atts['field'] );
	if ( ! $raw ) {
		return '';
	}

	$date = DateTime::createFromFormat( 'Ymd', $raw );
	if ( ! $date ) {
		return '';
	}

	// Uvijek jezik weba (hr), i kad je prijavljeni korisnik u profilu na engleskom
	// (inače u editoru i za prijavljenog admina piše "Feb" umjesto "velj").
	// get_locale() ovdje ne pomaže jer vraća već prebačeni jezik korisnika.
	$switched = switch_to_locale( get_option( 'WPLANG' ) ?: 'hr' );
	$out      = date_i18n( $atts['format'], $date->getTimestamp() );
	if ( $switched ) {
		restore_previous_locale();
	}

	return esc_html( $out );
}
add_shortcode( 'codupo_acf_date', 'codupo_acf_date' );

function codupo_termin_datum_raspon() {
	$start = get_field( 'datum_pocetka' );
	if ( ! $start ) {
		return '';
	}

	$start_date = DateTime::createFromFormat( 'Ymd', $start );
	if ( ! $start_date ) {
		return '';
	}

	$end = get_field( 'datum_zavrsetka' );
	if ( $end ) {
		$end_date = DateTime::createFromFormat( 'Ymd', $end );
		if ( $end_date ) {
			if ( $start_date->format( 'Y' ) !== $end_date->format( 'Y' ) ) {
				$start_format = 'j. n. Y.'; // različita godina: "29. 12. 2026. do 2. 1. 2027."
			} elseif ( $start_date->format( 'n' ) !== $end_date->format( 'n' ) ) {
				$start_format = 'j. n.'; // isti mjesec nije, ista godina: "30. 11. do 3. 12. 2026."
			} else {
				$start_format = 'j.'; // isti mjesec i godina: "9. do 11. 3. 2027."
			}

			return esc_html( date_i18n( $start_format, $start_date->getTimestamp() ) . ' do ' . date_i18n( 'j. n. Y.', $end_date->getTimestamp() ) );
		}
	}

	return esc_html( date_i18n( 'j. n. Y.', $start_date->getTimestamp() ) );
}
add_shortcode( 'codupo_termin_datum_raspon', 'codupo_termin_datum_raspon' );

function codupo_taxonomy_slug( $atts ) {
	$atts = shortcode_atts( [
		'taxonomy' => 'kategorija-edukacije',
	], $atts, 'codupo_taxonomy_slug' );

	$terms = get_the_terms( get_the_ID(), $atts['taxonomy'] );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return esc_html( $terms[0]->slug );
}
add_shortcode( 'codupo_taxonomy_slug', 'codupo_taxonomy_slug' );
