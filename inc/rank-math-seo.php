<?php
/**
 * Rank Math integration: redirects, sitemap, focus keywords, JSON-LD helpers.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/journal-seo-config.php';
require_once get_template_directory() . '/inc/journal-seo-content.php';
require_once get_template_directory() . '/inc/portfolio-seo-config.php';
require_once get_template_directory() . '/inc/page-seo-content.php';

/**
 * Whether a schema @type value includes a given type.
 *
 * @param mixed  $type @type string or list from Rank Math.
 * @param string $seek Type to match.
 */
function ovents_schema_type_includes( $type, $seek ) {
	if ( is_array( $type ) ) {
		return in_array( $seek, $type, true );
	}
	return $seek === $type;
}

/**
 * Remove BreadcrumbList, Article on static views, and orphan author Person stubs from Rank Math @graph.
 *
 * @param array<string, mixed> $data Rank Math JSON-LD.
 * @return array<string, mixed>
 */
function ovents_rank_math_is_static_marketing_view() {
	if ( is_front_page() || is_page() ) {
		return true;
	}
	if ( is_home() && ! is_front_page() ) {
		return true;
	}
	if ( defined( 'OVENTS_PORTFOLIO_CPT' ) && is_post_type_archive( OVENTS_PORTFOLIO_CPT ) ) {
		return true;
	}
	return false;
}

function ovents_rank_math_prune_json_ld( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	unset( $data['breadcrumb'], $data['BreadcrumbList'] );

	$strip_article = ovents_rank_math_is_static_marketing_view();
	$strip_author  = $strip_article || is_post_type_archive();

	if ( isset( $data['@graph'] ) && is_array( $data['@graph'] ) ) {
		$data['@graph'] = array_values(
			array_filter(
				$data['@graph'],
				static function ( $piece ) use ( $strip_article, $strip_author ) {
					if ( ! is_array( $piece ) ) {
						return true;
					}
					$type = $piece['@type'] ?? '';
					if ( ovents_schema_type_includes( $type, 'BreadcrumbList' ) ) {
						return false;
					}
					if ( $strip_article && ovents_schema_type_includes( $type, 'Article' ) ) {
						return false;
					}
					if ( $strip_author && ovents_schema_type_includes( $type, 'Person' ) ) {
						$url = isset( $piece['url'] ) ? (string) $piece['url'] : '';
						if ( false !== strpos( $url, '/author/' ) ) {
							return false;
						}
					}
					return true;
				}
			)
		);
	}

	return $data;
}

/**
 * OG type website on static marketing views (home + core pages + blog index + portfolio archive).
 */
function ovents_rank_math_opengraph_type( $type ) {
	if ( is_front_page() ) {
		return 'website';
	}
	if ( is_home() && ! is_front_page() ) {
		return 'website';
	}
	if ( function_exists( 'ovents_seo_slug' ) ) {
		$slug = ovents_seo_slug();
		$website_slugs = array(
			'weddings',
			'corporate-events',
			'parties',
			'faq',
			'about',
			'contact',
			'portfolio',
			'blog',
		);
		if ( in_array( $slug, $website_slugs, true ) ) {
			return 'website';
		}
	}
	if ( defined( 'OVENTS_PORTFOLIO_CPT' ) && is_post_type_archive( OVENTS_PORTFOLIO_CPT ) ) {
		return 'website';
	}
	return $type;
}

/**
 * 301 www host to apex (production only).
 */
function ovents_redirect_www_to_apex() {
	if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	if ( ! function_exists( 'ovents_is_production_env' ) || ! ovents_is_production_env() ) {
		return;
	}
	$host = function_exists( 'ovents_request_host' ) ? ovents_request_host() : '';
	if ( 'www.ovents.co.uk' !== $host ) {
		return;
	}
	$uri    = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$target = 'https://ovents.co.uk' . $uri;
	wp_safe_redirect( $target, 301 );
	exit;
}

/**
 * Author archives are unused — send to the journal.
 */
