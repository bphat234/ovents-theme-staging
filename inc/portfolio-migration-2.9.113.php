<?php
/**
 * Portfolio migration for v2.9.113 — Erica & Samuel display post_title.
 *
 * Sets post_title to couple name only (H1/cards). Google title stays in
 * inc/portfolio-seo-config.php (Rank Math meta only).
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reset Erica & Samuel post_title.
 *
 * @return bool Whether post_title was updated.
 */
function ovents_portfolio_migration_2_9_113() {
	$post_id = 262;
	$post    = get_post( $post_id );

	if ( ! $post || OVENTS_PORTFOLIO_CPT !== $post->post_type ) {
		$posts = get_posts(
			array(
				'name'           => 'erica-samuel',
				'post_type'      => OVENTS_PORTFOLIO_CPT,
				'post_status'    => 'any',
				'posts_per_page' => 1,
			)
		);
		if ( empty( $posts ) || ! $posts[0] instanceof WP_Post ) {
			return false;
		}
		$post_id = (int) $posts[0]->ID;
	}

	$current = get_post( $post_id );
	if ( $current instanceof WP_Post && 'Erica & Samuel' === $current->post_title ) {
		return true;
	}

	global $wpdb;
	$updated = $wpdb->update(
		$wpdb->posts,
		array( 'post_title' => 'Erica & Samuel' ),
		array( 'ID' => $post_id ),
		array( '%s' ),
		array( '%d' )
	);
	if ( false === $updated ) {
		return false;
	}
	clean_post_cache( $post_id );
	wp_cache_delete( $post_id, 'posts' );
	$after = get_post( $post_id );
	return $after instanceof WP_Post && 'Erica & Samuel' === $after->post_title;
}

add_action(
	'init',
	function () {
		$migration_key = 'ovents_portfolio_migration_2_9_113_v4_done';
		if ( get_option( $migration_key ) ) {
			return;
		}
		if ( ovents_portfolio_migration_2_9_113() ) {
			update_option( $migration_key, gmdate( 'Y-m-d H:i:s' ) );
		}
	},
	101
);