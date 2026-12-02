<?php
/**
 * Journal archive and single-post helpers.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Body classes for journal views.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function ovents_journal_body_classes( $classes ) {
	if ( is_home() && ! is_front_page() ) {
		$classes[] = 'journal-archive';
	}
	if ( is_category() ) {
		$classes[] = 'journal-archive';
		$classes[] = 'journal-category-archive';
	}
	if ( is_singular( 'post' ) ) {
		$classes[] = 'journal-single-post';
	}
	return $classes;
}
add_filter( 'body_class', 'ovents_journal_body_classes' );

/**
 * Keep journal on one page for the current published count (no sparse page 2).
 */
function ovents_journal_maybe_posts_per_page() {
	if ( (int) get_option( 'ovents_journal_posts_per_page_v2' ) === 1 ) {
		return;
	}
	update_option( 'posts_per_page', 13 );
	update_option( 'ovents_journal_posts_per_page_v2', 1 );
}
add_action( 'init', 'ovents_journal_maybe_posts_per_page', 3 );

/**
 * Latest published post for featured lead (optional category).
 *
 * @param int $category_id Category term ID, or 0 for all.
 * @return WP_Post|null
 */
function ovents_journal_featured_post( $category_id = 0 ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $category_id > 0 ) {
		$args['cat'] = (int) $category_id;
	}
	$posts = get_posts( $args );
	return $posts[0] instanceof WP_Post ? $posts[0] : null;
}

/**
 * Category archive lead copy (journal lead or term description).
 *
 * @param WP_Term|null $term Category.
 * @return string
 */
function ovents_journal_category_hero_lead( $term ) {
	$journal_lead = 'Practical guidance from our planners on weddings, parties, corporate occasions and the details that make celebrations feel effortless.';
	if ( ! $term instanceof WP_Term ) {
		return $journal_lead;
	}
	$desc = term_description( $term );
	$plain = is_string( $desc ) ? trim( wp_strip_all_tags( $desc ) ) : '';
	if ( '' !== $plain ) {
		return $plain;
	}
	return $journal_lead;
}

/**
 * Estimated reading time in minutes (UK copy).
 *
 * @param int $post_id Post ID.
 */
function ovents_journal_reading_time_minutes( $post_id = 0 ) {
	$post_id = (int) ( $post_id ?: get_the_ID() );
	if ( $post_id <= 0 ) {
		return 1;
	}
	$content = (string) get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Parse H2 headings for table of contents.
 *
 * @param string $content Post HTML.
 * @return array<int, array{id: string, text: string}>
 */
function ovents_journal_parse_h2_toc( $content ) {
	$items = array();
	if ( ! preg_match_all( '/<h2\b[^>]*>(.*?)<\/h2>/is', (string) $content, $matches, PREG_SET_ORDER ) ) {
		return $items;
	}
	$used = array();
	foreach ( $matches as $i => $match ) {
		$text = trim( wp_strip_all_tags( $match[1] ) );
		if ( '' === $text ) {
			continue;
		}
		$id = '';
		if ( preg_match( '/\bid=(["\'])([^"\']+)\1/i', $match[0], $id_match ) ) {
			$id = sanitize_title( $id_match[2] );
		}
		if ( '' === $id ) {
			$id = sanitize_title( $text );
		}
		if ( isset( $used[ $id ] ) ) {
			++$used[ $id ];
			$id .= '-' . $used[ $id ];
		} else {
			$used[ $id ] = 1;
		}
		$items[] = array(
			'id'   => $id,
			'text' => $text,
		);
	}
	return $items;
}

/**
 * Add id attributes to H2 elements when missing (single posts only).
 *
 * @param string $content Post content.
 * @return string
 */
function ovents_journal_add_h2_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! is_string( $content ) || '' === $content ) {
		return $content;
	}
	$index = 0;
	return preg_replace_callback(
		'/<h2\b([^>]*)>(.*?)<\/h2>/is',
		static function ( $m ) use ( &$index ) {
			$attrs = $m[1];
			if ( preg_match( '/\bid=/i', $attrs ) ) {
				return $m[0];
			}
			$text = trim( wp_strip_all_tags( $m[2] ) );
			$id   = sanitize_title( $text );
			if ( '' === $id ) {
				$id = 'section-' . ( ++$index );
			}
			return '<h2 id="' . esc_attr( $id ) . '"' . $attrs . '>' . $m[2] . '</h2>';
		},
		$content
	);
}
add_filter( 'the_content', 'ovents_journal_add_h2_ids', 8 );

