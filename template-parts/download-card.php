<?php
/**
 * One download card.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'index' => 0,
	]
);

$rich_bytes_index   = absint( $args['index'] );
$rich_bytes_file_id = rich_bytes_get_download_id();

if ( ! $rich_bytes_file_id ) {
	return;
}

$rich_bytes_url     = wp_get_attachment_url( $rich_bytes_file_id );
$rich_bytes_badge   = rich_bytes_get_file_badge( $rich_bytes_file_id );
$rich_bytes_size    = rich_bytes_format_bytes( rich_bytes_get_attachment_bytes( $rich_bytes_file_id ) );
$rich_bytes_color   = rich_bytes_get_color( get_the_ID(), $rich_bytes_index );
$rich_bytes_version = rich_bytes_get_meta( 'download_version' );
$rich_bytes_note    = rich_bytes_get_meta( 'download_note' );

if ( ! $rich_bytes_url ) {
	return;
}
?>
<article
	id="download-<?php the_ID(); ?>"
	class="md:col-span-3 <?php echo esc_attr( rich_bytes_download_rotation( $rich_bytes_index ) ); ?> hover:rotate-0 transition"
>
	<div class="paper-shadow-md bg-white rounded-card border border-line overflow-hidden flex flex-col h-full">
		<div
			class="h-9 flex justify-between items-center px-4 border-b border-line"
			style="background: <?php echo esc_attr( $rich_bytes_color ); ?>"
		>
			<span class="text-[10px]">
				<?php
				printf(
					esc_html__( '%1$s — %2$s', 'rich-bytes' ),
					esc_html( ( '' !== $rich_bytes_badge ) ? $rich_bytes_badge : __( 'FILE', 'rich-bytes' ) ),
					esc_html( $rich_bytes_size )
				);
				?>
			</span>
			<span class="text-[10px]" aria-hidden="true">● ○ ○</span>
		</div>

		<div class="p-4 flex-1 flex flex-col">
			<div class="flex justify-between items-start gap-3">
				<h2 class="font-serif text-[20px] leading-[0.95]">
					<a
						href="<?php the_permalink(); ?>"
						class="focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					>
						<?php the_title(); ?>
					</a>
				</h2>
				<?php if ( '' !== trim( $rich_bytes_version ) ) : ?>
					<span class="shrink-0 text-[10px] px-2 py-1 rounded-full bg-paper border border-line">
						<?php echo esc_html( $rich_bytes_version ); ?>
					</span>
				<?php endif; ?>
			</div>

			<div class="mt-3 text-[11px] text-zinc-600 leading-[1.4] rich-bytes-card-excerpt">
				<?php the_excerpt(); ?>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mt-3 h-[64px] rounded-lg overflow-hidden bg-paper border border-dashed border-line">
					<?php
					the_post_thumbnail(
						'rich-bytes-thumb',
						[
							'class'   => 'w-full h-full object-cover',
							'loading' => 'lazy',
							'alt'     => '',
						]
					);
					?>
				</div>
			<?php endif; ?>

			<div class="mt-auto pt-6 flex flex-wrap gap-2">
				<a
					href="<?php echo esc_url( $rich_bytes_url ); ?>"
					class="flex-1 h-11 px-4 rounded-full bg-ink text-paper text-[11px] grid place-items-center hover:bg-vermillon hover:text-ink transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					download
				>
					<?php esc_html_e( 'Download ↓', 'rich-bytes' ); ?>
					<span class="screen-reader-text">
						<?php
						printf(
							esc_html__( '%1$s, %2$s, %3$s', 'rich-bytes' ),
							esc_html( get_the_title() ),
							esc_html( $rich_bytes_badge ),
							esc_html( $rich_bytes_size )
						);
						?>
					</span>
				</a>

				<?php if ( '' !== trim( $rich_bytes_note ) ) : ?>
					<span class="h-11 px-3 rounded-full border border-line grid place-items-center text-[10px] text-zinc-600">
						<?php echo esc_html( $rich_bytes_note ); ?>
					</span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
