<?php
/**
 * One feature row on a single post.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'index'       => 0,
		'title'       => '',
		'description' => '',
	]
);

if ( '' === trim( (string) $args['title'] ) ) {
	return;
}

$rich_bytes_badge_color = rich_bytes_get_swatch_by_index( absint( $args['index'] ) );
?>
<div class="rounded-feature bg-white border border-line p-4 flex gap-4">
	<div
		class="w-10 h-10 shrink-0 rounded-full border border-line grid place-items-center font-serif"
		style="background: <?php echo esc_attr( $rich_bytes_badge_color ); ?>"
		aria-hidden="true"
	>
		<?php echo esc_html( rich_bytes_pad_count( absint( $args['index'] ) + 1 ) ); ?>
	</div>
	<div>
		<div class="text-[13px] font-medium"><?php echo esc_html( $args['title'] ); ?></div>
		<?php if ( '' !== trim( (string) $args['description'] ) ) : ?>
			<div class="mt-1 text-[12px] text-zinc-600"><?php echo esc_html( $args['description'] ); ?></div>
		<?php endif; ?>
	</div>
</div>
