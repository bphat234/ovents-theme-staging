<?php
/**
 * FAQ copy for service-page FAQPage JSON-LD (matches visible accordions).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $slug home|weddings|corporate-events|parties|contact
 * @return array<int, array{question: string, answer: string}>
 */
function ovents_service_page_faq_schema_items( $slug ) {
	$maps = array(
		'home' => array(
			array(
				'question' => 'Where is Ovents based, and do you work across the UK?',
				'answer'   => 'We are based in London, and we plan and coordinate events across the UK.',
			),
			array(
				'question' => 'What types of events do you plan?',
				'answer'   => 'We offer event planning and coordination for weddings, corporate events and private parties.',
			),
			array(
				'question' => 'What is the difference between event planning and on-the-day coordination?',
				'answer'   => 'Planning is the work before the day: the brief, budget, venue, suppliers and timeline. On-the-day coordination is the work of delivering that plan on the day. We offer full planning, partial planning and on-the-day coordination.',
			),
			array(
				'question' => 'How do we enquire?',
				'answer'   => 'Use our contact form, and tell us your date, location and event type if you have them.',
			),
			array(
				'question' => 'Is the first consultation free?',
				'answer'   => 'Yes. We begin with a free consultation, then send an itemised proposal and clear next steps, with no obligation.',
			),
		),
		'weddings' => array(
			array(
				'question' => 'What is the difference between full planning, partial planning and on-the-day coordination?',
				'answer'   => 'Full planning starts at the beginning: research, suppliers, timelines and decisions, then the day itself. A partial wedding planner joins once you have already started, often after the venue is booked, and completes the remaining planning as well as running the day. On-the-day coordination delivers the plan on the wedding day. We offer all three. There is a fuller comparison in our guide to full, partial or on-the-day wedding planning.',
			),
			array(
				'question' => 'Can we book a partial wedding planner or coordination only?',
				'answer'   => 'Yes. Tell us what you have already booked, and we will outline Lite (partial) support or on-the-day coordination.',
			),
			array(
				'question' => 'Do you plan weddings outside London?',
				'answer'   => 'Yes. We are based in London and work across the UK, including England, Scotland, Wales and Northern Ireland.',
			),
			array(
				'question' => 'Do you work on multicultural or multi-part weddings?',
				'answer'   => 'Yes. We regularly support celebrations with more than one event, outfit changes, venue changes and a detailed guest flow.',
			),
			array(
				'question' => 'How much does a wedding planner cost in the UK?',
				'answer'   => 'Every proposal is itemised after a free consultation. The cost depends on your date, location, guest numbers and the level of planning or coordination you need. You can also read our guide to wedding planner cost in the UK.',
			),
		),
		'corporate-events' => array(
			array(
				'question' => 'What does a corporate event planner in London do?',
				'answer'   => 'A corporate event planner, or corporate event organiser, looks after the brief, budget and timeline, finds or liaises with the venue and suppliers, and coordinates guests and the day itself, so your team can host. Ovents does this for launches, conferences, awards dinners, client hospitality and staff celebrations, in London and across the UK.',
			),
			array(
				'question' => 'What types of corporate events do you plan?',
				'answer'   => 'Conferences, seminars and networking events, product launches and brand activations, galas and awards dinners, corporate Christmas parties and staff celebrations, and client receptions.',
			),
			array(
				'question' => 'How much does a corporate event planner cost?',
				'answer'   => 'Every event receives a tailored quote, based on the package, the size of the event and how early we are involved. There is no single price. You can read how corporate event planner costs work in the UK, or book a free discovery call and we will talk it through.',
			),
			array(
				'question' => 'Can you work with our in-house team or agency?',
				'answer'   => 'Yes. We work with internal teams, agencies and AV partners, and we follow your brand guidelines, so guests meet one joined-up experience.',
			),
			array(
				'question' => 'Do you plan corporate events across the UK?',
				'answer'   => 'Yes. We are based in London and plan events across the UK, including Essex, Surrey, Hertfordshire, Kent and Sussex.',
			),
			array(
				'question' => 'Do you offer a post-event wrap-up?',
				'answer'   => 'Yes. We can help with supplier reconciliation and a short feedback summary where you need it.',
			),
		),
		'parties' => array(
			array(
				'question' => 'What does a private party planner in London do?',
				'answer'   => 'A private party planner plans and coordinates the celebration so you can be with your guests, not managing suppliers. That usually means the venue, budget and timeline, supplier liaison, a run sheet, and direction on the night. Ovents does this in London and across the UK.',
			),
			array(
				'question' => 'Do you plan birthday, milestone and engagement parties?',
				'answer'   => 'Yes. We plan birthdays, milestone celebrations, bridal and baby showers, graduate balls, anniversaries, engagement parties and larger gatherings, with the same calm, organised approach.',
			),
			array(
				'question' => 'Can you plan parties in private homes?',
				'answer'   => 'Yes. We adapt the logistics to your space, including private homes, restaurants, rooftops and marquee venues.',
			),
			array(
				'question' => 'Can you join just for the night?',
				'answer'   => 'Yes. Our day coordination package is for celebrations you have largely planned yourself. We join around six weeks out, refine the logistics with suppliers, and coordinate on the night.',
			),
			array(
				'question' => 'Do you plan parties outside London?',
				'answer'   => 'Yes. We plan private parties in London and across Essex, Hertfordshire, Surrey, Kent, Sussex and the wider UK.',
			),
		),
		'contact' => array(
			array(
				'question' => 'How do I contact Ovents?',
				'answer'   => 'Use the enquiry form on this page, or email info@ovents.co.uk. Tell us your event type, date, location and guest numbers if you know them.',
			),
			array(
				'question' => 'What should I include in my enquiry?',
				'answer'   => 'Your event type, preferred date, location, approximate guest numbers, and the level of support you need: full planning, Lite planning, or on-the-day coordination.',
			),
			array(
				'question' => 'Is the consultation free, and how soon will you reply?',
				'answer'   => 'Yes, the consultation is free. We aim to respond within one to two business days. For an urgent timeline, call +44 7447 462409.',
			),
			array(
				'question' => 'Which areas do you cover?',
				'answer'   => 'London and UK-wide, including Essex, Hertfordshire, Surrey, Kent and Sussex.',
			),
			array(
				'question' => 'What are your office hours?',
				'answer'   => '9am to 5pm, Monday to Friday.',
			),
		),
	);

	$slug = sanitize_key( $slug );
	return isset( $maps[ $slug ] ) ? $maps[ $slug ] : array();
}

/**
 * @param array<int, array{question: string, answer: string}> $items FAQ items.
 */
function ovents_echo_faqpage_schema( array $items ) {
	if ( empty( $items ) ) {
		return;
	}
	$entities = array();
	foreach ( $items as $item ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['answer'],
			),
		);
	}
	$faq = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}