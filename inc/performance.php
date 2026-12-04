<?php
/**
 * Front-end performance tweaks (unused core assets, emoji, fonts, critical CSS).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stop core global styles (stylesheet + inline preset CSS) on the front end.
 */
function ovents_disable_front_global_styles() {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	if ( function_exists( 'wp_global_styles_render_svg_filters' ) ) {
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	}
}
add_action( 'init', 'ovents_disable_front_global_styles', 100 );

/**
 * Dequeue block editor CSS and related styles on the public site.
 */
function ovents_dequeue_unused_front_styles() {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_deregister_style( 'wp-block-library' );
	wp_deregister_style( 'global-styles' );
	wp_deregister_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'ovents_dequeue_unused_front_styles', 100 );

/**
 * Disable emoji scripts and styles on the front end only.
 */
function ovents_disable_front_emoji() {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'ovents_disable_front_emoji' );

add_filter(
	'emoji_svg_url',
	static function () {
		return '';
	}
);

/**
 * Strip duplicate blocking Google Fonts stylesheets (keep preload-onload pattern only).
 *
 * @param string $html   Link tag HTML.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @return string
 */
function ovents_block_blocking_google_fonts_link( $html, $handle, $href ) {
	if ( is_admin() ) {
		return $html;
	}
	$href = (string) $href;
	if ( false === strpos( $href, 'fonts.googleapis.com' ) ) {
		return $html;
	}
	// Keep non-blocking preload-onload pattern from the theme; drop render-blocking stylesheets.
	if ( false !== stripos( $html, 'rel="preload"' ) || false !== stripos( $html, "rel='preload'" ) ) {
		return $html;
	}
	return '';
}
add_filter( 'style_loader_tag', 'ovents_block_blocking_google_fonts_link', 99, 3 );

/**
 * Dequeue any enqueued Google Fonts CSS so only the theme's async head tags remain.
 */
function ovents_dequeue_blocking_google_fonts() {
	if ( is_admin() ) {
		return;
	}
	global $wp_styles;
	if ( ! $wp_styles instanceof WP_Styles ) {
		return;
	}
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( ! isset( $wp_styles->registered[ $handle ] ) ) {
			continue;
		}
		$src = (string) $wp_styles->registered[ $handle ]->src;
		if ( false !== strpos( $src, 'fonts.googleapis.com' ) ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ovents_dequeue_blocking_google_fonts', 999 );
add_action( 'wp_print_styles', 'ovents_dequeue_blocking_google_fonts', 999 );

/**
 * Load full theme CSS without blocking first paint.
 *
 * @param string $html   Link tag HTML.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @param string $media  Media attribute.
 * @return string
 */
function ovents_async_theme_stylesheet_tag( $html, $handle, $href, $media ) {
	if ( is_admin() || 'ovents-style' !== $handle ) {
		return $html;
	}
	$href = esc_url( $href );
	return '<link rel="preload" as="style" href="' . $href . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n"
		. '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'ovents_async_theme_stylesheet_tag', 10, 4 );

/**
 * Critical above-the-fold CSS (first viewport chrome + heroes).
 */
function ovents_critical_css_contents() {
	$path = get_theme_file_path( 'assets/critical.css' );
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return (string) file_get_contents( $path );
}

/**
 * Inline critical CSS and font faces in head.
 */
function ovents_output_critical_css() {
	if ( is_admin() ) {
		return;
	}
	$css = '';
	if ( function_exists( 'ovents_font_face_css' ) ) {
		$css .= ovents_font_face_css();
	}
	$css .= ovents_critical_css_contents();
	if ( '' === $css ) {
		return;
	}
	echo '<style id="ovents-critical-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'ovents_output_critical_css', 1 );

/**
 * Preconnect, font preloads, and async Google Sans CSS.
 */
function ovents_output_fonts_head_tags() {
	if ( is_admin() || ! function_exists( 'ovents_google_sans_stylesheet_url' ) ) {
		return;
	}
	$fonts_url    = ovents_google_sans_stylesheet_url();
	$sans_woff2   = ovents_google_sans_latin_woff2_url();
	$playfair_uri = get_theme_file_uri( 'assets/fonts/playfair-display-latin.woff2' );

	echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $sans_woff2 ) . '" crossorigin>' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $playfair_uri ) . '" crossorigin>' . "\n";
	echo '<link rel="preload" as="style" href="' . esc_url( $fonts_url ) . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
	echo '<noscript><link rel="stylesheet" href="' . esc_url( $fonts_url ) . '"></noscript>' . "\n";
}
add_action( 'wp_head', 'ovents_output_fonts_head_tags', 2 );

/**
 * @deprecated Use ovents_google_sans_stylesheet_url().
 */
function ovents_google_fonts_stylesheet_url() {
	return function_exists( 'ovents_google_sans_stylesheet_url' )
		? ovents_google_sans_stylesheet_url()
		: '';
}