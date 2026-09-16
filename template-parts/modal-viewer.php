<?php
/**
 * The quick-look modal.
 */

defined( 'ABSPATH' ) || exit;

if ( ! rich_bytes_modal_enabled() ) {
	return;
}
?>
<dialog
	id="rich-bytes-viewer"
	class="p-0 bg-transparent backdrop:bg-ink/40 backdrop:backdrop-blur-md w-[92vw] max-w-5xl rounded-modal overflow-hidden paper-shadow border-0 m-auto"
	aria-labelledby="rich-bytes-viewer-title"
>
	<div class="bg-white">
		<div
			class="h-11 border-b border-line flex items-center justify-between gap-3 px-4"
			style="background: <?php echo esc_attr( '#F5F1EB' ); ?>"
			data-rich-bytes-viewer-chrome
		>
			<div class="flex gap-1.5" aria-hidden="true">
				<div class="w-3 h-3 rounded-full bg-mac-close"></div>
				<div class="w-3 h-3 rounded-full bg-mac-min"></div>
				<div class="w-3 h-3 rounded-full bg-mac-max"></div>
			</div>

			<span class="text-[11px] bg-white border border-line px-3 py-1 rounded-full truncate" data-rich-bytes-viewer-url></span>

			<button
				type="button"
				class="w-11 h-11 grid place-items-center rounded-full bg-ink text-paper focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
				data-rich-bytes-viewer-close
			>
				<span aria-hidden="true">✕</span>
				<span class="screen-reader-text"><?php esc_html_e( 'Close quick look', 'rich-bytes' ); ?></span>
			</button>
		</div>

		<div class="p-6 md:p-10 grid md:grid-cols-[1.1fr_0.9fr] gap-6 md:gap-10">
			<div>
				<span
					class="inline-block px-2 py-1 rounded-full border border-line text-[10px] mb-3"
					data-rich-bytes-viewer-color
				></span>

				<h2 id="rich-bytes-viewer-title" class="font-serif text-4xl md:text-6xl leading-none tracking-tight" data-rich-bytes-viewer-heading></h2>

				<p class="mt-2 text-[11px] text-zinc-600" data-rich-bytes-viewer-type></p>
				<p class="mt-6 text-[15px] leading-relaxed text-zinc-600" data-rich-bytes-viewer-desc></p>

				<div class="mt-8 flex flex-wrap gap-3">
					<a
						href="<?php echo esc_url( home_url( '/' ) ); ?>"
						class="h-12 px-7 rounded-full bg-vermillon text-ink text-sm grid place-items-center hover:bg-ink hover:text-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
						data-rich-bytes-viewer-view
					>
						<?php esc_html_e( 'View →', 'rich-bytes' ); ?>
					</a>

					<a
						href="<?php echo esc_url( home_url( '/' ) ); ?>"
						class="h-12 px-7 rounded-full border border-line text-sm grid place-items-center hover:bg-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink hidden"
						rel="noopener"
						target="_blank"
						data-rich-bytes-viewer-repo
					></a>
				</div>
			</div>

			<div
				class="aspect-[4/3] rounded-xl bg-paper border border-line grid place-items-center bg-cover bg-center text-xs text-zinc-600 font-mono"
				data-rich-bytes-viewer-shot
			></div>
		</div>
	</div>
</dialog>
