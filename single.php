<?php
/**
 * Single journal post.
 *
 * @package Ovents
 */
get_header();
?>
<main id="main" class="inner-page">
	<?php
	while ( have_posts() ) {
		the_post();
		$cats    = get_the_category();
		$toc     = function_exists( 'ovents_journal_current_toc' ) ? ovents_journal_current_toc() : array();
		$show_toc = count( $toc ) >= 4;
		get_template_part( 'template-parts/inner', 'hero' );
		get_template_part( 'template-parts/journal', 'nav' );
		?>
		<article <?php post_class( 'section section--inner journal-single' ); ?>>
			<div class="wrap journal-layout journal-layout--with-aside">
			<div class="journal-single__main content-prose content-prose--journal">
				<?php if ( $show_toc ) : ?>
					<details class="journal-toc journal-toc--mobile">
						<summary><?php esc_html_e( 'On this page', 'ovents' ); ?></summary>
						<ol class="journal-toc__list">
							<?php foreach ( $toc as $item ) : ?>
								<li><a href="<?php echo esc_url( '#' . $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</details>
				<?php endif; ?>
				<p class="journal-single__meta">
					<span class="journal-single__byline"><?php esc_html_e( 'Ovents', 'ovents' ); ?></span>
					<span aria-hidden="true"> · </span>
					<?php
					$reading = function_exists( 'ovents_journal_reading_time_minutes' ) ? ovents_journal_reading_time_minutes( get_the_ID() ) : 1;
					/* translators: %d: minutes to read */
					echo esc_html( sprintf( _n( '%d min read', '%d min read', $reading, 'ovents' ), $reading ) );
					?>
					<span aria-hidden="true"> · </span>
					<?php
					$linked = array();
					foreach ( $cats as $cat ) {
						if ( 'uncategorized' === $cat->slug ) {
							continue;
						}
						$linked[] = '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
					}
					if ( $linked ) {
						echo implode( '<span aria-hidden="true"> · </span>', $linked );
						echo '<span aria-hidden="true"> · </span>';
					}
					?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</p>
				<div class="journal-single__body">
					<?php the_content(); ?>
				</div>
			</div>
			<?php
			set_query_var( 'ovents_journal_toc', $show_toc ? $toc : array() );
			get_template_part( 'template-parts/journal', 'aside' );
			?>
			</div>
		</article>
		<?php
		get_template_part( 'template-parts/journal', 'more' );
	}
	?>
</main>
<?php
get_footer();