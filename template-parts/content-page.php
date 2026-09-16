<?php
/**
 * A static page
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_content = apply_filters( 'the_content', get_the_content() );
$rich_bytes_toc     = rich_bytes_get_toc_items( $rich_bytes_content );
?>
<div class="md:col-span-4">
	<div class="md:sticky md:top-sticky">
		<?php
		rich_bytes_the_split_heading(
			get_the_title(),
			'h1',
			'font-serif text-[56px] md:text-[72px] leading-[0.85] tracking-[-0.03em]',
			'italic text-zinc-500'
		);
		?>

		<?php if ( 1 < count( $rich_bytes_toc ) ) : ?>
			<nav
				class="mt-8 p-4 rounded-xl bg-white border border-line paper-shadow-lg text-[11px] leading-relaxed"
				aria-labelledby="rich-bytes-toc-heading"
			>
				<h2 id="rich-bytes-toc-heading" class="text-zinc-600 uppercase tracking-widest mb-2 font-normal text-[11px]">
					<?php esc_html_e( 'On this page', 'rich-bytes' ); ?>
				</h2>
				<ul class="space-y-2 list-none m-0 p-0">
					<?php foreach ( $rich_bytes_toc as $rich_bytes_item ) : ?>
						<li class="<?php echo esc_attr( ( 3 === $rich_bytes_item['level'] ) ? 'pl-3' : '' ); ?>">
							<a
								href="#<?php echo esc_attr( $rich_bytes_item['id'] ); ?>"
								class="block hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
							>
								<?php
								printf(
									esc_html__( '— %s', 'rich-bytes' ),
									esc_html( $rich_bytes_item['text'] )
								);
								?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>

<div class="md:col-span-8">
	<div class="bg-white rounded-panel border border-line paper-shadow-lg p-8 md:p-12">
		<div class="prose max-w-none">
			<?php
			echo str_replace( ']]>', ']]&gt;', $rich_bytes_content );

			wp_link_pages(
				[
					'before'   => '<nav class="mt-6 flex gap-2 text-[11px]" aria-label="' . esc_attr__( 'Page sections', 'rich-bytes' ) . '">',
					'after'    => '</nav>',
					'pagelink' => '<span class="w-9 h-9 rounded-full border border-line grid place-items-center">%</span>',
				]
			);
			?>
		</div>
	</div>
</div>
