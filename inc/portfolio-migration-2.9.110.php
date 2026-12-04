<?php
/**
 * Portfolio migration for v2.9.110 — Fix post_title for three portfolio posts.
 *
 * The v2.9.109 migration incorrectly set WordPress post_title to the SEO title
 * (e.g., "Gloria & Daniel | Wedding coordination London | Ovents"), which shows
 * in H1s and archive cards. This corrects the display titles to clean names
 * while keeping the SEO meta titles intact.
 *
 * Run once to fix post IDs: 277 (gloria-daniel), 263 (funmi-yemi), 383 (ayo-taboka).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run the scoped title fix for three portfolio posts.
 */
function ovents_portfolio_migration_2_9_110() {
	$fixes = array(
		277 => 'Gloria & Daniel',
		263 => 'Funmi & Yemi',
		383 => 'Ayo & Taboka',
	);

	foreach ( $fixes as $post_id => $correct_title ) {
		$post = get_post( $post_id );
		if ( ! $post || OVENTS_PORTFOLIO_CPT !== $post->post_type ) {
			continue;
		}

		wp_update_post(
			array(
				'ID'         => $post_id,
				'post_title' => $correct_title,
			)
		);
	}
}

// Auto-run once on admin_init if not already executed.
add_action(
	'admin_init',
	function () {
		$migration_key = 'ovents_portfolio_migration_2_9_110_done';
		if ( get_option( $migration_key ) ) {
			return;
		}
		ovents_portfolio_migration_2_9_110();
		update_option( $migration_key, gmdate( 'Y-m-d H:i:s' ) );
	}
);
