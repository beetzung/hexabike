<?php
/**
 * Hexabike theme functions.
 *
 * @package Hexabike
 */

defined( 'ABSPATH' ) || exit;

define( 'HEXABIKE_VERSION', '1.0.2' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/acf-defaults.php';

/**
 * Theme setup.
 */
function hexabike_setup() {
	load_theme_textdomain( 'hexabike', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu główne', 'hexabike' ),
			'footer'  => __( 'Menu stopki', 'hexabike' ),
		)
	);
}
add_action( 'after_setup_theme', 'hexabike_setup' );

/**
 * Enqueue styles and scripts.
 */
function hexabike_enqueue_assets() {
	$theme_uri  = get_template_directory_uri();
	$theme_path = get_template_directory();

	wp_enqueue_style(
		'hexabike-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	$css_file = $theme_path . '/assets/css/main.css';
	wp_enqueue_style(
		'hexabike-main',
		$theme_uri . '/assets/css/main.css',
		array( 'hexabike-fonts' ),
		file_exists( $css_file ) ? (string) filemtime( $css_file ) : HEXABIKE_VERSION
	);

	$js_file = $theme_path . '/assets/js/main.js';
	wp_enqueue_script(
		'hexabike-main',
		$theme_uri . '/assets/js/main.js',
		array(),
		file_exists( $js_file ) ? (string) filemtime( $js_file ) : HEXABIKE_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'hexabike_enqueue_assets' );

/**
 * ACF JSON save/load paths.
 */
function hexabike_acf_json_save_path( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'hexabike_acf_json_save_path' );

function hexabike_acf_json_load_paths( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'hexabike_acf_json_load_paths' );

/**
 * Fallback nav when no menu assigned.
 */
function hexabike_fallback_nav( $location = 'primary' ) {
	$items = array(
		'primary' => array(
			array( '#services', __( 'Serwis rowerowy', 'hexabike' ) ),
			array( '#ski', __( 'Serwis narciarski', 'hexabike' ) ),
			array( '#storage', __( 'Przechowalnia', 'hexabike' ) ),
			array( '#pricelist', __( 'Cennik', 'hexabike' ) ),
			array( '#contact', __( 'Kontakt', 'hexabike' ) ),
			array( '#locations', __( 'Nasze lokalizacje', 'hexabike' ), 'cta' ),
		),
		'footer'  => array(
			array( '#services', __( 'Serwis rowerowy', 'hexabike' ) ),
			array( '#ski', __( 'Serwis narciarski', 'hexabike' ) ),
			array( '#storage', __( 'Przechowalnia', 'hexabike' ) ),
			array( '#pricelist', __( 'Cennik', 'hexabike' ) ),
			array( '#contact', __( 'Kontakt', 'hexabike' ) ),
		),
	);

	if ( ! isset( $items[ $location ] ) ) {
		return;
	}

	$tag = $location === 'footer' ? 'nav' : 'ul';
	$class = $location === 'primary' ? 'nav-links' : 'footer-links';
	$id = $location === 'primary' ? ' id="navLinks"' : '';

	if ( $location === 'primary' ) {
		echo '<ul class="nav-links" id="navLinks">';
	} else {
		echo '<nav class="footer-links">';
	}

	foreach ( $items[ $location ] as $item ) {
		$cta = isset( $item[2] ) && $item[2] === 'cta' ? ' class="cta"' : '';
		if ( $location === 'primary' ) {
			printf( '<li><a href="%s"%s>%s</a></li>', esc_attr( $item[0] ), $cta, esc_html( $item[1] ) );
		} else {
			printf( '<a href="%s">%s</a>', esc_attr( $item[0] ), esc_html( $item[1] ) );
		}
	}

	echo $location === 'primary' ? '</ul>' : '</nav>';
}
