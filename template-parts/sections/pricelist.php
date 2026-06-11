<?php
/**
 * Pricelist section.
 *
 * @package Hexabike
 */

$categories = hexabike_repeater( 'pricelist_categories' );
?>
<section id="pricelist">
	<div class="tag"><?php echo esc_html( hexabike_field( 'pricelist_tag', 'Cennik' ) ); ?></div>
	<h2 class="section-title"><?php echo esc_html( hexabike_field( 'pricelist_title', 'Cennik Usług' ) ); ?></h2>
	<p class="pricelist-intro"><?php echo esc_html( hexabike_field( 'pricelist_intro', 'Pełen cennik usług serwisowych. Ceny nie zawierają kosztów części. Przed wykonaniem usługi informujemy o orientacyjnym koszcie.' ) ); ?></p>

	<div class="price-categories">
		<?php foreach ( $categories as $cat ) : ?>
			<?php $items = is_array( $cat['items'] ?? null ) ? $cat['items'] : array(); ?>
			<div class="price-category">
				<div class="price-category-header"><?php echo esc_html( hexabike_row( $cat, 'category_name' ) ); ?></div>
				<div class="price-category-items">
					<?php foreach ( $items as $item ) : ?>
						<div class="price-item">
							<span class="price-item-name"><?php echo esc_html( hexabike_row( $item, 'item_name' ) ); ?></span>
							<span class="price-item-price"><?php echo esc_html( hexabike_row( $item, 'item_price' ) ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<p class="pricelist-note"><?php echo esc_html( hexabike_field( 'pricelist_note', 'Usługi nieujęte w cenniku wyceniane są według stawki roboczogodziny mechanika (270 zł/h). Koszty części użytych podczas naprawy nie są uwzględnione w cenach powyżej. Ceny mają charakter informacyjny i nie stanowią oferty handlowej w rozumieniu Art. 66 §1 KC.' ) ); ?></p>
</section>
