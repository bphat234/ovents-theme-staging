<?php
/**
 * Related journal cards before the footer CTA.
 *
 * @package Ovents
 */

if ( ! is_singular( 'post' ) ) {
	return;
}

$post_id = (int) get_the_ID();
$related = function_exists( 'ovents_journal_related_posts' ) ? ovents_journal_related_posts( $post_id, 3 ) : array();
if ( ! $related ) {
	return;
}
?>
<section class="journal-more section section--inner" aria-labelledby="journal-more-heading">
	<div class="wrap">
		<h2 id="journal-more-heading" class="journal-more__title"><?php esc_html_e( 'More from the journal', 'ovents' ); ?></h2>
		<div class="journal-list journal-list--more">
			<?php
			foreach ( $related as $item ) {
				if ( $item instanceof WP_Post ) {
					ovents_journal_render_card( $item );
				}
			}
			?>
		</div>
	</div>
</section>