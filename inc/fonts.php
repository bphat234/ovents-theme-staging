<?php
/**
 * Self-hosted Playfair + Google Sans preload helpers.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Latin unicode-range shared by theme display faces.
 */
function ovents_font_unicode_range_latin() {
	return 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD';
}

/**
 * @font-face rules inlined in critical CSS and included in main stylesheet.
 */
function ovents_font_face_css() {
	$fonts_uri = get_theme_file_uri( 'assets/fonts/' );
	$latin     = ovents_font_unicode_range_latin();

	$gs_url = ovents_google_sans_latin_woff2_url();

	return '@font-face{font-family:"Playfair Display";font-style:normal;font-weight:400 500;font-display:swap;src:url('
		. esc_url( $fonts_uri . 'playfair-display-latin.woff2' )
		. ') format("woff2");unicode-range:' . $latin . '}'
		. '@font-face{font-family:"Playfair Display";font-style:italic;font-weight:400;font-display:swap;src:url('
		. esc_url( $fonts_uri . 'playfair-display-latin-italic.woff2' )
		. ') format("woff2");unicode-range:' . $latin . '}'
		. '@font-face{font-family:"Google Sans";font-style:normal;font-weight:400 500;font-display:swap;src:url('
		. esc_url( $gs_url )
		. ') format("woff2");unicode-range:' . $latin . '}';
}

/**
 * Google Sans CSS (no Playfair — self-hosted).
 */
function ovents_google_sans_stylesheet_url() {
	return 'https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500&display=swap';
}

/**
 * Google Sans Latin woff2 (400 and 500 share this file on current Google Fonts build).
 */
function ovents_google_sans_latin_woff2_url() {
	// Latin unicode-range only (~36 KiB); do not preload the multi-subset / symbols file (~950 KiB+).
	return 'https://fonts.gstatic.com/s/googlesans/v76/4UasrENHsxJlGDuGo1OIlJfC6l_24rlCK1Yo_Iqcsih3SAyH6cAwhX9RPjIUvbQoi-E.woff2';
}