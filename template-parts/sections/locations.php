<?php
/**
 * Locations section.
 *
 * @package Hexabike
 */

$locations = hexabike_repeater( 'locations_items' );
?>
<section id="locations">
	<div class="tag"><?php echo esc_html( hexabike_field( 'locations_tag', 'Gdzie Nas Znajdziesz' ) ); ?></div>
	<h2 class="section-title"><?php hexabike_section_title( hexabike_field( 'locations_title', 'Nasze<br>Lokalizacje' ) ); ?></h2>

	<div class="locations-grid">
		<?php foreach ( $locations as $loc ) : ?>
			<?php
			$is_mobile    = ! empty( $loc['is_mobile'] );
			$card_class   = $is_mobile ? 'location-card mobile-card' : 'location-card';
			$phone        = hexabike_row( $loc, 'phone', array() );
			$address      = hexabike_row( $loc, 'address' );
			$address_link = hexabike_row( $loc, 'address_link', array() );
			$hours        = is_array( $loc['hours'] ?? null ) ? $loc['hours'] : array();
			?>
			<div class="<?php echo esc_attr( $card_class ); ?>">
				<span class="location-badge"><?php echo esc_html( hexabike_row( $loc, 'badge' ) ); ?></span>
				<h3><?php echo esc_html( hexabike_row( $loc, 'title' ) ); ?></h3>
				<?php if ( $address ) : ?>
					<div class="location-detail">
						<span class="icon">📍</span>
						<p>
							<?php if ( is_array( $address_link ) && ! empty( $address_link['url'] ) ) : ?>
								<a href="<?php echo esc_url( $address_link['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo nl2br( esc_html( $address ) ); ?></a>
							<?php else : ?>
								<?php echo nl2br( esc_html( $address ) ); ?>
							<?php endif; ?>
						</p>
					</div>
				<?php endif; ?>
				<?php if ( is_array( $phone ) && ! empty( $phone['url'] ) ) : ?>
					<div class="location-detail">
						<span class="icon">📞</span>
						<p><a href="<?php echo esc_url( $phone['url'] ); ?>"><?php echo esc_html( $phone['title'] ?? $phone['url'] ); ?></a></p>
					</div>
				<?php endif; ?>
				<?php if ( hexabike_row( $loc, 'email' ) ) : ?>
					<div class="location-detail">
						<span class="icon">✉️</span>
						<p><a href="mailto:<?php echo esc_attr( antispambot( hexabike_row( $loc, 'email' ) ) ); ?>"><?php echo esc_html( antispambot( hexabike_row( $loc, 'email' ) ) ); ?></a></p>
					</div>
				<?php endif; ?>
				<?php if ( $hours ) : ?>
					<div class="location-hours">
						<h4><?php echo esc_html( hexabike_row( $loc, 'hours_heading', 'Godziny otwarcia' ) ); ?></h4>
						<?php foreach ( $hours as $hour ) : ?>
							<div class="hours-row">
								<span><?php echo esc_html( hexabike_row( $hour, 'day' ) ); ?></span>
								<span><?php echo esc_html( hexabike_row( $hour, 'hours' ) ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $is_mobile && hexabike_row( $loc, 'mobile_coverage' ) ) : ?>
					<div class="mobile-coverage">
						<h4><?php echo esc_html( hexabike_row( $loc, 'coverage_heading', 'Obszar obsługi' ) ); ?></h4>
						<p><?php echo esc_html( hexabike_row( $loc, 'mobile_coverage' ) ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
