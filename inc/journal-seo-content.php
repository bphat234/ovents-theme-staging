<?php
/**
 * Journal SEO intro blocks (prepended when focus keyword missing near start).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Optional opening HTML keyed by post slug.
 *
 * @return array<string, string>
 */
function ovents_journal_seo_intro_map() {
	return array(
		'wedding-planner-cost-uk'                                      => '<p>Understanding <strong>wedding planner cost</strong> in the UK helps you compare packages and budget honestly. This guide explains fees, what drives price and when planning pays for itself.</p>',
		'full-planning-vs-partial-planning-vs-on-the-day-coordination' => '<p>Deciding between <strong>full planning vs partial planning</strong> (and on-the-day coordination) shapes your budget and how involved you want to be. Below we compare all three options clearly.</p>',
		'how-to-choose-a-wedding-planner-london'                       => '<p>Here is how to <strong>choose a wedding planner</strong> in London: questions to ask, red flags to notice and what good planning support feels like before you sign.</p>',
		'corporate-event-planning-checklist'                           => '<p>Use this <strong>corporate event planning checklist</strong> for launches, conferences and client events in London and across the UK so nothing critical slips through.</p>',
		'plan-product-launch-conference-london'                        => '<p>To plan a <strong>product launch event</strong> or conference in London, align timelines, suppliers and guest experience early. This guide walks through each stage.</p>',
		'milestone-birthday-party-ideas'                               => '<p>These <strong>milestone birthday party ideas</strong> suit London hosts celebrating 21st, 30th, 40th or 50th birthdays, from venue feel to guest flow.</p>',
		'wedding-party-entertainment-ideas'                            => '<p>Our <strong>wedding party entertainment ideas</strong> keep guests engaged without overpowering the day—music, hosting and pacing that fit your venue and guest list.</p>',
		'plan-company-awards-dinner-london'                            => '<p>To <strong>plan a company awards dinner in London</strong>, nail the brief, venue, programme and supplier coordination. This article maps a simple timeline from first meeting to follow-up.</p>',
		'choose-private-party-venue-london'                            => '<p>To <strong>choose a private party venue in London</strong>, compare capacity, layout, noise rules and logistics before you book. These questions protect your celebration.</p>',
		'london-wedding-guest-logistics'                               => '<p><strong>Wedding guest logistics</strong> in London means transport, timings, accommodation and clear communications so everyone arrives on time and relaxed.</p>',
		'questions-to-ask-london-wedding-venue'                        => '<p>These <strong>questions to ask a wedding venue</strong> in London cover capacity, inclusions, supplier rules and curfews before you commit to a date.</p>',
		'wedding-planner-vs-venue-coordinator'                         => '<p>Understanding <strong>wedding planner vs venue coordinator</strong> roles stops gaps on the day: who manages suppliers, timelines and guest care.</p>',
		'wedding-planning-timeline-london'                             => '<p>This <strong>wedding planning timeline</strong> for London couples spans twelve months from engagement to the wedding week so key bookings land in the right order.</p>',
	);
}