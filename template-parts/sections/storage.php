<?php
/**
 * Storage section.
 *
 * @package Hexabike
 */

$storage_cta = hexabike_field( 'storage_cta', array( 'url' => '#contact', 'title' => 'Zapytaj o dostępność' ) );
?>
<section id="storage">
	<div class="storage-grid">
		<div class="storage-content">
			<div class="tag"><?php echo esc_html( hexabike_field( 'storage_tag', 'Przechowalnia' ) ); ?></div>
			<h2 class="section-title"><?php hexabike_section_title( hexabike_field( 'storage_title', 'Zostaw Sprzęt<br>U Nas' ) ); ?></h2>
			<?php foreach ( hexabike_repeater( 'storage_paragraphs' ) as $para ) : ?>
				<p class="storage-text"><?php echo esc_html( hexabike_row( $para, 'text' ) ); ?></p>
			<?php endforeach; ?>
			<ul class="storage-features">
				<?php foreach ( hexabike_repeater( 'storage_features' ) as $feat ) : ?>
					<li><?php echo esc_html( hexabike_row( $feat, 'item' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="storage-price-box">
			<h3><?php echo esc_html( hexabike_field( 'storage_prices_heading', 'Cennik Przechowalni' ) ); ?></h3>
			<?php foreach ( hexabike_repeater( 'storage_prices' ) as $row ) : ?>
				<div class="price-row">
					<span class="service-name"><?php echo esc_html( hexabike_row( $row, 'name' ) ); ?></span>
					<span class="price-val"><?php echo esc_html( hexabike_row( $row, 'price' ) ); ?></span>
				</div>
			<?php endforeach; ?>
			<div class="storage-cta">
				<?php
				if ( is_array( $storage_cta ) && ! empty( $storage_cta['url'] ) ) {
					printf(
						'<a href="%s" class="btn-primary" style="background:#fff;color:var(--orange);">%s</a>',
						esc_url( $storage_cta['url'] ),
						esc_html( $storage_cta['title'] ?? 'Zapytaj o dostępność' )
					);
				} else {
					hexabike_link( $storage_cta, 'btn-primary', 'Zapytaj o dostępność' );
				}
				?>
			</div>
		</div>
	</div>
</section>
