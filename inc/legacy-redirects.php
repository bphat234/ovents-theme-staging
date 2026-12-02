<?php
/**
 * High-priority 301 map for selected legacy Wix paths (overrides Rank Math where paths differ).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Source path (lowercase, no trailing slash) => absolute destination URL.
 *
 * @return array<string, string>
 */
function ovents_legacy_redirect_map() {
	return array(
		'/projects'                                                                                         => 'https://ovents.co.uk/portfolio/',
		'/post/why-on-the-day-coordination-matters'                                                          => 'https://ovents.co.uk/full-planning-vs-partial-planning-vs-on-the-day-coordination/',
		'/services-1-2-1' => 'https://ovents.co.uk/parties/',
		'/testimonials'   => 'https://ovents.co.uk/about/',
		'/post/streamlining-corporate-event-planning-in-london-with-professional-event-coordination-london' => 'https://ovents.co.uk/full-planning-vs-partial-planning-vs-on-the-day-coordination/',
		'/post/creating-unforgettable-luxury-events-in-london-mastering-luxury-event-planning-london'         => 'https://ovents.co.uk/luxury-event-planning-london/',
		'/post/crafting-flawless-luxury-events-in-the-uk-exclusive-event-planning-uk'                         => 'https://ovents.co.uk/luxury-event-planning-london/',
		'/post/elevating-events-through-luxury-management-premium-event-management-insights'                  => 'https://ovents.co.uk/luxury-event-planning-london/',
		'/post/luxury-event-management-tailored-to-london'                                                    => 'https://ovents.co.uk/luxury-event-planning-london/',
		'/post/why-hiring-an-event-planner-in-london-and-the-southeast-is-essential-for-elevating-your-event' => 'https://ovents.co.uk/hiring-corporate-event-planner-london/',
	);
}

/**
 * Whether this request should be considered for a legacy redirect.
 */
function ovents_legacy_redirect_applies() {
	if ( is_admin() ) {
		return false;
	}
	if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
		return false;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return false;
	}
	if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
		return false;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	if ( false !== stripos( $uri, 'wp-login.php' ) ) {
		return false;
	}
	return true;
}

/**
 * Normalise the request path for map lookup.
 *
 * @return string Normalised path (leading slash, no trailing slash; '/' for site root).
 */
function ovents_legacy_redirect_request_path() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || '' === $path ) {
		return '/';
	}
	$path = strtolower( untrailingslashit( $path ) );
	return '' === $path ? '/' : $path;
}

/**
 * Run legacy redirects on parse_request (before template_redirect).
 *
 * Rank Math redirections usually hook template_redirect; running here avoids DB rules
 * winning on paths we remap to a different canonical URL than Rank Math still has stored.
 */
function ovents_maybe_legacy_redirect() {
	if ( ! ovents_legacy_redirect_applies() ) {
		return;
	}
	$path = ovents_legacy_redirect_request_path();
	$map  = ovents_legacy_redirect_map();
	if ( ! isset( $map[ $path ] ) ) {
		return;
	}
	wp_safe_redirect( $map[ $path ], 301 );
	exit;
}
add_action( 'parse_request', 'ovents_maybe_legacy_redirect', 1 );