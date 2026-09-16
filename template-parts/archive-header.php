<?php
/**
 * The listing header for archives, taxonomies and search results.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'variant' => 'archive',
	]
);

$rich_bytes_range = rich_bytes_query_range();

switch ( $args['variant'] ) {
	case 'category':
		$rich_bytes_chip        = __( 'CATEGORY', 'rich-bytes' );
		$rich_bytes_heading     = single_cat_title( '', false );
		$rich_bytes_description = category_description();
		$rich_bytes_gradient    = 'from-swatch-yellow via-swatch-sky to-swatch-pink';
		break;

	case 'tag':
		$rich_bytes_chip        = __( 'TAG', 'rich-bytes' );
		$rich_bytes_heading     = single_tag_title( '', false );
		$rich_bytes_description = tag_description();
		$rich_bytes_gradient    = 'from-swatch-mint via-swatch-periwinkle to-swatch-seafoam';
		break;

	case 'search':
		$rich_bytes_chip        = __( 'SEARCH', 'rich-bytes' );
		$rich_bytes_heading     = get_search_query();
		$rich_bytes_description = '';
		$rich_bytes_gradient    = '';
		break;

	default:
		$rich_bytes_chip        = __( 'ARCHIVE', 'rich-bytes' );
		$rich_bytes_heading     = get_the_archive_title();
		$rich_bytes_description = get_the_archive_description();
		$rich_bytes_gradient    = '';
		break;
}
?>
<div class="max-w-content mx-auto px-6 md:px-10 pt-12 md:pt-20 pb-10 grid md:grid-cols-12 gap-8">
	<div class="md:col-span-8">
		<div class="flex flex-wrap gap-2 mb-6">
			<span class="px-3 py-1 rounded-full border border-line text-[11px]"><?php echo esc_html( $rich_bytes_chip ); ?></span>
			<span class="px-3 py-1 rounded-full bg-ink text-paper text-[11px]">
				<?php if ( 'search' === $args['variant'] ) : ?>
					<?php
					printf(
						esc_html( _n( '%1$s RESULT FOR “%2$s”', '%1$s RESULTS FOR “%2$s”', $rich_bytes_range['total'], 'rich-bytes' ) ),
						esc_html( number_format_i18n( $rich_bytes_range['total'] ) ),
						esc_html( mb_strtoupper( $rich_bytes_heading ) )
					);
					?>
				<?php else : ?>
					<?php
					printf(
						esc_html__( '%1$s — %2$s PROJECTS — PAGE %3$s/%4$s', 'rich-bytes' ),
						esc_html( mb_strtoupper( wp_strip_all_tags( $rich_bytes_heading ) ) ),
						esc_html( number_format_i18n( $rich_bytes_range['total'] ) ),
						esc_html( number_format_i18n( $rich_bytes_range['page'] ) ),
						esc_html( number_format_i18n( $rich_bytes_range['pages'] ) )
					);
					?>
				<?php endif; ?>
			</span>
		</div>

		<?php if ( 'search' === $args['variant'] ) : ?>
			<h1 class="font-serif text-[18vw] md:text-[11vw] leading-[0.82] tracking-[-0.04em]">
				<?php esc_html_e( 'Results for', 'rich-bytes' ); ?>
				<br /><span class="inline-block px-6 py-2 rounded-full bg-ink text-paper text-[6vw] md:text-[5vw] leading-none mt-2">“<?php echo esc_html( $rich_bytes_heading ); ?>”</span>
			</h1>
		<?php else : ?>
			<?php
			rich_bytes_the_split_heading(
				wp_strip_all_tags( $rich_bytes_heading ),
				'h1',
				'font-serif text-[18vw] md:text-[11vw] leading-[0.82] tracking-[-0.04em]'
			);
			?>
		<?php endif; ?>
	</div>

	<div class="md:col-span-4 flex flex-col justify-end pb-4">
		<?php if ( '' !== trim( (string) $rich_bytes_description ) ) : ?>
			<div class="text-[15px] leading-[1.5] max-w-[36ch] text-zinc-600">
				<?php echo wp_kses_post( $rich_bytes_description ); ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $rich_bytes_gradient ) : ?>
			<div class="mt-6 h-2 w-full rounded-full bg-gradient-to-r <?php echo esc_attr( $rich_bytes_gradient ); ?>" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
</div>
