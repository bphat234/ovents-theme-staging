<?php
/**
 * Journal archive: category filter and post cards.
 *
 * @package Ovents
 */

$journal_url = get_permalink( (int) get_option( 'page_for_posts' ) );
if ( ! $journal_url ) {
	$journal_url = home_url( '/blog/' );
}
$terms = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'name',
	)
);

$featured_id = 0;
if ( ! is_paged() && function_exists( 'ovents_journal_featured_post' ) ) {
	$cat_id      = is_category() ? (int) get_queried_object_id() : 0;
	$featured    = ovents_journal_featured_post( $cat_id );
	$featured_id = $featured instanceof WP_Post ? (int) $featured->ID : 0;
}
?>
<?php if ( $featured_id ) : ?>
	<?php get_template_part( 'template-parts/journal', 'featured' ); ?>
<?php endif; ?>
<nav class="journal-cats" aria-label="<?php esc_attr_e( 'Journal categories', 'ovents' ); ?>">
	<a class="<?php echo is_home() ? 'is-current' : ''; ?>" href="<?php echo esc_url( $journal_url ); ?>"><?php esc_html_e( 'All', 'ovents' ); ?></a>
	<?php foreach ( $terms as $term ) : ?>
		<?php if ( 'uncategorized' === $term->slug ) { continue; } ?>
		<a class="<?php echo is_category( $term->term_id ) ? 'is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
	<?php endforeach; ?>
</nav>
<?php if ( have_posts() ) : ?>
	<div class="journal-list">
		<?php
		while ( have_posts() ) {
			the_post();
			if ( $featured_id && (int) get_the_ID() === $featured_id && ! is_paged() ) {
				continue;
			}
			ovents_journal_render_card( get_post() );
		}
		?>
	</div>
	<nav class="journal-pager" aria-label="<?php esc_attr_e( 'Journal pages', 'ovents' ); ?>">
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'ovents' ),
				'next_text' => __( 'Next', 'ovents' ),
			)
		);
		?>
	</nav>
<?php else : ?>
	<div class="content-prose">
		<p>Planning tips and notes on weddings, corporate events and private celebrations. New articles will be published here.</p>
		<p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get in touch</a> to discuss your event.</p>
	</div>
<?php endif; ?>