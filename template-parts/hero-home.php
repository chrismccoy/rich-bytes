<?php
/**
 * The home hero.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_line_one   = rich_bytes_get_option( 'rich_bytes_hero_line_one' );
$rich_bytes_line_two   = rich_bytes_get_option( 'rich_bytes_hero_line_two' );
$rich_bytes_line_three = rich_bytes_get_option( 'rich_bytes_hero_line_three' );
$rich_bytes_intro      = rich_bytes_get_option( 'rich_bytes_hero_intro' );
$rich_bytes_ctas       = rich_bytes_get_hero_ctas();
?>
<div class="max-w-content mx-auto px-6 md:px-10 pt-12 md:pt-20 pb-10 grid md:grid-cols-12 gap-8">
	<div class="md:col-span-8">
		<h1 class="font-serif text-[18vw] md:text-[11vw] leading-[0.82] tracking-[-0.04em]">
			<?php echo esc_html( $rich_bytes_line_one ); ?>
			<?php if ( '' !== trim( $rich_bytes_line_two ) ) : ?>
				<br /><span class="italic font-normal text-zinc-500"><?php echo esc_html( $rich_bytes_line_two ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== trim( $rich_bytes_line_three ) ) : ?>
				<br /><?php echo esc_html( $rich_bytes_line_three ); ?>
			<?php endif; ?>
		</h1>
	</div>

	<div class="md:col-span-4 flex flex-col justify-end pb-4">
		<?php if ( '' !== trim( $rich_bytes_intro ) ) : ?>
			<div class="text-[15px] leading-[1.5] max-w-[36ch] text-zinc-600" data-rich-bytes-hero-intro>
				<?php echo wp_kses_post( $rich_bytes_intro ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $rich_bytes_ctas ) ) : ?>
			<div class="mt-6 flex flex-wrap gap-2">
				<?php foreach ( $rich_bytes_ctas as $rich_bytes_cta ) : ?>
					<a
						href="<?php echo esc_url( $rich_bytes_cta['url'] ); ?>"
						class="px-4 h-11 rounded-full border border-line text-xs grid place-items-center hover:bg-white transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					>
						<?php echo esc_html( $rich_bytes_cta['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
