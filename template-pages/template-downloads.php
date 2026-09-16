<?php
/**
 * Template Name: Downloads
 */

defined( 'ABSPATH' ) || exit;

get_header();

$rich_bytes_totals = rich_bytes_get_download_totals();

$rich_bytes_paged = max(
	1,
	(int) get_query_var( 'paged' ),
	(int) get_query_var( 'page' )
);

$rich_bytes_downloads = new WP_Query(
	[
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $rich_bytes_paged,
		'meta_query'     => [
			[
				'key'     => '_rich_bytes_download_file',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
			],
		],
	]
);

$rich_bytes_attachment_ids = [];

foreach ( $rich_bytes_downloads->posts as $rich_bytes_download_post ) {
	$rich_bytes_attachment_id = absint(
		get_post_meta( $rich_bytes_download_post->ID, '_rich_bytes_download_file', true )
	);

	if ( $rich_bytes_attachment_id ) {
		$rich_bytes_attachment_ids[] = $rich_bytes_attachment_id;
	}
}

if ( ! empty( $rich_bytes_attachment_ids ) ) {
	if ( function_exists( '_prime_post_caches' ) ) {
		_prime_post_caches( $rich_bytes_attachment_ids, false, true );
	} else {
		update_meta_cache( 'post', $rich_bytes_attachment_ids );
	}
}
?>

<main id="primary">
	<div class="max-w-content mx-auto px-6 md:px-10 pt-12 md:pt-20 pb-10">
		<div class="flex flex-wrap gap-3 mb-6">
			<span class="px-3 py-1 rounded-full border border-line text-[11px]">
				<?php esc_html_e( 'SECTION', 'rich-bytes' ); ?>
			</span>
			<span class="px-3 py-1 rounded-full bg-ink text-paper text-[11px]">
				<?php
				printf(
					esc_html__( '%1$s — %2$s FILES — %3$s', 'rich-bytes' ),
					esc_html( mb_strtoupper( get_the_title() ) ),
					esc_html( number_format_i18n( $rich_bytes_totals['count'] ) ),
					esc_html( rich_bytes_format_bytes( $rich_bytes_totals['bytes'] ) )
				);
				?>
			</span>
		</div>

		<div class="grid md:grid-cols-12 gap-8 items-end">
			<?php
			rich_bytes_the_split_heading(
				get_the_title(),
				'h1',
				'md:col-span-8 font-serif text-[14vw] md:text-[88px] leading-[0.85] tracking-[-0.04em]',
				'italic text-zinc-500'
			);
			?>

			<div class="md:col-span-4 pb-4">
				<div class="text-[13px] leading-[1.6] text-zinc-600 max-w-[34ch] prose prose-sm max-w-none">
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;

					rewind_posts();
					?>
				</div>

				<?php if ( ! empty( $rich_bytes_totals['types'] ) ) : ?>
					<div class="mt-4 flex flex-wrap gap-2">
						<?php foreach ( $rich_bytes_totals['types'] as $rich_bytes_type => $rich_bytes_count ) : ?>
							<span class="px-3 py-1 rounded-full bg-white border border-line text-[11px]">
								<?php
								printf(
									esc_html__( '%1$s — %2$s', 'rich-bytes' ),
									esc_html( $rich_bytes_type ),
									esc_html( rich_bytes_pad_count( $rich_bytes_count ) )
								);
								?>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php if ( $rich_bytes_downloads->have_posts() ) : ?>
		<div class="border-t border-line bg-desk/60">
			<div class="max-w-content mx-auto px-6 md:px-10 py-12 grid md:grid-cols-12 gap-6">
				<?php
				while ( $rich_bytes_downloads->have_posts() ) :
					$rich_bytes_downloads->the_post();

					get_template_part(
						'template-parts/download-card',
						null,
						[
							'index' => $rich_bytes_downloads->current_post,
						]
					);
				endwhile;

				wp_reset_postdata();
				?>
			</div>
		</div>

		<div class="border-t border-line bg-paper">
			<div class="max-w-content mx-auto px-6 md:px-10 py-8 flex flex-wrap gap-4 justify-between items-center text-[11px]">
				<?php
				rich_bytes_the_result_line( $rich_bytes_downloads );
				rich_bytes_the_pagination( $rich_bytes_downloads );
				?>
			</div>
		</div>
	<?php else : ?>
		<div class="border-t border-line bg-desk/60">
			<div class="max-w-content mx-auto px-6 md:px-10 py-16 text-center text-[13px] text-zinc-600">
				<?php esc_html_e( 'No files are published yet. Attach one from any post using the Download File box.', 'rich-bytes' ); ?>
			</div>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
