<?php
/**
 * Responsive theme photographs (WebP + JPEG) from inc/theme-images-manifest.json.
 *
 * @package Ovents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array<string, mixed>>
 */
function ovents_theme_manifest_index() {
	static $index = null;
	if ( null !== $index ) {
		return $index;
	}
	$index  = array();
	$path   = get_template_directory() . '/inc/theme-images-manifest.json';
	$raw    = is_readable( $path ) ? file_get_contents( $path ) : '';
	$decode = $raw ? json_decode( $raw, true ) : null;
	if ( is_array( $decode ) ) {
		foreach ( $decode as $row ) {
			if ( ! empty( $row['name'] ) ) {
				$index[ (string) $row['name'] ] = $row;
			}
		}
	}
	return $index;
}

/**
 * @param string $name Manifest image name.
 * @return array<string, mixed>|null
 */
function ovents_theme_manifest_image( $name ) {
	$index = ovents_theme_manifest_index();
	return isset( $index[ $name ] ) ? $index[ $name ] : null;
}

/**
 * Whether a theme image file exists under assets/img/.
 *
 * @param string $relative_path Path relative to assets/img/.
 */
function ovents_theme_img_readable( $relative_path ) {
	$relative_path = ltrim( (string) $relative_path, '/' );
	if ( '' === $relative_path ) {
		return false;
	}
	return is_readable( get_theme_file_path( 'assets/img/' . $relative_path ) );
}

/**
 * First manifest image on service intro (#page-content .inner-split) should not lazy-load.
 *
 * @param array<string, mixed> $args Image render args.
 * @return array<string, mixed>
 */
function ovents_maybe_eager_page_content_intro_image( array $args ) {
	static $done = false;

	if ( $done || ! is_page() ) {
		return $args;
	}

	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return $args;
	}

	if ( ! in_array( $post->post_name, array( 'weddings', 'corporate-events', 'parties' ), true ) ) {
		return $args;
	}

	$done              = true;
	$args['loading']   = 'eager';
	$args['decoding']  = 'async';

	return $args;
}

/**
 * Output a <picture> for a manifest image.
 *
 * @param string               $name Manifest name.
 * @param array<string, mixed> $args img_class, class, loading, fetchpriority, sizes.
 */
