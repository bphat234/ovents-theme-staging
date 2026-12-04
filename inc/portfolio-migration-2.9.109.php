<?php
/**
 * Portfolio migration for v2.9.109 — Gloria & Daniel, Funmi & Yemi, Ayo & Taboka.
 *
 * Run once to update three portfolio posts and sync SEO from inc/portfolio-seo-config.php.
 * Does NOT re-run full seeder; scoped to slugs: gloria-daniel, funmi-yemi, ayo-taboka.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run the scoped migration for three portfolio posts.
 */
function ovents_portfolio_migration_2_9_109() {
	$target_slugs = array( 'gloria-daniel', 'funmi-yemi', 'ayo-taboka' );
	$seed_items   = ovents_portfolio_seed_items();
	$seo_config   = ovents_portfolio_seo_config();

	foreach ( $seed_items as $item ) {
		$slug = $item['slug'];
		if ( ! in_array( $slug, $target_slugs, true ) ) {
			continue;
		}

		// Find or create the post.
		$existing = get_posts(
			array(
				'name'           => $slug,
				'post_type'      => OVENTS_PORTFOLIO_CPT,
				'post_status'    => 'any',
				'posts_per_page' => 1,
			)
		);

		if ( $existing ) {
			$post_id = $existing[0]->ID;
			// Update post_title to display title from seed (not SEO title).
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => $item['title'],
				)
			);
		} else {
			// Create new draft post for ayo-taboka.
			$post_id = wp_insert_post(
				array(
					'post_title'  => $item['title'],
					'post_name'   => $slug,
					'post_type'   => OVENTS_PORTFOLIO_CPT,
					'post_status' => 'draft',
				)
			);
			if ( is_wp_error( $post_id ) ) {
				continue;
			}
		}

		// Clear post_content for funmi-yemi.
		if ( 'funmi-yemi' === $slug ) {
			wp_update_post(
				array(
					'ID'           => $post_id,
					'post_content' => '',
				)
			);
		}

		// Update all meta fields from seed.
		update_post_meta( $post_id, '_ovents_event_slug', $slug );
		update_post_meta( $post_id, '_ovents_event_type', $item['event_type'] );
		update_post_meta( $post_id, '_ovents_type_label', $item['type_label'] );
		update_post_meta( $post_id, '_ovents_intro', $item['intro'] );
		update_post_meta( $post_id, '_ovents_venue', $item['venue'] );
		update_post_meta( $post_id, '_ovents_event_date', $item['event_date'] );
		update_post_meta( $post_id, '_ovents_guest_count', $item['guest_count'] );
		update_post_meta( $post_id, '_ovents_services', $item['services'] );
		update_post_meta( $post_id, '_ovents_quote', $item['quote'] );
		update_post_meta( $post_id, '_ovents_quote_attr', $item['quote_attr'] );
		update_post_meta( $post_id, '_ovents_photographer', $item['photographer'] );
		update_post_meta( $post_id, '_ovents_cover_stem', $item['cover_stem'] );
		update_post_meta( $post_id, '_ovents_cover_pos', $item['cover_pos'] );
		update_post_meta( $post_id, '_ovents_home_featured', $item['home_featured'] );
		update_post_meta( $post_id, '_ovents_home_order', $item['home_order'] );
		update_post_meta( $post_id, '_ovents_meta_desc', $item['meta_desc'] );

		if ( isset( $item['gallery'] ) && is_array( $item['gallery'] ) ) {
			update_post_meta( $post_id, '_ovents_gallery', wp_json_encode( $item['gallery'] ) );
		}

		// Update body field based on slug.
		$body_content = '';
		if ( 'gloria-daniel' === $slug ) {
			$body_content = "This was a first for Ovents: a 4-in-1 celebration, bringing four significant occasions together into one memorable day.\n\nA dedicated, hands-on team worked collaboratively behind the scenes to manage suppliers, oversee the moving parts and keep the celebrations flowing seamlessly.";
		} elseif ( 'funmi-yemi' === $slug ) {
			$body_content = "Thoughtful personal touches ran through the day, from a personalised wedding newspaper to the welcome display, and reflected the couple\'s personality and attention to detail.\n\nCarefully coordinated arrivals, supplier management and behind-the-scenes support helped create a smooth and welcoming celebration.";
		} elseif ( 'ayo-taboka' === $slug ) {
			$body_content = "Our first multicultural wedding, celebrated across a wider two-part Nigerian wedding celebration that brought together distinct traditions, venues and experiences.\n\nA hands-on team worked with care and anticipation behind the scenes, managing suppliers, guiding the bridal party and family, overseeing key moments and keeping the day flowing, so Ayo and Taboka could be fully present.";
		}
		update_post_meta( $post_id, '_ovents_body', $body_content );

		// Update credit_line field.
		$credit_line = '';
		if ( 'gloria-daniel' === $slug ) {
			$credit_line = 'Photographs: TD Media. Alaga: D Fabulous.';
		} elseif ( 'ayo-taboka' === $slug ) {
			$credit_line = 'Photographs: Ruby Photography. Videography: DB Films.';
		}
		// funmi-yemi has empty credit_line (uses photographer field).
		update_post_meta( $post_id, '_ovents_credit_line', $credit_line );

		// Sync Rank Math SEO from config.
		if ( isset( $seo_config[ $slug ] ) ) {
			$seo = $seo_config[ $slug ];
			update_post_meta( $post_id, 'rank_math_title', $seo['title'] );
			update_post_meta( $post_id, 'rank_math_description', $seo['description'] );
			update_post_meta( $post_id, 'rank_math_focus_keyword', $seo['focus_keyword'] );
			if ( ! empty( $seo['focus_keyword_secondary'] ) ) {
				update_post_meta( $post_id, 'rank_math_focus_keyword_secondary', $seo['focus_keyword_secondary'] );
			}
		}
	}
}

// Auto-run once on admin_init if not already executed.
add_action(
	'admin_init',
	function () {
		$migration_key = 'ovents_portfolio_migration_2_9_109_done';
		if ( get_option( $migration_key ) ) {
			return;
		}
		ovents_portfolio_migration_2_9_109();
		update_option( $migration_key, gmdate( 'Y-m-d H:i:s' ) );
	}
);
