<?php
/**
 * Portfolio event SEO (Rank Math meta per ovents_portfolio slug).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array{title: string, description: string, focus_keyword: string, focus_keyword_secondary?: string}>
 */
function ovents_portfolio_seo_config() {
	return array(
		'erica-samuel'       => array(
			'title'                  => 'Erica & Samuel wedding planning London | Ovents',
			'description'            => 'Erica & Samuel wedding planning London, planned by Ovents.',
			'focus_keyword'          => 'Erica & Samuel wedding planning London',
			'focus_keyword_secondary' => 'London wedding planning',
		),
		'funmi-yemi'         => array(
			'title'                  => 'Funmi & Yemi wedding planning London | Ovents',
			'description'            => 'Funmi & Yemi wedding planning London, planned by Ovents.',
			'focus_keyword'          => 'Funmi & Yemi wedding planning London',
			'focus_keyword_secondary' => 'luxury wedding London',
		),
		'the-planners-table' => array(
			'title'                  => "The Planner's Table lunch and learn | Ovents",
			'description'            => "The Planner's Table lunch and learn for event professionals, organised by Ovents in April 2026.",
			'focus_keyword'          => "The Planner's Table lunch and learn",
			'focus_keyword_secondary' => 'event professionals',
		),
		'gloria-daniel'      => array(
			'title'                  => 'Gloria & Daniel wedding planning London | Ovents',
			'description'            => 'Gloria & Daniel wedding planning London, planned by Ovents.',
			'focus_keyword'          => 'Gloria & Daniel wedding planning London',
			'focus_keyword_secondary' => 'wedding coordination London',
		),
	);
}

/**
 * SEO row for a portfolio event (curated map only).
 *
 * @param WP_Post $post Portfolio post.
 * @return array{title: string, description: string, focus_keyword: string}|null
 */
function ovents_portfolio_seo_row_for_post( WP_Post $post ) {
	$map = ovents_portfolio_seo_config();
	if ( isset( $map[ $post->post_name ] ) ) {
		return $map[ $post->post_name ];
	}
	return null;
}