function ovents_render_manifest_image( $name, $args = array() ) {
	$item = ovents_theme_manifest_image( $name );
	if ( ! $item || empty( $item['outputs'] ) || ! is_array( $item['outputs'] ) ) {
		return;
	}

	$defaults = array(
		'class'         => '',
		'img_class'     => '',
		'loading'       => 'lazy',
		'fetchpriority' => '',
		'sizes'         => '',
		'decoding'      => 'async',
	);
	$args     = wp_parse_args( $args, $defaults );
	$args     = ovents_maybe_eager_page_content_intro_image( $args );

	$jpg_path    = '';
	$webp_800    = '';
	$webp_1080   = '';
	$webp_1200   = '';
	$webp_1600   = '';
	$webp_2400   = '';
	$width       = 800;
	$height      = 640;

	foreach ( $item['outputs'] as $out ) {
		if ( empty( $out['path'] ) ) {
			continue;
		}
		$path   = (string) $out['path'];
		if ( ! ovents_theme_img_readable( $path ) ) {
			continue;
		}
		$format = isset( $out['format'] ) ? (string) $out['format'] : '';
		$w      = isset( $out['width'] ) ? (int) $out['width'] : 0;

		if ( 'jpeg' === $format || 'jpg' === $format ) {
			$jpg_path = $path;
			$width    = (int) ( $out['width'] ?? $width );
			$height   = (int) ( $out['height'] ?? $height );
		}
		if ( 'webp' === $format ) {
			if ( 2400 === $w ) {
				$webp_2400 = $path;
			} elseif ( 1600 === $w ) {
				$webp_1600 = $path;
			} elseif ( 1080 === $w ) {
				$webp_1080 = $path;
			} elseif ( 1200 === $w ) {
				$webp_1200 = $path;
			} elseif ( 800 === $w && '' === $webp_800 ) {
				$webp_800 = $path;
			}
		}
	}

	if ( '' === $jpg_path && '' === $webp_800 && '' === $webp_1080 && '' === $webp_1200 && '' === $webp_1600 && '' === $webp_2400 ) {
		return;
	}

	$base_uri = get_theme_file_uri( 'assets/img/' );
	$alt      = isset( $item['alt'] ) ? (string) $item['alt'] : '';
	$pos      = isset( $item['object_position'] ) ? (string) $item['object_position'] : 'center center';
	$category = isset( $item['category'] ) ? (string) $item['category'] : 'content';

	$sizes = (string) $args['sizes'];
	if ( '' === $sizes ) {
		if ( $webp_2400 || $webp_1200 ) {
			$sizes = '100vw';
		} elseif ( 'portfolio' === $category ) {
			$sizes = '(max-width: 720px) 92vw, 30vw';
		} elseif ( 'card' === $category ) {
			$sizes = '(max-width: 720px) 96vw, 30vw';
		} elseif ( 'studio' === $category ) {
			$sizes = '(max-width: 720px) 45vw, 30vw';
		} else {
			$sizes = '(max-width: 900px) 92vw, min(28rem, 42vw)';
		}
	}

	$mobile_webp = '';
	$mobile_jpg  = '';
	foreach ( $item['outputs'] as $out ) {
		if ( empty( $out['path'] ) || ! ovents_theme_img_readable( $out['path'] ) ) {
			continue;
		}
		$role   = isset( $out['role'] ) ? (string) $out['role'] : '';
		$format = isset( $out['format'] ) ? (string) $out['format'] : '';
		$w      = (int) ( $out['width'] ?? 0 );
		if ( 'mobile' === $role && 'webp' === $format && ( 800 === $w || 768 === $w ) ) {
			$mobile_webp = (string) $out['path'];
		}
		if ( 'mobile' === $role && ( 'jpeg' === $format || 'jpg' === $format ) && 800 === $w ) {
			$mobile_jpg = (string) $out['path'];
		}
	}
	if ( '' === $mobile_webp && $webp_800 ) {
		$mobile_webp = $webp_800;
	}

	if ( 'hero' === $category && ( $webp_1200 || $webp_2400 || $mobile_webp ) ) {
		$base_uri = get_theme_file_uri( 'assets/img/' );
		$alt      = isset( $item['alt'] ) ? (string) $item['alt'] : '';
		$pos      = isset( $item['object_position'] ) ? (string) $item['object_position'] : 'center center';
		$sizes    = (string) $args['sizes'];
		if ( '' === $sizes ) {
			$sizes = '100vw';
		}
		$desktop_webp_srcset = array();
		if ( $webp_1200 ) {
			$desktop_webp_srcset[] = esc_url( $base_uri . $webp_1200 ) . ' 1200w';
		}
		if ( $webp_2400 ) {
			$desktop_webp_srcset[] = esc_url( $base_uri . $webp_2400 ) . ' 2400w';
		}
		if ( $webp_1600 && ! $webp_1200 ) {
			$desktop_webp_srcset[] = esc_url( $base_uri . $webp_1600 ) . ' 1600w';
		}
		$fallback_src = $jpg_path ? $base_uri . $jpg_path : ( $mobile_webp ? $base_uri . $mobile_webp : '' );
		if ( '' === $fallback_src ) {
			return;
		}
		printf( '<picture%s>', $args['class'] ? ' class="' . esc_attr( (string) $args['class'] ) . '"' : '' );
		if ( $mobile_webp ) {
			printf(
				'<source type="image/webp" media="(max-width: 767px)" srcset="%s">',
				esc_url( $base_uri . $mobile_webp )
			);
		}
		if ( $mobile_jpg ) {
			printf(
				'<source type="image/jpeg" media="(max-width: 767px)" srcset="%s">',
				esc_url( $base_uri . $mobile_jpg )
			);
		}
		if ( $desktop_webp_srcset ) {
			printf(
				'<source type="image/webp" media="(min-width: 768px)" srcset="%s" sizes="%s">',
				esc_attr( implode( ', ', $desktop_webp_srcset ) ),
				esc_attr( $sizes )
			);
		}
		echo '<img class="' . esc_attr( (string) $args['img_class'] ) . '" src="' . esc_url( $fallback_src ) . '" width="' . (int) $width . '" height="' . (int) $height . '" alt="' . esc_attr( $alt ) . '" loading="' . esc_attr( (string) $args['loading'] ) . '" decoding="' . esc_attr( (string) $args['decoding'] ) . '" fetchpriority="' . esc_attr( (string) $args['fetchpriority'] ) . '" sizes="' . esc_attr( $sizes ) . '" style="object-position:' . esc_attr( $pos ) . ';">';
		echo '</picture>';
		return;
	}

	$webp_srcset = array();
	if ( $webp_800 ) {
		$webp_srcset[] = esc_url( $base_uri . $webp_800 ) . ' 800w';
	}
	if ( $webp_1080 ) {
		$webp_srcset[] = esc_url( $base_uri . $webp_1080 ) . ' 1080w';
	}
	if ( $webp_1600 ) {
		$webp_srcset[] = esc_url( $base_uri . $webp_1600 ) . ' 1600w';
	}
	if ( $webp_1200 ) {
		$webp_srcset[] = esc_url( $base_uri . $webp_1200 ) . ' 1200w';
	}
	if ( $webp_2400 ) {
		$webp_srcset[] = esc_url( $base_uri . $webp_2400 ) . ' 2400w';
	}

	$img_src = $jpg_path ? $base_uri . $jpg_path : ( $webp_800 ? $base_uri . $webp_800 : '' );
	if ( '' === $img_src ) {
		return;
	}

	$img_w = $width;
	$img_h = $height;
	if ( $jpg_path ) {
		foreach ( $item['outputs'] as $out ) {
			if ( isset( $out['path'] ) && $out['path'] === $jpg_path ) {
				$img_w = (int) ( $out['width'] ?? $img_w );
				$img_h = (int) ( $out['height'] ?? $img_h );
				break;
			}
		}
	}

	printf( '<picture%s>', $args['class'] ? ' class="' . esc_attr( (string) $args['class'] ) . '"' : '' );
	if ( $webp_srcset ) {
		printf(
			'<source type="image/webp" srcset="%s" sizes="%s">',
			esc_attr( implode( ', ', $webp_srcset ) ),
			esc_attr( $sizes )
		);
	}
	$img_attrs = array(
		'class'            => (string) $args['img_class'],
		'src'              => $img_src,
		'width'            => $img_w,
		'height'           => $img_h,
		'alt'              => $alt,
		'loading'          => (string) $args['loading'],
		'decoding'         => (string) $args['decoding'],
		'sizes'            => $sizes,
		'style'            => 'object-position:' . $pos . ';',
		'fetchpriority'    => (string) $args['fetchpriority'],
	);
	if ( $jpg_path ) {
		$img_attrs['srcset'] = $base_uri . $jpg_path . ' ' . $img_w . 'w';
	}
	echo '<img';
	foreach ( $img_attrs as $attr => $value ) {
		if ( '' === $value ) {
			continue;
		}
		if ( 'src' === $attr ) {
			printf( ' %s="%s"', esc_attr( $attr ), esc_url( $value ) );
		} elseif ( 'srcset' === $attr ) {
			printf( ' %s="%s"', esc_attr( $attr ), esc_attr( $value ) );
		} elseif ( 'width' === $attr || 'height' === $attr ) {
			printf( ' %s="%d"', esc_attr( $attr ), (int) $value );
		} else {
			printf( ' %s="%s"', esc_attr( $attr ), esc_attr( $value ) );
		}
	}
	echo '>';
	echo '</picture>';
}

