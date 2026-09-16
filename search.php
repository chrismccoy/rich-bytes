<?php
/**
 * The search results template.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$rich_bytes_range  = rich_bytes_query_range();
$rich_bytes_offset = max( 0, $rich_bytes_range['first'] - 1 );
?>

<main id="primary">
	<?php
	get_template_part(
		'template-parts/archive-header',
		null,
		[
			'variant' => 'search',
		]
	);
	?>

	<?php if ( have_posts() ) : ?>
		<div class="border-t border-line bg-desk/60">
			<div class="max-w-content mx-auto px-6 md:px-10 py-12 md:py-20 grid md:grid-cols-12 gap-y-12 gap-x-8 items-start">
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part(
						'template-parts/content',
						get_post_type(),
						[
							'index'   => $wp_query->current_post,
							'number'  => $rich_bytes_offset + $wp_query->current_post + 1,
							'variant' => 'search',
							'found'   => true,
						]
					);
				endwhile;
				?>
			</div>
		</div>

		<?php get_template_part( 'template-parts/pagination' ); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>
</main>

<?php
get_template_part( 'template-parts/modal-viewer' );

get_footer();
