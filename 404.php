<?php
/**
 * The 404 template.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$rich_bytes_total  = rich_bytes_get_post_total();
$rich_bytes_window = min( 6, $rich_bytes_total );
$rich_bytes_offset = ( $rich_bytes_total > $rich_bytes_window )
	? wp_rand( 0, $rich_bytes_total - $rich_bytes_window )
	: 0;

$rich_bytes_args = [
	'post_type'              => 'post',
	'post_status'            => 'publish',
	'posts_per_page'         => 6,
	'offset'                 => $rich_bytes_offset,
	'orderby'                => 'date',
	'order'                  => 'DESC',
	'ignore_sticky_posts'    => true,
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
];

$rich_bytes_suggestions = new WP_Query( $rich_bytes_args );

if ( ! $rich_bytes_suggestions->have_posts() && $rich_bytes_offset > 0 ) {
	$rich_bytes_args['offset'] = 0;
	$rich_bytes_suggestions    = new WP_Query( $rich_bytes_args );
}
?>

<main id="primary">
	<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php if ( $rich_bytes_suggestions->have_posts() ) : ?>
		<div class="border-t border-line bg-desk/60">
			<div class="max-w-content mx-auto px-6 md:px-10 py-12 md:py-20 grid md:grid-cols-12 gap-y-12 gap-x-8 items-start">
				<?php
				while ( $rich_bytes_suggestions->have_posts() ) :
					$rich_bytes_suggestions->the_post();

					get_template_part(
						'template-parts/content',
						null,
						[
							'index'   => $rich_bytes_suggestions->current_post,
							'number'  => $rich_bytes_suggestions->current_post + 1,
							'variant' => 'random',
						]
					);
				endwhile;

				wp_reset_postdata();
				?>
			</div>
		</div>

		<div class="border-t border-line bg-paper">
			<div class="max-w-content mx-auto px-6 md:px-10 py-8 flex flex-wrap gap-4 justify-between items-center text-[11px]">
				<span class="text-zinc-600">
					<?php
					printf(
						esc_html( _n( '%s RANDOM SUGGESTION', '%s RANDOM SUGGESTIONS', $rich_bytes_suggestions->post_count, 'rich-bytes' ) ),
						esc_html( number_format_i18n( $rich_bytes_suggestions->post_count ) )
					);
					?>
				</span>
				<span class="w-9 h-9 rounded-full bg-ink text-paper grid place-items-center" aria-hidden="true">?</span>
			</div>
		</div>
	<?php endif; ?>
</main>

<?php
get_template_part( 'template-parts/modal-viewer' );

get_footer();
