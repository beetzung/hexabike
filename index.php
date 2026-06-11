<?php
/**
 * Fallback template.
 *
 * @package Hexabike
 */

get_header();

if ( is_front_page() ) {
	get_template_part( 'template-parts/sections/hero' );
	get_template_part( 'template-parts/sections/services' );
	get_template_part( 'template-parts/sections/locations' );
	get_template_part( 'template-parts/sections/about' );
	get_template_part( 'template-parts/sections/ski' );
	get_template_part( 'template-parts/sections/storage' );
	get_template_part( 'template-parts/sections/pricelist' );
	get_template_part( 'template-parts/sections/contact' );
} else {
	?>
	<main style="padding:8rem 5% 4rem;max-width:720px;margin:0 auto;">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_title( '<h1>', '</h1>' );
				the_content();
			}
		}
		?>
	</main>
	<?php
}

get_footer();
