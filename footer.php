<?php
/**
 * Footer template.
 *
 * @package Hexabike
 */
?>
<footer>
	<a href="<?php echo esc_url( home_url( '/#hero' ) ); ?>" class="footer-logo">
		<?php
		$footer_logo = hexabike_field( 'footer_logo' );
		hexabike_image( $footer_logo, 'assets/img/logo_horizontal.png', 'Hexabike' );
		?>
	</a>
	<p><?php echo esc_html( hexabike_field( 'footer_copyright', '© ' . gmdate( 'Y' ) . ' Hexabike. Wszelkie prawa zastrzeżone.' ) ); ?></p>
	<?php
	if ( has_nav_menu( 'footer' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => 'nav',
				'container_class'=> 'footer-links',
				'menu_class'     => '',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
	} else {
		hexabike_fallback_nav( 'footer' );
	}
	?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
