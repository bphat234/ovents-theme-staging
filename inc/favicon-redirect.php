<?php
/**
 * Redirect bare /favicon.ico requests to the WordPress site icon.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Browsers often request /favicon.ico directly; send them to the customised site icon.
 */
function ovents_redirect_favicon_ico_request() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || '/favicon.ico' !== $path ) {
		return;
	}

	if ( ! has_site_icon() ) {
		return;
	}

	$icon_url = get_site_icon_url( 32 );
	if ( ! $icon_url ) {
		return;
	}

	wp_safe_redirect( $icon_url, 301 );
	exit;
}

add_action( 'template_redirect', 'ovents_redirect_favicon_ico_request', 0 );