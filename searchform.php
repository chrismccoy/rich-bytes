<?php
/**
 * The search form.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_field_id = wp_unique_id( 'rich-bytes-search-' );

$rich_bytes_placeholder = apply_filters( 'rich_bytes_search_placeholder', __( 'search apps…', 'rich-bytes' ) );
?>
<form role="search" method="get" class="flex gap-2 ml-auto" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $rich_bytes_field_id ); ?>">
		<?php echo esc_html_x( 'Search for:', 'label', 'rich-bytes' ); ?>
	</label>
	<div class="relative">
		<input
			type="search"
			id="<?php echo esc_attr( $rich_bytes_field_id ); ?>"
			class="h-10 w-[180px] md:w-[260px] pl-10 pr-4 rounded-full border border-line bg-white text-xs focus:outline-none focus:border-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
			placeholder="<?php echo esc_attr( $rich_bytes_placeholder ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
		/>
		<span class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-600 text-xs" aria-hidden="true">⌕</span>
	</div>
	<button
		type="submit"
		class="h-10 px-5 rounded-full bg-ink text-paper text-xs hover:bg-vermillon hover:text-ink transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
	>
		<?php echo esc_html_x( 'Search', 'submit button', 'rich-bytes' ); ?>
	</button>
</form>
