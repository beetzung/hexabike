<?php
/**
 * Ski service section.
 *
 * @package Hexabike
 */

$cards = hexabike_repeater( 'ski_cards' );
?>
<section id="ski">
	<div class="tag"><?php echo esc_html( hexabike_field( 'ski_tag', 'Serwis Narciarski' ) ); ?></div>
	<h2 class="section-title"><?php hexabike_section_title( hexabike_field( 'ski_title', 'Narty &<br>Snowboard' ) ); ?></h2>
	<p class="ski-intro"><?php echo esc_html( hexabike_field( 'ski_intro', 'Poza sezonem rowerowym zajmujemy się sprzętem narciarskim. Serwisujemy narty i deski snowboardowe wszystkich marek — od ostrzenia krawędzi po pełen przegląd wiązań.' ) ); ?></p>

	<div class="ski-grid">
		<?php foreach ( $cards as $card ) : ?>
			<div class="ski-card">
				<span class="service-icon"><?php echo esc_html( hexabike_row( $card, 'icon' ) ); ?></span>
				<h3><?php echo esc_html( hexabike_row( $card, 'title' ) ); ?></h3>
				<p><?php echo esc_html( hexabike_row( $card, 'text' ) ); ?></p>
				<div class="service-price"><?php echo esc_html( hexabike_row( $card, 'price' ) ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