/**
 * Homepage hero: desktop WebP/JPEG srcset + portrait mobile assets under 768px.
 */
function ovents_render_home_hero_picture() {
	$item = ovents_theme_manifest_image( 'hero-erica-samuel-pavilion' );
	if ( ! $item || empty( $item['outputs'] ) ) {
		return;
	}

	$base = get_theme_file_uri( 'assets/img/' );
	$alt  = isset( $item['alt'] ) ? (string) $item['alt'] : '';

	$desktop_webp_srcset = '';
	$desktop_jpg         = '';
	$desktop_w           = 1200;
	$desktop_h           = 675;
	$mobile_webp         = '';
	$mobile_jpg          = '';

	foreach ( $item['outputs'] as $out ) {
		$path   = isset( $out['path'] ) ? (string) $out['path'] : '';
		$format = isset( $out['format'] ) ? (string) $out['format'] : '';
		$role   = isset( $out['role'] ) ? (string) $out['role'] : 'desktop';
		$w      = (int) ( $out['width'] ?? 0 );
		if ( '' === $path ) {
			continue;
		}
		$url = $base . $path;
		if ( 'mobile' === $role ) {
			if ( 'webp' === $format ) {
				$mobile_webp = $url;
			} elseif ( 'jpeg' === $format || 'jpg' === $format ) {
				$mobile_jpg = $url;
			}
			continue;
		}
		if ( 'webp' === $format && ( 1200 === $w || 2400 === $w ) ) {
			$desktop_webp_srcset .= ( '' === $desktop_webp_srcset ? '' : ', ' ) . esc_url( $url ) . ' ' . $w . 'w';
		}
		if ( ( 'jpeg' === $format || 'jpg' === $format ) && 1200 === $w ) {
			$desktop_jpg = $url;
			$desktop_w   = (int) ( $out['width'] ?? $desktop_w );
			$desktop_h   = (int) ( $out['height'] ?? $desktop_h );
		}
	}

	if ( '' === $desktop_jpg && '' === $mobile_webp ) {
		return;
	}

	echo '<picture>';
	if ( $mobile_webp ) {
		printf(
			'<source type="image/webp" media="(max-width: 767px)" srcset="%s">',
			esc_url( $mobile_webp )
		);
	}
	if ( $mobile_jpg ) {
		printf(
			'<source type="image/jpeg" media="(max-width: 767px)" srcset="%s">',
			esc_url( $mobile_jpg )
		);
	}
	if ( $desktop_webp_srcset ) {
		printf(
			'<source type="image/webp" media="(min-width: 768px)" srcset="%s" sizes="100vw">',
			esc_attr( $desktop_webp_srcset )
		);
	}

	$fallback_src = $desktop_jpg ? $desktop_jpg : $mobile_jpg;
	echo '<img class="hero-bg" src="' . esc_url( $fallback_src ) . '" width="' . (int) $desktop_w . '" height="' . (int) $desktop_h . '" alt="' . esc_attr( $alt ) . '" loading="eager" decoding="async" fetchpriority="high" sizes="100vw"';
	if ( $desktop_jpg ) {
		echo ' srcset="' . esc_attr( esc_url( $desktop_jpg ) . ' ' . $desktop_w . 'w' ) . '"';
	}
	echo '>';
	echo '</picture>';
}

