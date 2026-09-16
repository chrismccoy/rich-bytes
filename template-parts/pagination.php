<?php
/**
 * The pagination strip below a listing grid.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'query' => null,
	]
);

$rich_bytes_query = ( $args['query'] instanceof WP_Query ) ? $args['query'] : $GLOBALS['wp_query'];
?>
<div class="border-t border-line bg-paper">
	<div class="max-w-content mx-auto px-6 md:px-10 py-8 flex flex-wrap gap-4 justify-between items-center text-[11px]">
		<?php
		rich_bytes_the_result_line( $rich_bytes_query );
		rich_bytes_the_pagination( $rich_bytes_query );
		?>
	</div>
</div>
