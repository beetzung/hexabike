<?php
/**
 * Hero section.
 *
 * @package Hexabike
 */

$headline      = hexabike_field( 'hero_headline', 'Jeździj<em>Lepiej.</em>Jedź Dalej.' );
$btn_primary   = hexabike_field( 'hero_btn_primary', array( 'url' => '#locations', 'title' => 'Nasze lokalizacje' ) );
$btn_secondary = hexabike_field( 'hero_btn_secondary', array( 'url' => '#services', 'title' => 'Nasze usługi' ) );
$stats         = hexabike_repeater(
	'hero_stats',
	array(
		array( 'stat_num' => '3', 'stat_label' => 'Warsztaty w Warszawie' ),
		array( 'stat_num' => '8+', 'stat_label' => 'Lat doświadczenia' ),
		array( 'stat_num' => '10K+', 'stat_label' => 'Naprawionych rowerów' ),
		array( 'stat_num' => 'mobilny', 'stat_label' => 'Dojeżdżamy do Ciebie' ),
	)
);
?>
<section id="hero">
	<div class="hero-chain-bg"></div>
	<div class="hero-gradient-stripe"></div>

	<div class="hero-inner">
		<div class="hero-eyebrow"><?php echo esc_html( hexabike_field( 'hero_eyebrow', 'Serwis Rowerowy & Narciarski · Warszawa' ) ); ?></div>
		<h1 class="hero-headline"><?php echo wp_kses( $headline, array( 'em' => array(), 'br' => array() ) ); ?></h1>
		<p class="hero-sub"><?php echo esc_html( hexabike_field( 'hero_sub', 'Profesjonalny serwis rowerowy i narciarski w Warszawie. Trzy warsztaty, serwis mobilny i przechowalnia — wszystko czego potrzebuje Twój sprzęt.' ) ); ?></p>
		<div class="hero-actions">
			<?php hexabike_link( $btn_primary, 'btn-primary', 'Nasze lokalizacje' ); ?>
			<?php hexabike_link( $btn_secondary, 'btn-ghost', 'Nasze usługi' ); ?>
		</div>
	</div>

	<div class="hero-stats">
		<?php foreach ( $stats as $stat ) : ?>
			<div class="stat-item">
				<div class="stat-num"><?php echo esc_html( hexabike_row( $stat, 'stat_num' ) ); ?></div>
				<div class="stat-label"><?php echo esc_html( hexabike_row( $stat, 'stat_label' ) ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
