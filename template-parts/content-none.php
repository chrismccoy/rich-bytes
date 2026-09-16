<?php
/**
 * The empty state, shared by 404 and any listing with no posts.
 */

defined( 'ABSPATH' ) || exit;

if ( is_404() ) {
	$rich_bytes_chip     = __( 'ERROR 404', 'rich-bytes' );
	$rich_bytes_status   = __( 'PAGE NOT FOUND', 'rich-bytes' );
	$rich_bytes_heading  = __( 'Lost paper.', 'rich-bytes' );
	$rich_bytes_message  = __( 'This page fell off the desk. The app you are looking for does not exist. Pick a random one below, or search.', 'rich-bytes' );
} elseif ( is_search() ) {
	$rich_bytes_chip     = __( 'SEARCH', 'rich-bytes' );
	$rich_bytes_status   = __( 'NOTHING FOUND', 'rich-bytes' );
	$rich_bytes_heading  = __( 'No matches.', 'rich-bytes' );
	$rich_bytes_message  = __( 'Nothing on the desk matches that search. Try a shorter word, or browse everything.', 'rich-bytes' );
} else {
	$rich_bytes_chip     = __( 'EMPTY', 'rich-bytes' );
	$rich_bytes_status   = __( 'NO POSTS YET', 'rich-bytes' );
	$rich_bytes_heading  = __( 'Clear desk.', 'rich-bytes' );
	$rich_bytes_message  = __( 'There is nothing published here yet. Check back soon.', 'rich-bytes' );
}
?>
<div class="max-w-content mx-auto px-6 md:px-10 pt-12 md:pt-20 pb-10 grid md:grid-cols-12 gap-8">
	<div class="md:col-span-8">
		<div class="flex flex-wrap gap-2 mb-6">
			<span class="px-3 py-1 rounded-full border border-line text-[11px]"><?php echo esc_html( $rich_bytes_chip ); ?></span>
			<span class="px-3 py-1 rounded-full bg-ink text-paper text-[11px]"><?php echo esc_html( $rich_bytes_status ); ?></span>
		</div>

		<?php
		rich_bytes_the_split_heading(
			$rich_bytes_heading,
			is_404() ? 'h1' : 'h2',
			'font-serif text-[20vw] md:text-[11vw] leading-[0.80] tracking-[-0.04em]'
		);
		?>
	</div>

	<div class="md:col-span-4 flex flex-col justify-end pb-4">
		<p class="text-[15px] leading-[1.5] max-w-[36ch] text-zinc-600">
			<?php echo esc_html( $rich_bytes_message ); ?>
		</p>

		<div class="mt-6 flex flex-wrap gap-2">
			<a
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
				class="h-11 px-4 rounded-full bg-ink text-paper text-xs grid place-items-center hover:bg-vermillon hover:text-ink transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
			>
				<?php esc_html_e( 'Back to the desk →', 'rich-bytes' ); ?>
			</a>
		</div>

		<div class="mt-4">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>
