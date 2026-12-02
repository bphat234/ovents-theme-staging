<?php
/**
 * Theme media URLs (hero video, etc.).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Homepage service column backgrounds (Wix static.wixstatic.com assets).
 *
 * @return array<string, string> Filename under assets/img/.
 */
function ovents_home_service_images() {
	return array(
		'weddings'  => 'content-erica-samuel-sweetheart-table',
		'corporate' => 'card-service-corporate',
		'parties'   => 'card-service-parties',
	);
}

/**
 * Theme JS URI and version (prefers readable *.min.js when present).
 *
 * @param string $relative_no_ext Path without extension, e.g. assets/js/main.
 * @return array{0: string, 1: string} uri, version.
 */
function ovents_theme_script_asset( $relative_no_ext ) {
	$relative_no_ext = ltrim( (string) $relative_no_ext, '/' );
	$min_rel         = $relative_no_ext . '.min.js';
	$min_path        = get_template_directory() . '/' . $min_rel;
	if ( is_readable( $min_path ) ) {
		return array(
			get_theme_file_uri( $min_rel ),
			(string) filemtime( $min_path ),
		);
	}
	return array(
		get_theme_file_uri( $relative_no_ext . '.js' ),
		OVENTS_VERSION,
	);
}