/**
 * JPEG URL for social / preload (1200 hero or 800 content).
 *
 * @param string $name Manifest name.
 */
/**
 * Home hero WebP preload URLs matched to ovents_render_home_hero_picture() sources.
 *
 * @return array{mobile?: string, desktop?: string}
 */
function ovents_home_hero_webp_preload_urls() {
	$item = ovents_theme_manifest_image( 'hero-erica-samuel-pavilion' );
	if ( ! $item || empty( $item['outputs'] ) ) {
		return array();
	}
	$urls = array();
	foreach ( $item['outputs'] as $out ) {
		if ( empty( $out['path'] ) || 'webp' !== ( $out['format'] ?? '' ) ) {
			continue;
		}
		$path = (string) $out['path'];
		$role = isset( $out['role'] ) ? (string) $out['role'] : 'desktop';
		$w    = (int) ( $out['width'] ?? 0 );
		$url  = get_theme_file_uri( 'assets/img/' . $path );
		if ( 'mobile' === $role && 800 === $w ) {
			$urls['mobile'] = $url;
		}
		if ( 1200 === $w ) {
			$urls['desktop'] = $url;
		}
	}
	return $urls;
}

/**
 * Responsive hero WebP preload URLs for inner-page manifest heroes.
 *
 * @param string $name Manifest image name.
 * @return array{mobile?: string, desktop?: string}
 */
