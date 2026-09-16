<?php
/**
 * The contact form panel.
 */

defined( 'ABSPATH' ) || exit;

$rich_bytes_status = rich_bytes_contact_fallback_status();
$rich_bytes_types  = rich_bytes_contact_project_types();
$rich_bytes_field  = 'h-12 px-4 rounded-full border border-line bg-paper text-sm focus:outline-none focus:border-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink';
$rich_bytes_label  = 'text-[11px] uppercase tracking-widest text-zinc-600';
?>
<div class="paper-shadow-lg bg-white rounded-panel border border-line overflow-hidden">
	<div class="h-11 flex items-center justify-between gap-3 px-4 border-b border-line bg-swatch-sky">
		<div class="flex gap-1.5" aria-hidden="true">
			<div class="w-3 h-3 rounded-full bg-mac-close"></div>
			<div class="w-3 h-3 rounded-full bg-mac-min"></div>
			<div class="w-3 h-3 rounded-full bg-mac-max"></div>
		</div>
		<span class="text-[11px] px-3 py-1 rounded-full bg-white border border-line truncate">
			<?php
			printf(
				esc_html__( '%s — form', 'rich-bytes' ),
				esc_html( rich_bytes_get_host( home_url( '/' ) ) )
			);
			?>
		</span>
		<span class="w-2 h-2 rounded-full bg-green-600 animate-pulse" aria-hidden="true"></span>
	</div>

	<form
		class="p-6 md:p-8 grid gap-5"
		method="post"
		action="<?php echo esc_url( get_permalink() ); ?>"
		data-rich-bytes-contact-form
	>
		<?php wp_nonce_field( 'rich_bytes_contact', 'rich_bytes_contact_nonce' ); ?>

		<div
			class="text-[13px] rounded-2xl px-4 py-3 border border-line bg-paper <?php echo esc_attr( ( '' === $rich_bytes_status ) ? 'hidden' : '' ); ?>"
			role="status"
			aria-live="polite"
			data-rich-bytes-contact-status
		>
			<?php if ( 'sent' === $rich_bytes_status ) : ?>
				<?php esc_html_e( 'Message sent. I reply within a day.', 'rich-bytes' ); ?>
			<?php elseif ( 'error' === $rich_bytes_status ) : ?>
				<?php esc_html_e( 'The message could not be sent. Please check the fields and try again.', 'rich-bytes' ); ?>
			<?php endif; ?>
		</div>

		<div class="grid md:grid-cols-2 gap-5">
			<label class="grid gap-2" for="rich-bytes-contact-name">
				<span class="<?php echo esc_attr( $rich_bytes_label ); ?>"><?php esc_html_e( 'Name', 'rich-bytes' ); ?></span>
				<input
					type="text"
					id="rich-bytes-contact-name"
					name="name"
					required
					aria-required="true"
					aria-describedby="rich-bytes-contact-name-error"
					placeholder="<?php esc_attr_e( 'Jane Doe', 'rich-bytes' ); ?>"
					class="<?php echo esc_attr( $rich_bytes_field ); ?>"
				/>
				<span class="text-[11px] text-vermillon hidden" id="rich-bytes-contact-name-error" data-rich-bytes-error="name"></span>
			</label>

			<label class="grid gap-2" for="rich-bytes-contact-email">
				<span class="<?php echo esc_attr( $rich_bytes_label ); ?>"><?php esc_html_e( 'Email', 'rich-bytes' ); ?></span>
				<input
					type="email"
					id="rich-bytes-contact-email"
					name="email"
					required
					aria-required="true"
					aria-describedby="rich-bytes-contact-email-error"
					placeholder="<?php esc_attr_e( 'jane@example.com', 'rich-bytes' ); ?>"
					class="<?php echo esc_attr( $rich_bytes_field ); ?>"
				/>
				<span class="text-[11px] text-vermillon hidden" id="rich-bytes-contact-email-error" data-rich-bytes-error="email"></span>
			</label>
		</div>

		<label class="grid gap-2" for="rich-bytes-contact-type">
			<span class="<?php echo esc_attr( $rich_bytes_label ); ?>"><?php esc_html_e( 'Project type', 'rich-bytes' ); ?></span>
			<select id="rich-bytes-contact-type" name="project_type" class="<?php echo esc_attr( $rich_bytes_field ); ?>">
				<?php foreach ( $rich_bytes_types as $rich_bytes_key => $rich_bytes_type_label ) : ?>
					<option value="<?php echo esc_attr( $rich_bytes_key ); ?>"><?php echo esc_html( $rich_bytes_type_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>

		<label class="grid gap-2" for="rich-bytes-contact-message">
			<span class="<?php echo esc_attr( $rich_bytes_label ); ?>"><?php esc_html_e( 'Message', 'rich-bytes' ); ?></span>
			<textarea
				id="rich-bytes-contact-message"
				name="message"
				rows="5"
				required
				aria-required="true"
				aria-describedby="rich-bytes-contact-message-error"
				placeholder="<?php esc_attr_e( 'Tell me about your idea…', 'rich-bytes' ); ?>"
				class="p-4 rounded-modal border border-line bg-paper text-sm focus:outline-none focus:border-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink resize-none"
			></textarea>
			<span class="text-[11px] text-vermillon hidden" id="rich-bytes-contact-message-error" data-rich-bytes-error="message"></span>
		</label>

		<label class="hidden" aria-hidden="true" for="rich-bytes-contact-website">
			<span><?php esc_html_e( 'Website', 'rich-bytes' ); ?></span>
			<input type="text" id="rich-bytes-contact-website" name="website" tabindex="-1" autocomplete="off" value="" />
		</label>

		<div class="flex flex-wrap items-center gap-3 pt-2">
			<button
				type="submit"
				class="h-12 px-8 rounded-full bg-vermillon text-ink text-sm hover:bg-ink hover:text-paper transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
				data-rich-bytes-contact-submit
			>
				<?php esc_html_e( 'Send Message →', 'rich-bytes' ); ?>
			</button>
			<span class="text-[11px] text-zinc-600"><?php esc_html_e( 'No newsletter. No tracking.', 'rich-bytes' ); ?></span>
		</div>
	</form>
</div>
