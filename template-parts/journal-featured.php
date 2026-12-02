<?php
/**
 * Featured latest post on journal index / category (page 1 only).
 *
 * @package Ovents
 */

if ( is_paged() ) {
	return;
}

$cat_id   = is_category() ? (int) get_queried_object_id() : 0;
$featured = function_exists( 'ovents_journal_featured_post' ) ? ovents_journal_featured_post( $cat_id ) : null;
if ( ! $featured instanceof WP_Post ) {
	return;
}

$cats = get_the_category( $featured->ID );
?>
<article class="journal-featured" aria-labelledby="journal-featured-title">
	<a class="journal-featured__media" href="<?php echo esc_url( get_permalink( $featured ) ); ?>">
		<?php
		$thumb_id = (int) get_post_thumbnail_id( $featured->ID );
		if ( $thumb_id ) {
			echo wp_get_attachment_image(
				$thumb_id,
				'ovents-journal-card-720',
				false,
				array(
					'alt'      => get_the_title( $featured->ID ),
					'loading'  => 'lazy',
					'decoding' => 'async',
					'class'    => 'journal-featured__img',
					'sizes'    => '(max-width: 820px) 100vw, min(55vw, 720px)',
				)
			);
		}
		?>
	</a>
	<div class="journal-featured__body">
		<p class="journal-featured__label"><?php esc_html_e( 'Latest', 'ovents' ); ?></p>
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
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $featured ) ); ?>"><?php echo esc_html( get_the_date( '', $featured ) ); ?></time>
		</p>
		<h2 id="journal-featured-title"><a href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a></h2>
		<p class="journal-featured__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $featured ), 36 ) ); ?></p>
		<a class="link-explore" href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php esc_html_e( 'Read', 'ovents' ); ?></a>
	</div>
</article>