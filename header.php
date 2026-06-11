<?php
/**
 * Header template.
 *
 * @package Hexabike
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="site-nav">
	<a href="<?php echo esc_url( home_url( '/#hero' ) ); ?>" class="nav-logo">
		<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 100 115" aria-hidden="true">
			<polygon points="50,5 95,27.5 95,87.5 50,110 5,87.5 5,27.5" fill="#F38E32"/>
			<circle cx="35" cy="38" r="10" fill="none" stroke="white" stroke-width="7"/>
			<circle cx="35" cy="38" r="3" fill="white"/>
			<circle cx="65" cy="77" r="10" fill="none" stroke="white" stroke-width="7"/>
			<circle cx="65" cy="77" r="3" fill="white"/>
			<rect x="38" y="42" width="24" height="31" rx="5" fill="white" transform="rotate(-35 50 57.5)"/>
		</svg>
		<span class="nav-logo-wordmark">Hexabike</span>
	</a>
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-links',
				'menu_id'        => 'navLinks',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
	} else {
		hexabike_fallback_nav( 'primary' );
	}
	?>
	<button class="nav-hamburger" id="hamburger" type="button" aria-label="<?php esc_attr_e( 'Menu', 'hexabike' ); ?>">
		<span></span><span></span><span></span>
	</button>
</nav>
