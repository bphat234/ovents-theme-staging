<?php
/**
 * CLI: php tests/validate-seo-config.php
 * Asserts every focus_keyword appears in its SEO title (pages, journal, portfolio).
 */

$root = dirname( __DIR__ );
require_once $root . '/inc/seo-config.php';
require_once $root . '/inc/journal-seo-config.php';
require_once $root . '/inc/portfolio-seo-config.php';

$failed = 0;
foreach (
	array(
		'pages'     => ovents_seo_config(),
		'journal'   => ovents_journal_seo_config(),
		'portfolio' => ovents_portfolio_seo_config(),
	) as $label => $map
) {
		$text_keys = array(
			'title',
			'description',
			'og_title',
			'og_description',
			'post_title',
			'focus_keyword',
			'focus_keyword_secondary',
			'og_image_alt',
		);
		foreach ( $map as $slug => $row ) {
		foreach ( $text_keys as $key ) {
			if ( ! empty( $row[ $key ] ) && function_exists( 'ovents_seo_string_has_html_entities' ) && ovents_seo_string_has_html_entities( $row[ $key ] ) ) {
				fwrite( STDERR, "FAIL [$label] $slug: $key must be plain text (no HTML entities)\n" );
				++$failed;
			}
		}
		$title_only = in_array( $slug, array( 'privacy-policy', 'terms-of-use' ), true );
		if ( empty( $row['focus_keyword'] ) && ! $title_only ) {
			fwrite( STDERR, "FAIL [$label] $slug: missing focus_keyword\n" );
			++$failed;
			continue;
		}
		if ( $title_only ) {
			continue;
		}
		$row = ovents_rank_math_normalize_seo_row( $row );
		if ( ! ovents_seo_title_contains_focus_keyword( $row['title'], $row['focus_keyword'] ) ) {
			fwrite( STDERR, "FAIL [$label] $slug: keyword not in title\n" );
			++$failed;
		}
		if ( ! empty( $row['description'] ) && ! ovents_seo_description_contains_focus_keyword( $row['description'], $row['focus_keyword'] ) ) {
			fwrite( STDERR, "FAIL [$label] $slug: keyword not in description\n" );
			++$failed;
		}
	}
}

if ( $failed > 0 ) {
	exit( 1 );
}

echo "OK: all focus keywords appear in SEO titles.\n";