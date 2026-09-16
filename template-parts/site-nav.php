<?php
/**
 * The sticky navigation bar.
 */

defined( 'ABSPATH' ) || exit;

?>
<header class="border-b border-line sticky top-0 z-header bg-paper/90 backdrop-blur-xl">
	<div class="max-w-content mx-auto px-6 md:px-10 h-nav flex items-center justify-between gap-6">
		<div class="flex items-center gap-6">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					class="font-serif text-[26px] tracking-tight focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
					rel="home"
				>
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>

			<?php rich_bytes_primary_menu(); ?>
		</div>

		<div class="flex items-center gap-2 ml-auto">
			<div class="hidden md:block">
				<?php get_search_form(); ?>
			</div>

			<button
				type="button"
				class="lg:hidden w-11 h-11 rounded-full border border-line bg-white grid place-items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
				aria-expanded="false"
				aria-controls="rich-bytes-mobile-menu"
				data-rich-bytes-menu-toggle
			>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'rich-bytes' ); ?></span>
				<span aria-hidden="true" class="text-[15px]">☰</span>
			</button>
		</div>
	</div>

	<div
		id="rich-bytes-mobile-menu"
		class="rich-bytes-mobile-panel lg:hidden border-t border-line bg-paper px-6 py-5"
		data-rich-bytes-menu-panel
	>
		<?php rich_bytes_mobile_menu(); ?>

		<div class="mt-4 md:hidden">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>
