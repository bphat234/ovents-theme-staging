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
		'title'                   => 'Erica & Samuel wedding planning London | Ovents',
		'description'             => 'Erica & Samuel wedding planning London, planned by Ovents.',
		'focus_keyword'           => 'Erica & Samuel wedding planning London',
		'focus_keyword_secondary' => 'London wedding planning',
		'intro'                   => 'Erica & Samuel wedding planning London, coordinated by Ovents, unfolded across scenic outdoor settings with careful guest flow from ceremony to reception.',
		'content'                 => '<p><strong>Erica &amp; Samuel wedding planning London</strong> by Ovents covered coordination across their celebration, from outdoor portraits to the reception. Explore <a href="/weddings/">London wedding planning</a> or <a href="/contact/">contact us</a> about your date.</p><h2>Erica &amp; Samuel wedding planning London</h2><p>See more in our <a href="/portfolio/">event portfolio</a> and <a href="/wedding-planner-cost-uk/">wedding planner cost</a> guide.</p>',
	),
	'funmi-yemi'         => array(
		'title'                   => 'Funmi & Yemi | Wedding coordination London | Ovents',
		'description'             => 'On-the-day and supplier coordination for Funmilola and Opeyemi\'s wedding at Regency Banqueting Suite in Tottenham, on 18 October 2025. By Ovents.',
		'focus_keyword'           => 'wedding coordination London',
		'focus_keyword_secondary' => '',
		'intro'                   => 'Ovents provided on-the-day and supplier coordination for Funmilola and Opeyemi\'s wedding at Regency Banqueting Suite in Tottenham, on 18 October 2025.',
		'content'                 => '',
	),
		'the-planners-table' => array(
			'title'                   => "The Planner's Table lunch and learn | Ovents",
			'description'             => "The Planner's Table lunch and learn for event professionals, organised by Ovents in April 2026.",
			'focus_keyword'           => "The Planner's Table lunch and learn",
			'focus_keyword_secondary' => 'event professionals',
			'intro'                   => "In April 2026, Ovents organised The Planner's Table, a lunch and learn for event professionals, wedding planners, coordinators and creatives.",
			'content'                 => "<p><strong>The Planner's Table lunch and learn</strong> brought <strong>event professionals</strong> together for brunch, practical sessions and honest conversations hosted by Ovents in April 2026.</p><h2>The Planner's Table lunch and learn</h2><p>For corporate hosting, see <a href=\"/corporate-events/\">corporate event planning</a> or <a href=\"/contact/\">contact Ovents</a>.</p>",
		),
	'gloria-daniel'      => array(
		'title'                   => 'Gloria & Daniel | Wedding coordination London | Ovents',
		'description'             => 'On-the-day and supplier coordination for Gloria and Daniel\'s 4-in-1 celebration in North London, with around 450 guests. Coordinated by Ovents.',
		'focus_keyword'           => 'wedding coordination London',
		'focus_keyword_secondary' => '',
		'intro'                   => 'Ovents provided on-the-day and supplier coordination for Gloria and Daniel\'s wedding in North London in March 2026.',
		'content'                 => '',
	),
	'ayo-taboka'         => array(
		'title'                   => 'Ayo & Taboka | Wedding coordination London | Ovents',
		'description'             => 'On-the-day and supplier coordination for Ayo and Taboka\'s wedding at Porchester Hall in Bayswater, September 2026, for around 200 guests. By Ovents.',
		'focus_keyword'           => 'wedding coordination London',
		'focus_keyword_secondary' => '',
		'intro'                   => 'Ovents provided on-the-day and supplier coordination for Ayo and Taboka\'s wedding at Porchester Hall in Bayswater, in September 2026.',
		'content'                 => '',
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