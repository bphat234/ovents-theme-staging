<?php
/**
 * Front-end performance tweaks (unused core assets, emoji).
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
 * Google Fonts stylesheet URL (Playfair Display + Google Sans).
 */
function ovents_google_fonts_stylesheet_url() {
	return 'https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap';
}

/**
 * Preconnect and non-render-blocking fonts CSS.
 */
function ovents_output_fonts_head_tags() {
	if ( is_admin() ) {
		return;
	}
	$fonts_url = ovents_google_fonts_stylesheet_url();
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="preload" as="style" href="' . esc_url( $fonts_url ) . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
	echo '<noscript><link rel="stylesheet" href="' . esc_url( $fonts_url ) . '"></noscript>' . "\n";
}
add_action( 'wp_head', 'ovents_output_fonts_head_tags', 2 );