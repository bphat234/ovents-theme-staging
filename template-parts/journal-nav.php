<?php
/**
 * Breadcrumbs and back link under the inner hero (journal single).
 *
 * @package Ovents
 */

if ( ! is_singular( 'post' ) ) {
	return;
}
?>
<div class="journal-chrome wrap">
	<?php
	if ( function_exists( 'ovents_render_breadcrumbs' ) ) {
		ovents_render_breadcrumbs();
	}
	?>
	<p class="journal-chrome__back">
		<a class="link-explore" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Back to the journal', 'ovents' ); ?></a>
	</p>
</div>