function ovents_redirect_author_archives() {
	if ( is_admin() || ! is_author() ) {
		return;
	}
	wp_safe_redirect( home_url( '/blog/' ), 301 );
	exit;
}

/**
 * Page ID for an SEO config slug (home uses front page).
 *
 * @param string $slug Config key.
 */
function ovents_seo_config_page_id( $slug ) {
	if ( 'home' === $slug ) {
		$id = (int) get_option( 'page_on_front' );
		return $id > 0 ? $id : 0;
	}
	$page = get_page_by_path( $slug );
	return $page instanceof WP_Post ? (int) $page->ID : 0;
}

/**
 * Write Rank Math SEO meta from a config row (theme source of truth).
 *
 * @param int                  $post_id Post ID.
 * @param array<string, mixed> $row     title, description, focus_keyword (optional empty to clear).
 */
/**
 * Ensure WordPress post_title contains the primary focus keyword (Rank Math admin check).
 *
 * @param int                  $post_id Post ID.
 * @param array<string, mixed> $row     SEO row.
 */
function ovents_rank_math_sync_post_title( $post_id, $row ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || ! is_array( $row ) || empty( $row['focus_keyword'] ) ) {
		return;
	}
	$current = (string) get_post_field( 'post_title', $post_id );
	if ( ovents_seo_title_contains_focus_keyword( $current, $row['focus_keyword'] ) ) {
		return;
	}
	$new = function_exists( 'ovents_rank_math_post_title_for_row' ) ? ovents_rank_math_post_title_for_row( $row ) : '';
	if ( '' === $new || ! ovents_seo_title_contains_focus_keyword( $new, $row['focus_keyword'] ) ) {
		return;
	}
	if ( $new !== $current ) {
		wp_update_post(
			array(
				'ID'         => $post_id,
				'post_title' => function_exists( 'ovents_rank_math_plain_meta_string' ) ? ovents_rank_math_plain_meta_string( $new ) : $new,
			)
		);
	}
}

function ovents_rank_math_apply_seo_row( $post_id, $row ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || ! is_array( $row ) ) {
		return;
	}
	$social_title = ! empty( $row['og_title'] )
		? (string) $row['og_title']
		: ( ! empty( $row['title'] ) ? (string) $row['title'] : '' );
	$social_description = ! empty( $row['og_description'] )
		? (string) $row['og_description']
		: ( ! empty( $row['description'] ) ? (string) $row['description'] : '' );

	if ( function_exists( 'ovents_rank_math_normalize_seo_row' ) ) {
		$row = ovents_rank_math_normalize_seo_row( $row );
	}
	if ( ! empty( $row['focus_keyword'] ) && ! empty( $row['title'] ) && function_exists( 'ovents_seo_title_contains_focus_keyword' ) ) {
		if ( ! ovents_seo_title_contains_focus_keyword( $row['title'], $row['focus_keyword'] ) ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			error_log( sprintf( 'Ovents Rank Math sync: post %d title missing focus keyword', $post_id ) );
			return;
		}
	}
	$plain = static function ( $text ) {
		return function_exists( 'ovents_rank_math_plain_meta_string' )
			? ovents_rank_math_plain_meta_string( $text )
			: (string) $text;
	};

	if ( ! empty( $row['title'] ) ) {
		update_post_meta( $post_id, 'rank_math_title', $plain( $row['title'] ) );
	}
	if ( ! empty( $row['description'] ) ) {
		update_post_meta( $post_id, 'rank_math_description', $plain( $row['description'] ) );
	}
	if ( '' !== $social_title ) {
		$social_title = $plain( $social_title );
		update_post_meta( $post_id, 'rank_math_facebook_title', $social_title );
		update_post_meta( $post_id, 'rank_math_twitter_title', $social_title );
	}
	if ( '' !== $social_description ) {
		$og_description = $plain( $social_description );
		update_post_meta( $post_id, 'rank_math_facebook_description', $og_description );
		update_post_meta( $post_id, 'rank_math_twitter_description', $og_description );
	}
	if ( ! empty( $row['og_image_alt'] ) ) {
		update_post_meta( $post_id, 'rank_math_facebook_image_alt', $plain( $row['og_image_alt'] ) );
	}
	if ( ! empty( $row['focus_keyword'] ) ) {
		$keywords = $plain( $row['focus_keyword'] );
		if ( ! empty( $row['focus_keyword_secondary'] ) ) {
			$keywords .= ', ' . $plain( $row['focus_keyword_secondary'] );
		}
		update_post_meta( $post_id, 'rank_math_focus_keyword', $keywords );
	} elseif ( array_key_exists( 'focus_keyword', $row ) && '' === $row['focus_keyword'] ) {
		delete_post_meta( $post_id, 'rank_math_focus_keyword' );
	}
}