function ovents_manifest_hero_preload_urls( $name ) {
	$item = ovents_theme_manifest_image( $name );
	if ( ! $item || empty( $item['outputs'] ) ) {
		return array();
	}
	$urls = array();
	foreach ( $item['outputs'] as $out ) {
		if ( empty( $out['path'] ) || 'webp' !== ( $out['format'] ?? '' ) ) {
			continue;
		}
		if ( ! ovents_theme_img_readable( (string) $out['path'] ) ) {
			continue;
		}
		$w   = (int) ( $out['width'] ?? 0 );
		$url = get_theme_file_uri( 'assets/img/' . $out['path'] );
		if ( 800 === $w && empty( $urls['mobile'] ) ) {
			$urls['mobile'] = $url;
		}
		if ( 1200 === $w && empty( $urls['desktop'] ) ) {
			$urls['desktop'] = $url;
		}
	}
	if ( empty( $urls['desktop'] ) ) {
		$best_w   = 0;
		$best_url = '';
		foreach ( $item['outputs'] as $out ) {
			if ( empty( $out['path'] ) || 'webp' !== ( $out['format'] ?? '' ) ) {
				continue;
			}
			if ( ! ovents_theme_img_readable( (string) $out['path'] ) ) {
				continue;
			}
			$path = (string) $out['path'];
			$w    = (int) ( $out['width'] ?? 0 );
			$url  = get_theme_file_uri( 'assets/img/' . $path );
			if ( 1200 === $w || false !== strpos( $path, '-1200.' ) ) {
				$urls['desktop'] = $url;
				break;
			}
			if ( $w > 800 && $w > $best_w && $w < 2400 ) {
				$best_w   = $w;
				$best_url = $url;
			}
		}
		if ( empty( $urls['desktop'] ) && '' !== $best_url ) {
			$urls['desktop'] = $best_url;
		}
	}
	return $urls;
}

/**
 * LCP image preload URLs for the current request (inner hero or journal single).
 *
 * @return array{mobile?: string, desktop?: string, mobile_type?: string, desktop_type?: string}
 */
/**
 * Manifest image name for the current request's inner hero (LCP), if any.
 *
 * @return string Empty when the view uses a non-manifest hero (e.g. journal featured image).
 */
function ovents_lcp_manifest_name_for_request() {
	if ( is_singular( 'post' ) ) {
		return '';
	}
	if ( ( is_home() && ! is_front_page() ) || is_category() ) {
		return 'intro';
	}
	if ( defined( 'OVENTS_PORTFOLIO_CPT' ) && is_post_type_archive( OVENTS_PORTFOLIO_CPT ) ) {
		return 'hero-erica-samuel-sweetheart-table';
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( ! $slug || ! function_exists( 'ovents_inner_hero_manifest_name' ) ) {
			return '';
		}
		return ovents_inner_hero_manifest_name( (string) $slug );
	}
	return '';
}

function ovents_lcp_preload_urls_for_request() {
	if ( is_singular( 'post' ) ) {
		return ovents_journal_post_hero_preload_urls( (int) get_queried_object_id() );
	}
	$name = ovents_lcp_manifest_name_for_request();
	if ( '' === $name ) {
		return array();
	}
	return ovents_manifest_lcp_preload_from_name( $name );
}

/**
 * Build LCP preload payload from a manifest image name.
 *
 * @param string $name Manifest image name.
 * @return array{mobile?: string, desktop?: string, mobile_type?: string, desktop_type?: string}
 */
