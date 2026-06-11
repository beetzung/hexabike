<?php
/**
 * Contact section.
 *
 * @package Hexabike
 */

$map_embed = hexabike_field( 'contact_map_embed', '' );
$blocks    = hexabike_repeater( 'contact_blocks' );
?>
<section id="contact">
	<div class="tag"><?php echo esc_html( hexabike_field( 'contact_tag', 'Kontakt' ) ); ?></div>
	<h2 class="section-title"><?php echo esc_html( hexabike_field( 'contact_title', 'Napisz do Nas' ) ); ?></h2>

	<div class="contact-grid">
		<div class="contact-details">
			<?php foreach ( $blocks as $block ) : ?>
				<div class="contact-block">
					<h4><?php echo esc_html( hexabike_row( $block, 'heading' ) ); ?></h4>
					<?php echo wp_kses_post( hexabike_row( $block, 'content' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="map-area">
			<?php if ( $map_embed ) : ?>
				<?php hexabike_map_embed( $map_embed ); ?>
			<?php else : ?>
				<span class="map-icon">🗺️</span>
				<p><?php esc_html_e( 'Zastąp ten blok embedem Google Maps w polu ACF „Mapa (iframe)”.', 'hexabike' ); ?></p>
				<code>&lt;iframe src="…your-map-url…"&gt;&lt;/iframe&gt;</code>
			<?php endif; ?>
		</div>
	</div>
</section>