/**
 * Prepend journal intro HTML when focus keyword is missing near the start.
 *
 * @param int    $post_id Post ID.
 * @param string $slug    Post slug.
 * @param string $keyword Focus keyword.
 */
function ovents_rank_math_sync_journal_content( $post_id, $slug, $keyword ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || '' === trim( (string) $keyword ) ) {
		return;
	}
	$content = (string) get_post_field( 'post_content', $post_id );
	if ( ovents_seo_content_has_keyword_in_intro( $content, $keyword ) ) {
		return;
	}
	$map   = function_exists( 'ovents_journal_seo_intro_map' ) ? ovents_journal_seo_intro_map() : array();
	$intro = isset( $map[ $slug ] ) ? $map[ $slug ] : '';
	if ( '' === $intro ) {
		$intro = '<p>' . esc_html( $keyword ) . ' — practical planning guidance from Ovents.</p>';
	}
	wp_update_post(
		array(
			'ID'           => $post_id,
			'post_content' => $intro . "\n\n" . $content,
		)
	);
}

/**
 * Sync portfolio editor body and intro meta for Rank Math.
 *
 * @param int                  $post_id Portfolio post ID.
 * @param array<string, mixed> $row     SEO row from config.
 */
function ovents_rank_math_sync_portfolio_content( $post_id, $row ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || ! is_array( $row ) ) {
		return;
	}
	if ( ! empty( $row['content'] ) ) {
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => (string) $row['content'],
			)
		);
	}
	if ( ! empty( $row['intro'] ) ) {
		$existing = trim( (string) get_post_meta( $post_id, '_ovents_intro', true ) );
		if ( '' === $existing || ( function_exists( 'ovents_portfolio_intro_is_placeholder' ) && ovents_portfolio_intro_is_placeholder( $existing ) ) ) {
			update_post_meta( $post_id, '_ovents_intro', (string) $row['intro'] );
		}
	}
	if ( ! empty( $row['description'] ) ) {
		$meta_desc = trim( (string) get_post_meta( $post_id, '_ovents_meta_desc', true ) );
		if ( '' === $meta_desc ) {
			update_post_meta( $post_id, '_ovents_meta_desc', (string) $row['description'] );
		}
	}
}

/**
 * Sync marketing page editor titles and SEO body HTML.
 */
function ovents_rank_math_sync_page_editor_content() {
	$titles  = function_exists( 'ovents_page_seo_post_titles' ) ? ovents_page_seo_post_titles() : array();
	$content = function_exists( 'ovents_page_seo_content_map' ) ? ovents_page_seo_content_map() : array();
	foreach ( $content as $slug => $html ) {
		$page_id = ovents_page_seo_page_id( $slug );
		if ( $page_id <= 0 ) {
			continue;
		}
		$payload = array(
			'ID'           => $page_id,
			'post_content' => $html,
		);
		if ( ! empty( $titles[ $slug ] ) ) {
			$payload['post_title'] = $titles[ $slug ];
		}
		wp_update_post( $payload );
	}
}

function ovents_rank_math_turn_off_page_article_schema( $page_id ) {
	$page_id = (int) $page_id;
	if ( $page_id <= 0 ) {
		return;
	}
	update_post_meta( $page_id, 'rank_math_rich_snippet', 'off' );
	delete_post_meta( $page_id, 'rank_math_schema_Article' );
}

