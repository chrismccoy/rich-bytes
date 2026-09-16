<?php
/**
 * Previous and next post links under the browser panel.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_previous = get_previous_post();
$rich_bytes_next     = get_next_post();

if ( ! $rich_bytes_previous && ! $rich_bytes_next ) {
	return;
}

$rich_bytes_link_classes = 'p-4 rounded-xl border border-line bg-white hover:bg-ink hover:text-paper transition flex justify-between items-center gap-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
?>
<nav class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4" aria-label="<?php esc_attr_e( 'Post navigation', 'rich-bytes' ); ?>">
	<?php if ( $rich_bytes_previous instanceof WP_Post ) : ?>
		<a href="<?php echo esc_url( get_permalink( $rich_bytes_previous ) ); ?>" class="<?php echo esc_attr( $rich_bytes_link_classes ); ?>" rel="prev">
			<span class="text-[11px]"><?php echo esc_html_x( '← PREV', 'previous post', 'rich-bytes' ); ?></span>
			<span class="font-serif text-xl text-right"><?php echo esc_html( get_the_title( $rich_bytes_previous ) ); ?></span>
		</a>
	<?php endif; ?>

	<?php if ( $rich_bytes_next instanceof WP_Post ) : ?>
		<a href="<?php echo esc_url( get_permalink( $rich_bytes_next ) ); ?>" class="<?php echo esc_attr( $rich_bytes_link_classes ); ?>" rel="next">
			<span class="font-serif text-xl"><?php echo esc_html( get_the_title( $rich_bytes_next ) ); ?></span>
			<span class="text-[11px]"><?php echo esc_html_x( 'NEXT →', 'next post', 'rich-bytes' ); ?></span>
		</a>
	<?php endif; ?>
</nav>