function ovents_manifest_lcp_preload_from_name( $name ) {
	$urls = ovents_manifest_hero_preload_urls( $name );
	$out  = array();
	if ( ! empty( $urls['mobile'] ) ) {
		$out['mobile']      = $urls['mobile'];
		$out['mobile_type'] = 'image/webp';
	}
	if ( ! empty( $urls['desktop'] ) ) {
		$out['desktop']      = $urls['desktop'];
		$out['desktop_type'] = 'image/webp';
	}
	return $out;
}

/**
 * Preload URLs for journal single featured image (768 mobile / 1024 desktop when available).
 *
 * @param int $post_id Post ID.
 * @return array{mobile?: string, desktop?: string, mobile_type?: string, desktop_type?: string}
 */
function ovents_journal_attachment_srcset_capped( $attachment_id, $max_width ) {
	$attachment_id = (int) $attachment_id;
	$max_width     = (int) $max_width;
	if ( $attachment_id <= 0 || $max_width <= 0 ) {
		return '';
	}
	$srcset = wp_get_attachment_image_srcset( $attachment_id, array( $max_width, 9999 ) );
	if ( ! is_string( $srcset ) || '' === $srcset ) {
		return '';
	}
	$kept = array();
	foreach ( explode( ',', $srcset ) as $candidate ) {
		$candidate = trim( $candidate );
		if ( preg_match( '/\s(\d+)w$/', $candidate, $matches ) && (int) $matches[1] <= $max_width ) {
			$kept[] = $candidate;
		}
	}
	return implode( ', ', $kept );
}

function ovents_journal_post_hero_preload_urls( $post_id ) {
	$post_id  = (int) $post_id;
	$thumb_id = $post_id > 0 ? (int) get_post_thumbnail_id( $post_id ) : 0;
	if ( $thumb_id <= 0 ) {
		return array();
	}
	$mobile  = (string) wp_get_attachment_image_url( $thumb_id, 'ovents-journal-768' );
	$desktop = (string) wp_get_attachment_image_url( $thumb_id, 'ovents-journal-1024' );
	if ( '' === $mobile ) {
		$mobile_down = image_downsize( $thumb_id, 'ovents-journal-768' );
		$mobile      = is_array( $mobile_down ) ? (string) $mobile_down[0] : '';
	}
	if ( '' === $desktop ) {
		$desktop_down = image_downsize( $thumb_id, 'ovents-journal-1024' );
		$desktop      = is_array( $desktop_down ) ? (string) $desktop_down[0] : '';
	}
	if ( '' === $mobile ) {
		$mobile = (string) wp_get_attachment_image_url( $thumb_id, 'medium_large' );
	}
	if ( '' === $desktop ) {
		$desktop = $mobile !== '' ? $mobile : (string) wp_get_attachment_image_url( $thumb_id, 'large' );
	}
	$sizes_attr = '100vw';
	$out        = array(
		'imagesizes' => $sizes_attr,
	);
	if ( '' !== $mobile ) {
		$out['mobile']      = $mobile;
		$out['mobile_type'] = false !== strpos( $mobile, '.webp' ) ? 'image/webp' : 'image/jpeg';
		$mobile_srcset      = ovents_journal_attachment_srcset_capped( $thumb_id, 768 );
		if ( '' !== $mobile_srcset && substr_count( $mobile_srcset, ',' ) > 0 ) {
			$out['mobile_imagesrcset'] = $mobile_srcset;
		}
	}
	if ( '' !== $desktop ) {
		$out['desktop']      = $desktop;
		$out['desktop_type'] = false !== strpos( $desktop, '.webp' ) ? 'image/webp' : 'image/jpeg';
		$desktop_srcset      = ovents_journal_attachment_srcset_capped( $thumb_id, 1024 );
		if ( '' !== $desktop_srcset && substr_count( $desktop_srcset, ',' ) > 0 ) {
			$out['desktop_imagesrcset'] = $desktop_srcset;
		}
	}
	return $out;
}

/**
 * Featured image for journal / post inner hero with srcset.
 *
 * @param int   $post_id Post ID.
 * @param array $args    img_class, fetchpriority.
 */
