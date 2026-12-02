<?php
/**
 * Journal post SEO (Rank Math title, description, focus keyword).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array{title: string, description: string, focus_keyword: string}>
 */
function ovents_journal_seo_config() {
	return array(
		'wedding-planner-cost-uk'                                      => array(
			'title'         => 'Wedding planner cost in the UK | Ovents',
			'description'   => 'Wedding planner cost in the UK: how packages differ, and what to budget for planning and coordination with Ovents.',
			'focus_keyword' => 'wedding planner cost',
		),
		'full-planning-vs-partial-planning-vs-on-the-day-coordination' => array(
			'title'         => 'Full planning vs partial planning | Ovents',
			'description'   => 'Full planning vs partial planning vs on-the-day coordination, so you can choose the right level of support.',
			'focus_keyword' => 'full planning vs partial planning',
		),
		'how-to-choose-a-wedding-planner-london'                       => array(
			'title'         => 'Choose a wedding planner in London | Ovents',
			'description'   => 'How to choose a wedding planner in London: questions to ask, red flags, and how we work at Ovents.',
			'focus_keyword' => 'choose a wedding planner',
		),
		'corporate-event-planning-checklist'                           => array(
			'title'         => 'Corporate Event Planning Checklist London | Ovents',
			'description'   => 'A practical corporate event planning checklist for launches, conferences and client events in London and across the UK.',
			'focus_keyword' => 'corporate event planning checklist',
		),
		'plan-product-launch-conference-london'                        => array(
			'title'         => 'Product launch event in London | Ovents',
			'description'   => 'How to plan a product launch event or conference in London: timelines, suppliers and guest experience.',
			'focus_keyword' => 'product launch event',
			'post_title'    => 'Plan a product launch event in London',
		),
		'milestone-birthday-party-ideas'                               => array(
			'title'         => 'Milestone Birthday Party Ideas London | Ovents',
			'description'   => 'Milestone birthday party ideas and planning tips for 21st, 30th, 40th or 50th celebrations, from venues to guest flow.',
			'focus_keyword' => 'milestone birthday party ideas',
		),
		'wedding-party-entertainment-ideas'                            => array(
			'title'         => 'Wedding Party Entertainment Ideas UK | Ovents',
			'description'   => 'Wedding party entertainment ideas that suit your guest list, venue and tone—without overwhelming the day.',
			'focus_keyword' => 'wedding party entertainment ideas',
			'post_title'    => 'Wedding party entertainment ideas guests love',
		),
		'plan-company-awards-dinner-london'                            => array(
			'title'         => 'Plan a company awards dinner in London | Ovents',
			'description'   => 'Plan a company awards dinner in London: the brief, venue, programme, supplier coordination and a simple timeline from first meeting to follow-up.',
			'focus_keyword' => 'plan a company awards dinner in London',
		),
		'choose-private-party-venue-london'                            => array(
			'title'         => 'Choose a private party venue in London | Ovents',
			'description'   => 'How to choose a private party venue in London: capacity, layout, logistics and questions to ask before you book.',
			'focus_keyword' => 'choose a private party venue in London',
		),
		'london-wedding-guest-logistics'                               => array(
			'title'         => 'Wedding guest logistics London | Ovents',
			'description'   => 'Wedding guest logistics London: transport, timings, accommodation and communications so guests move through your day smoothly.',
			'focus_keyword' => 'wedding guest logistics',
		),
		'questions-to-ask-london-wedding-venue'                        => array(
			'title'         => 'Questions to ask a wedding venue London | Ovents',
			'description'   => 'Questions to ask a wedding venue in London before you book: capacity, inclusions, suppliers, noise limits and logistics.',
			'focus_keyword' => 'questions to ask a wedding venue',
		),
		'wedding-planner-vs-venue-coordinator'                         => array(
			'title'         => 'Wedding planner vs venue coordinator | Ovents',
			'description'   => 'Wedding planner vs venue coordinator explained: who does what, and how both roles keep your London wedding on track.',
			'focus_keyword' => 'wedding planner vs venue coordinator',
		),
		'wedding-planning-timeline-london'                             => array(
			'title'         => 'Wedding planning timeline London | Ovents',
			'description'   => 'A wedding planning timeline London couples can follow from 12 months out: bookings, suppliers and the run-up to the day.',
			'focus_keyword' => 'wedding planning timeline',
		),
	);
}

/**
 * SEO row for a journal post (curated map only on front end unless fallback requested).
 *
 * @param WP_Post $post Post object.
 * @return array{title: string, description: string, focus_keyword: string}|null
 */
function ovents_journal_seo_row_for_post( WP_Post $post ) {
	$map = ovents_journal_seo_config();
	if ( isset( $map[ $post->post_name ] ) ) {
		return $map[ $post->post_name ];
	}
	return null;
}