<?php
/**
 * Theme helpers for ACF front page fields.
 *
 * @package Hexabike
 */

defined( 'ABSPATH' ) || exit;

/**
 * ID of the static front page (or current page in loop).
 */
function hexabike_front_page_id() {
	$id = (int) get_option( 'page_on_front' );
	if ( $id > 0 ) {
		return $id;
	}
	$queried = get_queried_object();
	if ( $queried instanceof WP_Post ) {
		return (int) $queried->ID;
	}
	return 0;
}

/**
 * Get ACF field for the front page.
 *
 * @param string $name Field name.
 * @param mixed  $default Fallback when empty.
 */
function hexabike_field( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, hexabike_front_page_id() );
	if ( $value === null || $value === false || $value === '' ) {
		return $default;
	}
	return $value;
}

/**
 * Repeater / group rows as array (reliable vs have_rows + get_sub_field on front page).
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback array.
 * @return array<int, array<string, mixed>>
 */
function hexabike_repeater( $name, $default = array() ) {
	if ( ! function_exists( 'get_field' ) ) {
		return is_array( $default ) ? $default : array();
	}
	$value = get_field( $name, hexabike_front_page_id() );
	if ( ! is_array( $value ) || $value === array() ) {
		return is_array( $default ) ? $default : array();
	}
	return $value;
}

/**
 * Single key from a repeater row with fallback.
 *
 * @param array<string, mixed> $row     Row from hexabike_repeater().
 * @param string               $key     Subfield key.
 * @param mixed                $default Fallback.
 */
function hexabike_row( $row, $key, $default = '' ) {
	if ( ! is_array( $row ) || ! array_key_exists( $key, $row ) ) {
		return $default;
	}
	$val = $row[ $key ];
	if ( $val === null || $val === false || $val === '' ) {
		return $default;
	}
	return $val;
}

/**
 * Render ACF link field as anchor.
 *
 * @param array|string $link Link array or URL string.
 * @param string       $class CSS classes.
 * @param string       $default_label Fallback label.
 */
function hexabike_link( $link, $class = 'btn-primary', $default_label = '' ) {
	if ( is_string( $link ) && $link !== '' ) {
		printf(
			'<a href="%s" class="%s">%s</a>',
			esc_url( $link ),
			esc_attr( $class ),
			esc_html( $default_label ?: $link )
		);
		return;
	}
	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return;
	}
	$target = ! empty( $link['target'] ) ? $link['target'] : '_self';
	printf(
		'<a href="%s" class="%s"%s>%s</a>',
		esc_url( $link['url'] ),
		esc_attr( $class ),
		$target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '',
		esc_html( $link['title'] ?? $default_label )
	);
}

/**
 * Section title with allowed <br>.
 *
 * @param string $html Title HTML.
 */
function hexabike_section_title( $html ) {
	echo wp_kses( $html, array( 'br' => array() ) );
}

/**
 * Theme asset URL.
 *
 * @param string $path Path relative to theme root, e.g. assets/img/logo.png.
 */
function hexabike_asset_url( $path ) {
	return esc_url( get_template_directory_uri() . '/' . ltrim( $path, '/' ) );
}

/**
 * ACF image or theme fallback.
 *
 * @param mixed  $image ACF image array/ID.
 * @param string $fallback Relative path under theme.
 * @param string $alt Alt text.
 */
function hexabike_image( $image, $fallback, $alt = '' ) {
	$url = '';
	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		$url = $image['url'];
		$alt = $alt ?: ( $image['alt'] ?? '' );
	} elseif ( is_numeric( $image ) ) {
		$url = wp_get_attachment_image_url( (int) $image, 'full' );
	}
	if ( ! $url ) {
		$url = get_template_directory_uri() . '/' . ltrim( $fallback, '/' );
	}
	printf(
		'<img src="%s" alt="%s" />',
		esc_url( $url ),
		esc_attr( $alt )
	);
}

/**
 * Allowed HTML for map iframe embed.
 *
 * @param string $html Raw embed HTML.
 */
function hexabike_map_embed( $html ) {
	if ( ! $html ) {
		return;
	}
	$allowed = array(
		'iframe' => array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'style'           => true,
			'frameborder'     => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'title'           => true,
		),
	);
	echo wp_kses( $html, $allowed );
}
