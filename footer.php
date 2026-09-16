<?php
/**
 * The footer.
 */

defined( 'ABSPATH' ) || exit;

?>
<footer class="border-t border-line bg-paper">
	<div class="max-w-content mx-auto px-6 md:px-10 py-8 flex flex-wrap gap-4 justify-between items-center text-[11px]">
		<a
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			class="font-serif text-[20px] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
		>
			<?php bloginfo( 'name' ); ?>
		</a>
		<span class="text-zinc-600">
			<?php
			printf(
				esc_html__( '© %1$s %2$s', 'rich-bytes' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
