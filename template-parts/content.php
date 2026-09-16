<?php
/**
 * The card used by every listing template.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'index'   => 0,
		'number'  => 1,
		'variant' => 'default',
		'found'   => false,
	]
);

$rich_bytes_index  = absint( $args['index'] );
$rich_bytes_color  = rich_bytes_get_color( get_the_ID(), $rich_bytes_index );
$rich_bytes_type   = rich_bytes_get_type_label();
$rich_bytes_found  = (bool) $args['found'];
$rich_bytes_title  = get_the_title();
$rich_bytes_search = get_search_query();

$rich_bytes_excerpt = get_the_excerpt();

if ( 'archive' === $args['variant'] ) {
	$rich_bytes_label = sprintf(
		__( '%1$s — %2$s', 'rich-bytes' ),
		get_the_date( 'Ym' ),
		rich_bytes_pad_count( $args['number'] )
	);
} elseif ( $rich_bytes_found ) {
	$rich_bytes_label = sprintf(
		__( '%s — FOUND', 'rich-bytes' ),
		mb_strtoupper( $rich_bytes_search )
	);
} elseif ( 'random' === $args['variant'] ) {
	$rich_bytes_label = sprintf(
		__( '%1$s — RANDOM — %2$s', 'rich-bytes' ),
		$rich_bytes_type,
		rich_bytes_pad_count( $args['number'] )
	);
} else {
	$rich_bytes_label = sprintf(
		__( '%1$s — %2$s — %3$s', 'rich-bytes' ),
		$rich_bytes_type,
		get_the_date( 'Y' ),
		rich_bytes_pad_count( $args['number'] )
	);
}

$rich_bytes_frame  = $rich_bytes_found ? 'border-2 border-ink' : 'border border-line';
$rich_bytes_header = $rich_bytes_found ? 'border-b-2 border-ink' : 'border-b border-line';
$rich_bytes_weight = $rich_bytes_found ? ' font-bold' : '';
$rich_bytes_modal  = rich_bytes_modal_enabled();

$rich_bytes_classes = rich_bytes_card_span( $rich_bytes_index )
	. ' group ' . rich_bytes_card_rotation( $rich_bytes_index )
	. ' hover:rotate-0 transition duration-card hover:z-card paper-card'
	. ( $rich_bytes_modal ? ' cursor-pointer is-modal-card' : '' );
?>
<article
	id="post-<?php the_ID(); ?>"
	<?php post_class( $rich_bytes_classes ); ?>
	<?php
	if ( $rich_bytes_modal ) {
		rich_bytes_the_card_data_attributes( $rich_bytes_index, $rich_bytes_excerpt );
	}
	?>
>
	<div class="paper-shadow bg-white rounded-card <?php echo esc_attr( $rich_bytes_frame ); ?> overflow-hidden">
		<div
			class="h-10 flex items-center justify-between px-4 <?php echo esc_attr( $rich_bytes_header ); ?>"
			style="background: <?php echo esc_attr( $rich_bytes_color ); ?>"
		>
			<span class="text-[11px]<?php echo esc_attr( $rich_bytes_weight ); ?>"><?php echo esc_html( $rich_bytes_label ); ?></span>
			<span class="text-[11px]" aria-hidden="true">● ○ ○</span>
		</div>

		<div class="p-6">
			<div class="flex justify-between items-start gap-4">
				<h2 class="font-serif text-[28px] md:text-[32px] leading-[0.9] tracking-tight max-w-[10ch]">
					<a
						href="<?php the_permalink(); ?>"
						class="focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
						<?php if ( $rich_bytes_modal && 'arrow_title' === rich_bytes_modal_trigger() ) : ?>
							data-rich-bytes-card-open-link
						<?php endif; ?>
					>
						<?php
						if ( $rich_bytes_found && '' !== trim( $rich_bytes_search ) ) {
							echo rich_bytes_highlight_query( $rich_bytes_title, $rich_bytes_search );
						} else {
							echo esc_html( $rich_bytes_title );
						}
						?>
					</a>
				</h2>

				<?php $rich_bytes_badge_classes = 'shrink-0 w-11 h-11 -m-1.5 rounded-full border border-line grid place-items-center group-hover:bg-ink group-hover:text-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink'; ?>

				<?php if ( $rich_bytes_modal ) : ?>
					<button
						type="button"
						class="<?php echo esc_attr( $rich_bytes_badge_classes ); ?>"
						data-rich-bytes-card-open
					>
						<span aria-hidden="true">↗</span>
						<span class="screen-reader-text">
							<?php
							printf(
								esc_html__( 'Quick look at %s', 'rich-bytes' ),
								esc_html( $rich_bytes_title )
							);
							?>
						</span>
					</button>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>" class="<?php echo esc_attr( $rich_bytes_badge_classes ); ?>">
						<span aria-hidden="true">↗</span>
						<span class="screen-reader-text">
							<?php
							printf(
								esc_html__( 'Open %s', 'rich-bytes' ),
								esc_html( $rich_bytes_title )
							);
							?>
						</span>
					</a>
				<?php endif; ?>
			</div>

			<div class="mt-4 text-[13px] leading-[1.5] text-zinc-600 max-w-[28ch] rich-bytes-card-excerpt">
				<?php
				echo apply_filters( 'the_excerpt', $rich_bytes_excerpt );
				?>
			</div>

			<?php rich_bytes_the_card_preview( ( 4 > $rich_bytes_index % 6 ) ? 'h-[140px]' : 'h-[120px]' ); ?>
		</div>
	</div>
</article>
