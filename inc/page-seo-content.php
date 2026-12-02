<?php
/**
 * Editor-only SEO body copy for marketing pages (Rank Math analyzer).
 * Front-end templates do not print this HTML on template-driven views.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WP admin post titles that include the focus keyword (slug unchanged).
 *
 * @return array<string, string> slug => post_title
 */
function ovents_page_seo_post_titles() {
	return array(
		'home'             => 'Luxury event planner London — Home',
		'weddings'         => 'Luxury wedding planner London — Wedding planning',
		'corporate-events' => 'Corporate event planner London — Corporate events',
		'parties'          => 'Private party planner London — Private parties',
		'about'            => 'Luxury event planners in London — About',
		'contact'          => 'Contact event planner London',
		'faq'              => 'Event planning FAQs — Ovents',
		'blog'             => 'London wedding and event planning journal',
	);
}

/**
 * HTML for page editor (post_content).
 *
 * @return array<string, string> slug => html (home uses slug home not in page-content.json)
 */
function ovents_page_seo_content_map() {
	return array(
		'home'             => '<p>Ovents is a <strong>luxury event planner London</strong> couples and companies trust for weddings, corporate events and private parties across the UK. Our team handles planning and coordination so hosts can be present on the day.</p><h2>Luxury event planner London services</h2><p>From <a href="/weddings/">luxury wedding planning</a> and <a href="/corporate-events/">corporate event planning</a> to <a href="/parties/">private party planning</a>, we shape each brief around your guests, venue and priorities. Read practical guides in our <a href="/blog/">London wedding and event planning journal</a> or <a href="/contact/">contact an event planner in London</a> to start a conversation.</p>',
		'weddings'         => '<p>Looking for a <strong>luxury wedding planner London</strong> teams trust for full planning or on-the-day coordination? Ovents plans weddings across the UK with clear timelines, supplier liaison and guest-focused delivery.</p><h2>Luxury wedding planner London packages</h2><p>Compare <a href="/wedding-planner-cost-uk/">wedding planner cost in the UK</a>, explore <a href="/full-planning-vs-partial-planning-vs-on-the-day-coordination/">full planning vs partial planning</a>, or see <a href="/portfolio/">selected weddings</a> we have coordinated. <a href="/contact/">Contact us</a> when you are ready to brief your date and venue.</p>',
		'corporate-events' => '<p>Ovents is a <strong>corporate event planner London</strong> businesses call on for launches, conferences, awards dinners and client hospitality. We plan and coordinate suppliers, guest flow and run sheets so your team can host with confidence.</p><h2>Corporate event planner London support</h2><p>Use our <a href="/corporate-event-planning-checklist/">corporate event planning checklist</a> and guide to <a href="/plan-product-launch-conference-london/">plan a product launch in London</a>. For awards evenings, see <a href="/plan-company-awards-dinner-london/">plan a company awards dinner in London</a>. <a href="/contact/">Request a quote</a> or browse the <a href="/faq/">event planning FAQs</a>.</p>',
		'parties'          => '<p>Need a <strong>private party planner London</strong> families rely on for milestone birthdays, anniversaries and celebrations? Ovents plans private parties across the UK with thoughtful guest logistics and calm coordination on the night.</p><h2>Private party planner London ideas</h2><p>Start with <a href="/milestone-birthday-party-ideas/">milestone birthday party ideas</a> or <a href="/choose-private-party-venue-london/">choose a private party venue in London</a>. Explore <a href="/wedding-party-entertainment-ideas/">wedding party entertainment ideas</a> that work for mixed guest lists. <a href="/contact/">Get in touch</a> to discuss your date.</p>',
		'about'            => '<p>We are <strong>luxury event planners in London</strong>, planning and coordinating weddings, corporate events and private celebrations across the UK. This page introduces the Ovents team and how we work with clients and suppliers.</p><h2>Luxury event planners in London</h2><p>Read our <a href="/faq/">event planning FAQs</a>, browse the <a href="/portfolio/">event portfolio</a>, or <a href="/contact/">contact event planner London</a> teams about your brief. Journal guides sit in our <a href="/blog/">London wedding and event planning journal</a>.</p>',
		'contact'          => '<p>To <strong>contact event planner London</strong> specialists at Ovents, use the form on this page or email <a href="mailto:info@ovents.co.uk">info@ovents.co.uk</a>. Tell us your event type, date, location and guest numbers so we can suggest next steps.</p><h2>Contact event planner London</h2><p>We plan <a href="/weddings/">weddings</a>, <a href="/corporate-events/">corporate events</a> and <a href="/parties/">private parties</a>. For quick answers, see <a href="/faq/">event planning FAQs</a> before you <a href="/contact/">submit an enquiry</a>.</p>',
		'faq'              => '<p>These <strong>event planning FAQs</strong> cover how Ovents works as a London event planner serving clients across the UK, from first enquiry to on-the-day coordination.</p><h2>Event planning FAQs</h2><p>Explore <a href="/weddings/">wedding planning</a>, <a href="/corporate-events/">corporate events</a> and <a href="/parties/">private parties</a>, or read the <a href="/blog/">London wedding and event planning journal</a>. Still unsure? <a href="/contact/">Contact event planner London</a> staff with your date and venue.</p>',
		'blog'             => '<p>Welcome to the <strong>London wedding and event planning journal</strong> from Ovents: practical guides on weddings, corporate events and private celebrations, written for hosts planning in London and across the UK.</p><h2>London wedding and event planning journal</h2><p>Start with <a href="/wedding-planner-cost-uk/">wedding planner cost in the UK</a>, <a href="/corporate-event-planning-checklist/">corporate event planning checklist</a> or <a href="/how-to-choose-a-wedding-planner-london/">how to choose a wedding planner in London</a>. <a href="/contact/">Contact us</a> about <a href="/weddings/">wedding planning</a> and <a href="/corporate-events/">corporate event planning</a>.</p>',
	);
}

/**
 * Resolve page ID by SEO slug (home = front page).
 *
 * @param string $slug Config slug.
 */
function ovents_page_seo_page_id( $slug ) {
	if ( 'home' === $slug ) {
		$home = get_page_by_path( 'home' );
		return $home ? (int) $home->ID : (int) get_option( 'page_on_front' );
	}
	$page = get_page_by_path( $slug );
	return $page ? (int) $page->ID : 0;
}