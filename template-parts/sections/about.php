<?php
/**
 * About section.
 *
 * @package Hexabike
 */

$about_image = hexabike_field( 'about_image' );
$paragraphs  = hexabike_repeater( 'about_paragraphs' );
$list        = hexabike_repeater( 'about_list' );
?>
<section id="about">
	<div class="about-grid">
		<div class="about-visual">
			<div class="about-photo">
				<?php hexabike_image( $about_image, 'assets/img/logo.png', '' ); ?>
			</div>
			<div class="about-badge">
				<span class="num"><?php echo esc_html( hexabike_field( 'about_badge_num', '8+' ) ); ?></span>
				<span class="lbl"><?php echo wp_kses( hexabike_field( 'about_badge_label', 'Lat na<br>rynku' ), array( 'br' => array() ) ); ?></span>
			</div>
		</div>
		<div class="about-content">
			<div class="tag"><?php echo esc_html( hexabike_field( 'about_tag', 'Kim Jesteśmy' ) ); ?></div>
			<h2 class="section-title"><?php hexabike_section_title( hexabike_field( 'about_title', 'Dla Rowerzystów,<br>Przez Rowerzystów' ) ); ?></h2>
			<?php foreach ( $paragraphs as $para ) : ?>
				<p class="about-text"><?php echo esc_html( hexabike_row( $para, 'text' ) ); ?></p>
			<?php endforeach; ?>
			<ul class="about-list">
				<?php foreach ( $list as $item ) : ?>
					<li><?php echo esc_html( hexabike_row( $item, 'item' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
