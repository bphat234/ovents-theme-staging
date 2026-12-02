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
			'post_title'              => 'Erica & Samuel wedding planning London',
			'title'                   => 'Erica & Samuel wedding planning London | Ovents',
			'description'             => 'Erica & Samuel wedding planning London, planned by Ovents.',
			'focus_keyword'           => 'Erica & Samuel wedding planning London',
			'focus_keyword_secondary' => 'London wedding planning',
			'intro'                   => 'Erica & Samuel wedding planning London, coordinated by Ovents, unfolded across scenic outdoor settings with careful guest flow from ceremony to reception.',
			'content'                 => '<p><strong>Erica &amp; Samuel wedding planning London</strong> by Ovents covered coordination across their celebration, from outdoor portraits to the reception. Explore <a href="/weddings/">London wedding planning</a> or <a href="/contact/">contact us</a> about your date.</p><h2>Erica &amp; Samuel wedding planning London</h2><p>See more in our <a href="/portfolio/">event portfolio</a> and <a href="/wedding-planner-cost-uk/">wedding planner cost</a> guide.</p>',
		),
		'funmi-yemi'         => array(
			'post_title'              => 'Funmi & Yemi wedding planning London',
			'title'                   => 'Funmi & Yemi wedding planning London | Ovents',
			'description'             => 'Funmi & Yemi wedding planning London, planned by Ovents.',
			'focus_keyword'           => 'Funmi & Yemi wedding planning London',
			'focus_keyword_secondary' => 'luxury wedding London',
			'intro'                   => 'Funmi & Yemi wedding planning London with Ovents brought personalised details, thoughtful arrivals and calm supplier coordination across their October celebration.',
			'content'                 => '<p><strong>Funmi &amp; Yemi wedding planning London</strong> showcases a luxury wedding with curated styling, guest welcome moments and seamless transitions planned by Ovents. Learn about <a href="/weddings/">luxury wedding London</a> support or <a href="/contact/">book a consultation</a>.</p><h2>Funmi &amp; Yemi wedding planning London</h2><p>Read <a href="/how-to-choose-a-wedding-planner-london/">how to choose a wedding planner</a> or browse our <a href="/portfolio/">portfolio</a>.</p>',
		),
		'the-planners-table' => array(
			'post_title'              => "The Planner's Table lunch and learn",
			'title'                   => "The Planner's Table lunch and learn | Ovents",
			'description'             => "The Planner's Table lunch and learn for event professionals, organised by Ovents in April 2026.",
			'focus_keyword'           => "The Planner's Table lunch and learn",
			'focus_keyword_secondary' => 'event professionals',
			'intro'                   => "In April 2026, Ovents organised The Planner's Table, a lunch and learn for event professionals, wedding planners, coordinators and creatives.",
			'content'                 => "<p><strong>The Planner's Table lunch and learn</strong> brought <strong>event professionals</strong> together for brunch, practical sessions and honest conversations hosted by Ovents in April 2026.</p><h2>The Planner's Table lunch and learn</h2><p>For corporate hosting, see <a href=\"/corporate-events/\">corporate event planning</a> or <a href=\"/contact/\">contact Ovents</a>.</p>",
		),
		'gloria-daniel'      => array(
			'post_title'              => 'Gloria & Daniel wedding planning London',
			'title'                   => 'Gloria & Daniel wedding planning London | Ovents',
			'description'             => 'Gloria & Daniel wedding planning London, planned by Ovents.',
			'focus_keyword'           => 'Gloria & Daniel wedding planning London',
			'focus_keyword_secondary' => 'wedding coordination London',
			'intro'                   => 'Gloria & Daniel wedding planning London with Ovents focused on wedding coordination London couples need for a smooth, guest-led celebration.',
			'content'                 => '<p><strong>Gloria &amp; Daniel wedding planning London</strong> highlights <strong>wedding coordination London</strong> teams rely on for supplier timing, guest care and a polished run of show. Explore <a href="/weddings/">wedding planning</a> or <a href="/contact/">enquire</a>.</p><h2>Gloria &amp; Daniel wedding planning London</h2><p>Compare <a href="/full-planning-vs-partial-planning-vs-on-the-day-coordination/">planning levels</a> in our journal.</p>',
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