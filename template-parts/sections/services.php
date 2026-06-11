<?php
/**
 * Services section.
 *
 * @package Hexabike
 */

$items = hexabike_repeater( 'services_items' );
?>
<section id="services">
	<div class="services-top">
		<div>
			<div class="tag"><?php echo esc_html( hexabike_field( 'services_tag', 'Serwis Rowerowy' ) ); ?></div>
			<h2 class="section-title" style="margin-top:.6rem"><?php hexabike_section_title( hexabike_field( 'services_title', 'Co<br>Robimy' ) ); ?></h2>
		</div>
		<p class="services-desc"><?php echo esc_html( hexabike_field( 'services_desc', 'Od szybkiej naprawy dętki po generalny przegląd — obsługujemy wszystkie marki i typy rowerów, w tym e-bike.' ) ); ?></p>
	</div>

	<div class="services-grid">
		<?php foreach ( $items as $item ) : ?>
			<div class="service-card">
				<span class="service-icon"><?php echo esc_html( hexabike_row( $item, 'icon' ) ); ?></span>
				<h3><?php echo esc_html( hexabike_row( $item, 'title' ) ); ?></h3>
				<p><?php echo esc_html( hexabike_row( $item, 'text' ) ); ?></p>
				<div class="service-price"><?php echo esc_html( hexabike_row( $item, 'price' ) ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
