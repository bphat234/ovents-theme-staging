<?php
/**
 * GA4 + Consent Mode v2 (measurement ID via filter or wp-config).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * GA4 measurement ID — set in wp-config: define( 'OVENTS_GA4_ID', 'G-XXXXXXXX' );
 */
function ovents_ga4_measurement_id() {
	if ( defined( 'OVENTS_GA4_ID' ) && OVENTS_GA4_ID ) {
		return (string) OVENTS_GA4_ID;
	}
	$default_id = '';
	if ( function_exists( 'ovents_is_production_env' ) && ovents_is_production_env() ) {
		$default_id = 'G-3VTHG1EM0P';
	}
	return (string) apply_filters( 'ovents_ga4_measurement_id', $default_id );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		list( $consent_uri, $consent_ver ) = ovents_theme_script_asset( 'assets/js/consent' );
		wp_enqueue_script(
			'ovents-consent',
			$consent_uri,
			array(),
			$consent_ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'ovents-consent',
			'oventsAnalytics',
			array(
				'measurementId' => ovents_ga4_measurement_id(),
			)
		);
	},
	5
);