function ovents_sync_rank_math_page_meta() {
	if ( ! function_exists( 'ovents_rank_math_active' ) || ! ovents_rank_math_active() ) {
		return;
	}
	$flag       = 'ovents_rank_math_sync_' . OVENTS_VERSION;
	$plain_flag = $flag . '_plain_meta';
	if ( get_option( $plain_flag, false ) ) {
		return;
	}

	ovents_rank_math_sync_page_editor_content();

	foreach ( ovents_seo_config() as $slug => $row ) {
		$page_id = ovents_seo_config_page_id( $slug );
		if ( 'home' === $slug ) {
			$page_id = ovents_page_seo_page_id( 'home' );
		}
		if ( $page_id <= 0 ) {
			continue;
		}
		ovents_rank_math_turn_off_page_article_schema( $page_id );
		ovents_rank_math_apply_seo_row( $page_id, $row );
	}

	$journal_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);
	$journal_map = ovents_journal_seo_config();
	foreach ( $journal_posts as $post ) {
		if ( ! $post instanceof WP_Post ) {
			continue;
		}
		if ( ! isset( $journal_map[ $post->post_name ] ) ) {
			continue;
		}
		$row = $journal_map[ $post->post_name ];
		ovents_rank_math_apply_seo_row( (int) $post->ID, $row );
		ovents_rank_math_sync_post_title( (int) $post->ID, $row );
		ovents_rank_math_sync_journal_content( (int) $post->ID, $post->post_name, $row['focus_keyword'] ?? '' );
	}

	if ( defined( 'OVENTS_PORTFOLIO_CPT' ) ) {
		$portfolio_map = ovents_portfolio_seo_config();
		$portfolio_posts = get_posts(
			array(
				'post_type'      => OVENTS_PORTFOLIO_CPT,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
		foreach ( $portfolio_posts as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}
			if ( ! isset( $portfolio_map[ $post->post_name ] ) ) {
				continue;
			}
			$row = $portfolio_map[ $post->post_name ];
			ovents_rank_math_apply_seo_row( (int) $post->ID, $row );
			// Portfolio H1/card titles come from seed data and scoped migrations — not from SEO title.
			ovents_rank_math_sync_portfolio_content( (int) $post->ID, $row );
		}
	}

	update_option( $flag, 1 );
	update_option( $plain_flag, 1 );
}

add_action( 'template_redirect', 'ovents_redirect_www_to_apex', 0 );
add_action( 'template_redirect', 'ovents_redirect_author_archives', 1 );
add_action( 'init', 'ovents_sync_rank_math_page_meta', 25 );

add_action(
	'wp',
	static function () {
		if ( ! function_exists( 'ovents_rank_math_active' ) || ! ovents_rank_math_active() ) {
			return;
		}
		add_filter( 'rank_math/json_ld', 'ovents_rank_math_prune_json_ld', 999 );
	},
	5
);

if ( function_exists( 'ovents_rank_math_active' ) && ovents_rank_math_active() ) {
	add_filter( 'rank_math/sitemap/enable_authors', '__return_false' );
	add_filter(
		'rank_math/sitemap/index/entry',
		static function ( $index, $type ) {
			if ( 'author' === $type ) {
				return false;
			}
			return $index;
		},
		10,
		2
	);
	add_filter( 'rank_math/opengraph/type', 'ovents_rank_math_opengraph_type', 20 );
	add_filter(
		'rank_math/snippet/rich_snippet_article',
		static function ( $include ) {
			if ( is_front_page() || is_page() || ( is_home() && ! is_front_page() ) ) {
				return false;
			}
			return $include;
		},
		10,
		1
	);
	add_filter(
		'rank_math/settings/snippet/type',
		static function ( $type, $post_type ) {
			if ( 'page' === $post_type ) {
				return 'none';
			}
			return $type;
		},
		10,
		2
	);
}