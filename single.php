<?php
/**
 * The single post template
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="max-w-content mx-auto px-6 md:px-10 py-10 md:py-16 grid md:grid-cols-12 gap-10">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="md:col-span-5">
			<?php get_template_part( 'template-parts/content-single' ); ?>
		</div>

		<div class="md:col-span-7">
			<div class="md:sticky md:top-sticky">
				<?php
				get_template_part( 'template-parts/embed-panel' );
				get_template_part( 'template-parts/post-nav' );
				?>
			</div>
		</div>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
