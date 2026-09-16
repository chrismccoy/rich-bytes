<?php
/**
 * The static page template.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="max-w-content mx-auto px-6 md:px-10 py-12 md:py-20 grid md:grid-cols-12 gap-10">
	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content-page' );
	endwhile;
	?>
</main>

<?php
get_footer();