function ovents_render_journal_post_hero_image( $post_id, $args = array() ) {
	$post_id  = (int) $post_id;
	$thumb_id = $post_id > 0 ? (int) get_post_thumbnail_id( $post_id ) : 0;
	if ( $thumb_id <= 0 ) {
		return false;
	}
	$args = wp_parse_args(
		$args,
		array(
			'img_class'     => 'inner-hero__bg',
			'fetchpriority' => 'high',
		)
	);
	$src_data = image_downsize( $thumb_id, 'ovents-journal-768' );
	if ( ! is_array( $src_data ) || empty( $src_data[0] ) ) {
		return false;
	}
	$src    = (string) $src_data[0];
	$width  = (int) $src_data[1];
	$height = (int) $src_data[2];
	$srcset = wp_get_attachment_image_srcset( $thumb_id, 'ovents-journal-768' );
	if ( ! is_string( $srcset ) || '' === $srcset ) {
		$srcset = ovents_journal_attachment_srcset_capped( $thumb_id, 1024 );
	}
	$img_class = esc_attr( (string) $args['img_class'] );
	$fp        = esc_attr( (string) $args['fetchpriority'] );
	echo '<img class="' . $img_class . '" src="' . esc_url( $src ) . '" width="' . $width . '" height="' . $height . '"';
	if ( '' !== $srcset ) {
		echo ' srcset="' . esc_attr( $srcset ) . '" sizes="100vw"';
	}
	echo ' loading="eager" decoding="async" fetchpriority="' . $fp . '" alt="" role="presentation">';
	return true;
}

/**
 * Hero/content WebP URL for preload (prefers 1200px, then 2400px).
 *
 * @param string $name Manifest name.
 */
function ovents_manifest_image_webp_preload_url( $name ) {
	$item = ovents_theme_manifest_image( $name );
	if ( ! $item || empty( $item['outputs'] ) ) {
		return '';
	}
	$pick = '';
	foreach ( $item['outputs'] as $out ) {
		if ( empty( $out['path'] ) || 'webp' !== ( $out['format'] ?? '' ) ) {
			continue;
		}
		if ( isset( $out['role'] ) && 'mobile' === (string) $out['role'] ) {
			continue;
		}
		$w = (int) ( $out['width'] ?? 0 );
		if ( 1200 === $w ) {
			return get_theme_file_uri( 'assets/img/' . $out['path'] );
		}
		if ( 2400 === $w && '' === $pick ) {
			$pick = (string) $out['path'];
		}
	}
	return $pick ? get_theme_file_uri( 'assets/img/' . $pick ) : '';
}

function ovents_manifest_image_jpeg_url( $name ) {
	$item = ovents_theme_manifest_image( $name );
	if ( ! $item || empty( $item['outputs'] ) ) {
		return '';
	}
	foreach ( $item['outputs'] as $out ) {
		$format = isset( $out['format'] ) ? (string) $out['format'] : '';
		$role   = isset( $out['role'] ) ? (string) $out['role'] : 'desktop';
		if ( 'mobile' === $role ) {
			continue;
		}
		if ( ( 'jpeg' === $format || 'jpg' === $format ) && ! empty( $out['path'] ) && ovents_theme_img_readable( $out['path'] ) ) {
			return get_theme_file_uri( 'assets/img/' . $out['path'] );
		}
	}
	return '';
}

/**
 * Inner-hero manifest name by page slug.
 *
 * @param string $slug Page slug.
 */
function ovents_inner_hero_manifest_name( $slug ) {
	$map = array(
		'about'            => 'hero-outdoor-tablescape',
		'weddings'         => 'hero-erica-samuel-bridge',
		'corporate-events' => 'hero-planners-table-lunch-learn',
		'parties'          => 'hero-balloon-celebration',
		'contact'          => 'hero-erica-samuel-vineyard',
		'portfolio'        => 'hero-erica-samuel-sweetheart-table',
		'blog'             => 'intro',
		'faq'              => 'faq-hero',
		'privacy-policy'   => 'faq-hero',
		'terms-of-use'     => 'faq-hero',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
}