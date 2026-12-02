<?php
/**
 * CLI: php tests/audit-published-seo.php
 * Static checks on theme SEO maps (no WordPress required).
 */

$root = dirname( __DIR__ );
require_once $root . '/inc/seo-config.php';
require_once $root . '/inc/journal-seo-config.php';
require_once $root . '/inc/portfolio-seo-config.php';
require_once $root . '/inc/page-seo-content.php';
require_once $root . '/inc/journal-seo-content.php';

$failed = 0;

foreach ( ovents_seo_config() as $slug => $row ) {
	if ( empty( $row['focus_keyword'] ) ) {
		continue;
	}
	if ( ! ovents_seo_title_contains_focus_keyword( $row['title'], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [page-meta] $slug: keyword not in title\n" );
		++$failed;
	}
	if ( ! ovents_seo_description_contains_focus_keyword( $row['description'], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "WARN [page-meta] $slug: keyword not in description\n" );
		++$failed;
	}
}

$page_content = ovents_page_seo_content_map();
foreach ( ovents_page_seo_post_titles() as $slug => $title ) {
	$fk_row = ovents_seo_config()[ $slug ] ?? null;
	if ( ! is_array( $fk_row ) || empty( $fk_row['focus_keyword'] ) ) {
		continue;
	}
	if ( ! ovents_seo_title_contains_focus_keyword( $title, $fk_row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [page-title] $slug: WP title missing keyword\n" );
		++$failed;
	}
	if ( empty( $page_content[ $slug ] ) ) {
		fwrite( STDERR, "FAIL [page-body] $slug: empty editor SEO content\n" );
		++$failed;
	} elseif ( ! ovents_seo_content_has_keyword_in_intro( $page_content[ $slug ], $fk_row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [page-body] $slug: keyword not in editor intro\n" );
		++$failed;
	}
}

foreach ( ovents_journal_seo_config() as $slug => $row ) {
	if ( empty( $row['focus_keyword'] ) ) {
		continue;
	}
	$row = ovents_rank_math_normalize_seo_row( $row );
	if ( ! ovents_seo_title_contains_focus_keyword( $row['title'], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [journal] $slug: keyword not in title\n" );
		++$failed;
	}
	if ( ! ovents_seo_description_contains_focus_keyword( $row['description'], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "WARN [journal] $slug: keyword not in description\n" );
		++$failed;
	}
	$intro_map = ovents_journal_seo_intro_map();
	if ( isset( $intro_map[ $slug ] ) && ! ovents_seo_content_has_keyword_in_intro( $intro_map[ $slug ], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [journal-intro] $slug: keyword not in intro block\n" );
		++$failed;
	}
	$wp_title = ovents_rank_math_post_title_for_row( $row );
	if ( '' === $wp_title || ! ovents_seo_title_contains_focus_keyword( $wp_title, $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [journal-wp-title] $slug: keyword not in post_title\n" );
		++$failed;
	}
}

foreach ( ovents_portfolio_seo_config() as $slug => $row ) {
	if ( empty( $row['focus_keyword'] ) || empty( $row['content'] ) ) {
		fwrite( STDERR, "FAIL [portfolio] $slug: missing content or keyword\n" );
		++$failed;
		continue;
	}
	$row = ovents_rank_math_normalize_seo_row( $row );
	if ( ! ovents_seo_content_has_keyword_in_intro( $row['content'], $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [portfolio] $slug: keyword not in editor content intro\n" );
		++$failed;
	}
	$wp_title = ovents_rank_math_post_title_for_row( $row );
	if ( '' === $wp_title || ! ovents_seo_title_contains_focus_keyword( $wp_title, $row['focus_keyword'] ) ) {
		fwrite( STDERR, "FAIL [portfolio-wp-title] $slug: keyword not in post_title\n" );
		++$failed;
	}
}

if ( $failed > 0 ) {
	exit( 1 );
}

echo "OK: page/journal/portfolio SEO maps pass audit.\n";