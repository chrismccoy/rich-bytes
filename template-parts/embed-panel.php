<?php
/**
 * The browser chrome panel on a single post.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_post_id = get_the_ID();
$rich_bytes_index   = rich_bytes_get_post_index( $rich_bytes_post_id );
$rich_bytes_color   = rich_bytes_get_color( $rich_bytes_post_id, $rich_bytes_index );
$rich_bytes_display = rich_bytes_get_display_url( $rich_bytes_post_id );
$rich_bytes_total   = rich_bytes_get_post_total();
?>
<div class="paper-shadow-lg bg-white rounded-modal border border-line overflow-hidden">
	<div
		class="h-11 flex items-center justify-between gap-3 px-4 border-b border-line"
		style="background: <?php echo esc_attr( $rich_bytes_color ); ?>"
	>
		<div class="flex gap-1.5" aria-hidden="true">
			<div class="w-3 h-3 rounded-full bg-mac-close"></div>
			<div class="w-3 h-3 rounded-full bg-mac-min"></div>
			<div class="w-3 h-3 rounded-full bg-mac-max"></div>
		</div>
		<span class="text-[11px] px-3 py-1 rounded-full bg-white border border-line truncate">
			<?php
			printf(
				esc_html__( '%s — live', 'rich-bytes' ),
				esc_html( $rich_bytes_display )
			);
			?>
		</span>
		<span class="w-2 h-2 rounded-full bg-green-600 animate-pulse" aria-hidden="true"></span>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="aspect-[16/11] bg-ink">
			<?php
			the_post_thumbnail(
				'rich-bytes-embed',
				[
					'class'         => 'w-full h-full object-cover',
					'fetchpriority' => 'high',
					'alt'           => sprintf(
						esc_attr__( 'Screenshot of %s', 'rich-bytes' ),
						get_the_title()
					),
				]
			);
			?>
		</div>
	<?php else : ?>
		<div class="aspect-[16/11] bg-ink grid place-items-center text-paper font-serif text-3xl md:text-5xl px-6 text-center">
			<?php echo esc_html( get_the_title() ); ?>
		</div>
	<?php endif; ?>

	<div class="p-3 bg-paper border-t border-line flex justify-between gap-3 text-[10px] text-zinc-600 uppercase">
		<span><?php esc_html_e( 'No cookies', 'rich-bytes' ); ?></span>
		<?php if ( $rich_bytes_index && $rich_bytes_total ) : ?>
			<span>
				<?php
				printf(
					esc_html__( 'APP %1$s / %2$s', 'rich-bytes' ),
					esc_html( rich_bytes_pad_count( $rich_bytes_index ) ),
					esc_html( number_format_i18n( $rich_bytes_total ) )
				);
				?>
			</span>
		<?php endif; ?>
	</div>
</div>
