<?php
/**
 * Front page — one-page landing.
 *
 * @package Hexabike
 */

get_header();

get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/services' );
get_template_part( 'template-parts/sections/locations' );
get_template_part( 'template-parts/sections/about' );
get_template_part( 'template-parts/sections/ski' );
get_template_part( 'template-parts/sections/storage' );
get_template_part( 'template-parts/sections/pricelist' );
get_template_part( 'template-parts/sections/contact' );

get_footer();
