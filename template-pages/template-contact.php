<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

$rich_bytes_rows = rich_bytes_get_contact_rows();
?>

<main id="primary" class="max-w-content mx-auto px-6 md:px-10 py-12 md:py-20 grid md:grid-cols-12 gap-10">
	<div class="md:col-span-5">
		<?php
		while ( have_posts() ) :
			the_post();

			rich_bytes_the_split_heading(
				get_the_title(),
				'h1',
				'font-serif text-[16vw] md:text-[84px] leading-[0.85] tracking-[-0.03em]',
				'italic text-zinc-500'
			);
			?>

			<div class="mt-6 text-[14px] leading-[1.6] text-zinc-600 max-w-[36ch] prose prose-sm max-w-none">
				<?php the_content(); ?>
			</div>
			<?php
		endwhile;
		?>

		<?php if ( ! empty( $rich_bytes_rows ) ) : ?>
			<dl class="mt-8 grid gap-3">
				<?php foreach ( $rich_bytes_rows as $rich_bytes_row ) : ?>
					<div class="p-4 rounded-xl bg-white border border-line flex justify-between items-center gap-4">
						<dt class="text-[11px] text-zinc-600 uppercase tracking-widest"><?php echo esc_html( $rich_bytes_row['label'] ); ?></dt>
						<dd class="text-[13px] m-0"><?php echo esc_html( $rich_bytes_row['value'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>

	<div class="md:col-span-7">
		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</div>
</main>

<?php
get_footer();