/**
 * Cap journal hero srcset so mobile does not pull the full upload.
 *
 * @param array|false $sources       Srcset sources.
 * @param array       $size_array    Requested size.
 * @param string      $image_src     Image src.
 * @param array       $image_meta    Attachment meta.
 * @param int         $attachment_id Attachment ID.
 * @return array|false
 */
function ovents_journal_hero_srcset_cap( $sources, $size_array, $image_src, $image_meta, $attachment_id ) {
	unset( $image_src, $image_meta, $attachment_id );
	if ( ! is_singular( 'post' ) || ! is_array( $sources ) ) {
		return $sources;
	}
	foreach ( array_keys( $sources ) as $width ) {
		if ( (int) $width > 1024 ) {
			unset( $sources[ $width ] );
		}
	}
	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'ovents_journal_hero_srcset_cap', 10, 5 );

/**
 * Cached TOC for the current single post.
 *
 * @return array<int, array{id: string, text: string}>
 */
function ovents_journal_current_toc() {
	static $toc = null;
	if ( null !== $toc ) {
		return $toc;
	}
	if ( ! is_singular( 'post' ) ) {
		$toc = array();
		return $toc;
	}
	$post = get_post();
	if ( ! $post instanceof WP_Post ) {
		$toc = array();
		return $toc;
	}
	$toc = ovents_journal_parse_h2_toc( (string) $post->post_content );
	return $toc;
}

/**
 * Related published posts in the same category.
 *
 * @param int $post_id Current post.
 * @param int $limit   Max posts.
 * @return WP_Post[]
 */
function ovents_journal_related_posts( $post_id, $limit = 3 ) {
	$post_id = (int) $post_id;
	$cats    = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );
	$args    = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $limit,
		'post__not_in'        => array( $post_id ),
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $cats ) {
		$args['category__in'] = $cats;
	}
	$posts = get_posts( $args );
	return is_array( $posts ) ? $posts : array();
}

/**
 * Journal card image markup with tight sizes.
 *
 * @param int $post_id Post ID.
 */
function ovents_journal_card_thumbnail( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 || ! has_post_thumbnail( $post_id ) ) {
		return;
	}
	$thumb_id = (int) get_post_thumbnail_id( $post_id );
	echo wp_get_attachment_image(
		$thumb_id,
		'ovents-journal-card-480',
		false,
		array(
			'alt'     => the_title_attribute( array( 'echo' => false, 'post' => $post_id ) ),
			'loading' => 'lazy',
			'decoding'=> 'async',
			'sizes'   => '(max-width: 720px) min(100vw, 480px), (max-width: 1100px) min(50vw, 520px), min(33vw, 520px)',
		)
	);
}

/**
 * Echo journal card article markup.
 *
 * @param WP_Post|null $post Post object.
 */
function ovents_journal_render_card( $card_post ) {
	if ( ! $card_post instanceof WP_Post ) {
		return;
	}
	$cats = get_the_category( $card_post->ID );
	?>
	<article class="<?php echo esc_attr( implode( ' ', get_post_class( 'journal-card', $card_post ) ) ); ?>">
		<a class="journal-card__media" href="<?php echo esc_url( get_permalink( $card_post ) ); ?>">
			<?php ovents_journal_card_thumbnail( (int) $card_post->ID ); ?>
		</a>
		<div class="journal-card__body">
			<p class="journal-card__meta">
				<?php
				$labels = array();
				foreach ( $cats as $cat ) {
					if ( 'uncategorized' === $cat->slug ) {
						continue;
					}
					$labels[] = esc_html( $cat->name );
				}
				if ( $labels ) {
					echo '<span>' . implode( ' · ', $labels ) . '</span><span aria-hidden="true"> · </span>';
				}
				?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $card_post ) ); ?>"><?php echo esc_html( get_the_date( '', $card_post ) ); ?></time>
			</p>
			<h2><a href="<?php echo esc_url( get_permalink( $card_post ) ); ?>"><?php echo esc_html( get_the_title( $card_post ) ); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $card_post ), 28 ) ); ?></p>
			<a class="link-explore" href="<?php echo esc_url( get_permalink( $card_post ) ); ?>"><?php esc_html_e( 'Read', 'ovents' ); ?></a>
		</div>
	</article>
	<?php
}