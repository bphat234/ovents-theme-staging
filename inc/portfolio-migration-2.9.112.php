<?php
/**
 * Portfolio migration for v2.9.112 — Restore display post_title for three portfolio posts.
 *
 * Rank Math version-bump sync (pre-2.9.112) overwrote post_title from SEO title. This
 * resets IDs 277, 263, 383 to couple names only. Root fix: rank-math-seo.php no longer
 * syncs post_title on portfolio CPT.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run the scoped title fix for three portfolio posts.
 */
function ovents_portfolio_migration_2_9_112() {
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

add_action(
	'init',
	function () {
		$migration_key = 'ovents_portfolio_migration_2_9_112_done';
		if ( get_option( $migration_key ) ) {
			return;
		}
		ovents_portfolio_migration_2_9_112();
		update_option( $migration_key, gmdate( 'Y-m-d H:i:s' ) );
	},
	101
);