<?php
/**
 * The single post's left column.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_features = rich_bytes_get_features();
$rich_bytes_excerpt  = get_the_excerpt();
?>
<?php rich_bytes_the_swatch_chips(); ?>

<?php
rich_bytes_the_split_heading(
	get_the_title(),
	'h1',
	'font-serif text-[16vw] md:text-[88px] leading-[0.85] tracking-[-0.03em]',
	'italic text-zinc-500'
);
?>

<?php if ( '' !== trim( $rich_bytes_excerpt ) ) : ?>
	<p class="mt-6 text-[17px] leading-[1.5] text-zinc-600 max-w-[44ch]">
		<?php echo esc_html( $rich_bytes_excerpt ); ?>
	</p>
<?php endif; ?>

<?php
rich_bytes_the_stat_grid();
rich_bytes_the_app_links();
?>

<div class="mt-10 prose prose-sm max-w-none text-[14px] leading-[1.7] text-zinc-600">
	<?php
	the_content();

	wp_link_pages(
		[
			'before'   => '<nav class="mt-6 flex gap-2 text-[11px]" aria-label="' . esc_attr__( 'Post pages', 'rich-bytes' ) . '">',
			'after'    => '</nav>',
			'pagelink' => '<span class="w-9 h-9 rounded-full border border-line grid place-items-center">%</span>',
		]
	);
	?>
</div>

<?php if ( ! empty( $rich_bytes_features ) ) : ?>
	<section class="mt-14" aria-labelledby="rich-bytes-features-heading">
		<div class="flex justify-between items-baseline gap-4 mb-6">
			<h2 id="rich-bytes-features-heading" class="font-serif text-[28px] leading-none">
				<?php esc_html_e( 'Features', 'rich-bytes' ); ?>
			</h2>
			<span class="text-[10px] text-zinc-600 uppercase tracking-widest">
				<?php
				printf(
					esc_html( _n( '%s included', '%s included', count( $rich_bytes_features ), 'rich-bytes' ) ),
					esc_html( rich_bytes_pad_count( count( $rich_bytes_features ) ) )
				);
				?>
			</span>
		</div>

		<div class="grid gap-3">
			<?php foreach ( $rich_bytes_features as $rich_bytes_feature_index => $rich_bytes_feature ) : ?>
				<?php
				get_template_part(
					'template-parts/feature-row',
					null,
					[
						'index'       => $rich_bytes_feature_index,
						'title'       => $rich_bytes_feature['title'],
						'description' => $rich_bytes_feature['description'],
					]
				);
				?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( has_tag() ) : ?>
	<div class="mt-10 flex flex-wrap gap-2 text-[11px]">
		<?php foreach ( get_the_tags() as $rich_bytes_tag ) : ?>
			<a
				href="<?php echo esc_url( get_tag_link( $rich_bytes_tag->term_id ) ); ?>"
				class="px-3 py-1.5 rounded-full border border-line bg-white hover:bg-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
			>
				<?php echo esc_html( '#' . $rich_bytes_tag->name ); ?>
			</a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
