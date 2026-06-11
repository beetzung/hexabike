<?php
/**
 * Default ACF field values (seed on first run).
 *
 * @package Hexabike
 */

defined( 'ABSPATH' ) || exit;

define( 'HEXABIKE_CONTENT_REVISION', 3 );

/**
 * Default content matching legacy/index.html.
 */
function hexabike_default_field_values() {
	return array(
		'hero_eyebrow'       => 'Serwis Rowerowy & Narciarski · Warszawa',
		'hero_headline'      => 'Jeździj<em>Lepiej.</em>Jedź Dalej.',
		'hero_sub'           => 'Profesjonalny serwis rowerowy i narciarski w Warszawie. Trzy warsztaty, serwis mobilny i przechowalnia — wszystko czego potrzebuje Twój sprzęt.',
		'hero_btn_primary'   => array( 'url' => '#locations', 'title' => 'Nasze lokalizacje', 'target' => '' ),
		'hero_btn_secondary' => array( 'url' => '#services', 'title' => 'Nasze usługi', 'target' => '' ),
		'hero_stats'         => array(
			array( 'stat_num' => '3', 'stat_label' => 'Warsztaty w Warszawie' ),
			array( 'stat_num' => '8+', 'stat_label' => 'Lat doświadczenia' ),
			array( 'stat_num' => '10K+', 'stat_label' => 'Naprawionych rowerów' ),
			array( 'stat_num' => 'mobilny', 'stat_label' => 'Dojeżdżamy do Ciebie' ),
		),
		'services_tag'       => 'Serwis Rowerowy',
		'services_title'     => 'Co<br>Robimy',
		'services_desc'      => 'Od szybkiej naprawy dętki po generalny przegląd — obsługujemy wszystkie marki i typy rowerów, w tym e-bike.',
		'services_items'     => array(
			array( 'icon' => '🔧', 'title' => 'Przegląd Podstawowy', 'text' => 'Regulacja hamulców i przerzutek, smarowanie, kontrola ciśnienia w oponach i wszystkich połączeń śrubowych.', 'price' => 'od 199 zł' ),
			array( 'icon' => '⚙️', 'title' => 'Przegląd Rozszerzony', 'text' => 'Pełny zakres podstawowego + kasowanie luzów, centrowanie kół i wymiana wszystkich linek.', 'price' => 'od 349 zł' ),
			array( 'icon' => '🛠️', 'title' => 'Przegląd Generalny', 'text' => 'Kompleksowy serwis: piasta, stery, suport, centrowanie kół, wymiana linek, przelanie hamulców, prostowanie tarcz.', 'price' => 'od 799 zł' ),
			array( 'icon' => '🛞', 'title' => 'Naprawa Dętki / Opony', 'text' => 'Wymiana dętki lub opony przedniej i tylnej. Montaż opon tubeless. Szybko, na miejscu.', 'price' => 'od 35 zł' ),
			array( 'icon' => '🔩', 'title' => 'Hamulce & Przerzutki', 'text' => 'Precyzyjna regulacja, wymiana klocków, odpowietrzanie układów hydraulicznych. Wszystkie systemy: Shimano, SRAM, Magura.', 'price' => 'od 40 zł' ),
			array( 'icon' => '🚲', 'title' => 'Custom Build & Złożenie', 'text' => 'Składamy nowe rowery z kartonu, budujemy rowery na zamówienie — szosowe, MTB, gravel, miejskie, e-bike.', 'price' => 'od 250 zł' ),
		),
		'locations_tag'      => 'Gdzie Nas Znajdziesz',
		'locations_title'    => 'Nasze<br>Lokalizacje',
		'locations_items'    => array(
			array(
				'badge'           => 'Wilanów',
				'title'           => 'Hexabike Wilanów',
				'address'         => "Zdrowa 8\nWarszawa",
				'address_link'    => array(
					'url'    => 'https://share.google/YA31ev3v75bWa70aD',
					'title'  => 'Zdrowa 8, Warszawa',
					'target' => '_blank',
				),
				'phone'           => array( 'url' => 'tel:+48607528739', 'title' => '+48 607 528 739', 'target' => '' ),
				'is_mobile'       => false,
				'hours_heading'   => 'Godziny otwarcia',
				'hours'           => array(
					array( 'day' => 'Pon – Pt', 'hours' => '9:00–10:00 / 19:30–21:00' ),
					array( 'day' => 'Sobota', 'hours' => '—' ),
					array( 'day' => 'Niedziela', 'hours' => '—' ),
				),
			),
			array(
				'badge'         => 'Ursynów · Kabaty',
				'title'         => 'Hexabike Kabaty',
				'address'       => "Wąwozowa 2/1f\nWarszawa",
				'address_link'  => array(
					'url'    => 'https://share.google/iQAYfQPx8QEYOzAqP',
					'title'  => 'Wąwozowa 2/1f, Warszawa',
					'target' => '_blank',
				),
				'phone'         => array( 'url' => 'tel:+48221263583', 'title' => '+48 221 263 583', 'target' => '' ),
				'is_mobile'     => false,
				'hours_heading' => 'Godziny otwarcia',
				'hours'         => array(
					array( 'day' => 'Pon – Pt', 'hours' => '11:00–19:00' ),
					array( 'day' => 'Sobota', 'hours' => '10:00–15:00' ),
					array( 'day' => 'Niedziela', 'hours' => 'Nieczynne' ),
				),
			),
			array(
				'badge'         => 'Ursynów · Stokłosy',
				'title'         => 'Hexabike Stokłosy',
				'address'       => "Pasaż Ursynowski 3\nlokal U17, Warszawa",
				'address_link'  => array(
					'url'    => 'https://share.google/L6hKnGrhA0koPLLL0',
					'title'  => 'Pasaż Ursynowski 3, Warszawa',
					'target' => '_blank',
				),
				'phone'         => array( 'url' => 'tel:+48607528739', 'title' => '+48 607 528 739', 'target' => '' ),
				'is_mobile'     => false,
				'hours_heading' => 'Godziny otwarcia',
				'hours'         => array(
					array( 'day' => 'Pon – Pt', 'hours' => '11:00–19:00' ),
					array( 'day' => 'Sobota', 'hours' => '10:00–15:00' ),
					array( 'day' => 'Niedziela', 'hours' => 'Nieczynne' ),
				),
			),
			array(
				'badge'            => 'Cała Warszawa',
				'title'            => 'Serwis Mobilny',
				'phone'            => array( 'url' => 'tel:+48607528739', 'title' => '+48 607 528 739', 'target' => '' ),
				'email'            => 'contact@hexabike.pl',
				'is_mobile'        => true,
				'coverage_heading' => 'Obszar obsługi',
				'mobile_coverage'  => 'Dojeżdżamy do domu, biura lub szkoły na terenie całej Warszawy. Pełen zakres usług serwisowych bez konieczności transportu roweru i sprzętu zimowego.',
			),
		),
		'about_tag'          => 'Kim Jesteśmy',
		'about_title'        => 'Dla Rowerzystów,<br>Przez Rowerzystów',
		'about_badge_num'    => '8+',
		'about_badge_label'  => 'Lat na<br>rynku',
		'about_paragraphs'   => array(
			array( 'text' => 'Hexabike powstało z jednego prostego powodu: każdy rower zasługuje na dobrych mechaników. Zaczęliśmy jako jednoosobowy warsztat i urośliśmy do miejsca, do którego wracają sezonowi rowerzyści z całej Warszawy.' ),
			array( 'text' => 'Czy przyjedziesz na stalowym turystycznym, czy na full-suspension trailowym — dostaniesz taką samą opiekę. Uczciwie, fachowo, bez wciskania zbędnych usług.' ),
		),
		'about_list'         => array(
			array( 'item' => 'Profesjonalni mechanicy' ),
			array( 'item' => 'Obsługujemy wszystkie rowery' ),
			array( 'item' => 'Serwis mobilny na terenie całej Warszawy' ),
		),
		'ski_tag'            => 'Serwis Narciarski',
		'ski_title'          => 'Narty &<br>Snowboard',
		'ski_intro'          => 'Poza sezonem rowerowym zajmujemy się sprzętem narciarskim. Serwisujemy narty i deski snowboardowe wszystkich marek — od ostrzenia krawędzi po pełen przegląd wiązań.',
		'ski_cards'          => array(
			array( 'icon' => '⛷️', 'title' => 'Serwis Nart', 'text' => 'Smarowanie, ostrzenie krawędzi, naprawy struktury ślizgu. Przygotowanie na sezon i bieżące naprawy w sezonie.', 'price' => 'Wycena indywidualna' ),
			array( 'icon' => '🏂', 'title' => 'Serwis Snowboardu', 'text' => 'Kompletny serwis desek snowboardowych: ślizg, krawędzie, smarowanie. Przygotowanie przed wyjazdem w góry.', 'price' => 'Wycena indywidualna' ),
			array( 'icon' => '🎿', 'title' => 'Regulacja Wiązań', 'text' => 'Montaż, regulacja i kontrola wiązań narciarskich zgodna z normami DIN. Wszystkie systemy i marki.', 'price' => 'Wycena indywidualna' ),
		),
		'storage_tag'              => 'Przechowalnia',
		'storage_title'            => 'Zostaw Sprzęt<br>U Nas',
		'storage_paragraphs'       => array(
			array( 'text' => 'Brakuje miejsca w domu? Oddaj rower lub narty pod naszą opiekę. Bezpieczna, ubezpieczona przechowalnia z opcją serwisu przed odbiorem.' ),
			array( 'text' => 'Idealne rozwiązanie na zimę dla rowerów i na lato dla sprzętu narciarskiego.' ),
		),
		'storage_features'         => array(
			array( 'item' => 'Przechowywanie rowerów' ),
			array( 'item' => 'Przechowywanie nart i desek' ),
			array( 'item' => 'Serwis przed wydaniem' ),
			array( 'item' => 'Elastyczne terminy' ),
		),
		'storage_prices_heading'   => 'Cennik Przechowalni',
		'storage_prices'           => array(
			array( 'name' => 'Magazynowanie roweru', 'price' => 'XI – IV' ),
			array( 'name' => 'Magazynowanie nart', 'price' => 'V – X' ),
		),
		'storage_cta'              => array( 'url' => '#contact', 'title' => 'Zapytaj o dostępność', 'target' => '' ),
		'pricelist_tag'            => 'Cennik',
		'pricelist_title'          => 'Cennik Usług',
		'pricelist_intro'          => 'Pełen cennik usług serwisowych. Ceny nie zawierają kosztów części. Przed wykonaniem usługi informujemy o orientacyjnym koszcie.',
		'pricelist_note'           => 'Usługi nieujęte w cenniku wyceniane są według stawki roboczogodziny mechanika (270 zł/h). Koszty części użytych podczas naprawy nie są uwzględnione w cenach powyżej. Ceny mają charakter informacyjny i nie stanowią oferty handlowej w rozumieniu Art. 66 §1 KC.',
		'pricelist_categories'     => hexabike_default_pricelist_categories(),
		'contact_tag'              => 'Kontakt',
		'contact_title'            => 'Napisz do Nas',
		'contact_blocks'           => array(
			array(
				'heading' => 'E-mail',
				'content' => '<p><a href="mailto:contact@hexabike.pl">kontakt</a></p>',
			),
			array(
				'heading' => 'Lokalizacje',
				'content' => '<p>Wilanów — Zdrowa 8 · <a href="tel:+48607528739">+48 607 528 739</a><br>Kabaty — Wąwozowa 2/1f · <a href="tel:+48221263583">+48 221 263 583</a><br>Stokłosy — Pasaż Ursynowski 3, U17 · <a href="tel:+48607528739">+48 607 528 739</a></p>',
			),
			array(
				'heading' => 'Godziny (Kabaty & Stokłosy)',
				'content' => '<p>Pon–Pt: 11:00–19:00<br>Sobota: 10:00–15:00<br>Niedziela: nieczynne</p>',
			),
		),
		'contact_map_embed'        => '',
		'footer_copyright'         => '© 2026 Hexabike. Wszelkie prawa zastrzeżone.',
	);
}

/**
 * Pricelist categories default data.
 */
function hexabike_default_pricelist_categories() {
	return array(
		array(
			'category_name' => 'Przeglądy',
			'items'         => array(
				array( 'item_name' => 'Przegląd podstawowy', 'item_price' => '199 zł' ),
				array( 'item_name' => 'Przegląd rozszerzony', 'item_price' => '349 zł' ),
				array( 'item_name' => 'Przegląd generalny', 'item_price' => '799 zł' ),
				array( 'item_name' => 'Złożenie roweru z kartonu', 'item_price' => '250 zł' ),
				array( 'item_name' => 'Przegląd gwarancyjny', 'item_price' => '250 zł' ),
			),
		),
		array(
			'category_name' => 'Przerzutki',
			'items'         => array(
				array( 'item_name' => 'Regulacja przerzutki', 'item_price' => 'od 40 zł' ),
				array( 'item_name' => 'Wymiana i regulacja przerzutki', 'item_price' => 'od 50 zł' ),
				array( 'item_name' => 'Wymiana pancerza / linki', 'item_price' => '50 zł' ),
				array( 'item_name' => 'Regulacja przerzutki elektronicznej', 'item_price' => 'od 160 zł' ),
				array( 'item_name' => 'Wymiana manetki', 'item_price' => 'od 40 zł' ),
				array( 'item_name' => 'Piasta planetarna 3-bieg.', 'item_price' => '60 zł' ),
				array( 'item_name' => 'Piasta planetarna 5–8 bieg.', 'item_price' => '70 zł' ),
			),
		),
		array(
			'category_name' => 'Hamulce',
			'items'         => array(
				array( 'item_name' => 'Regulacja hamulca mechanicznego', 'item_price' => 'od 40 zł' ),
				array( 'item_name' => 'Wymiana klocków', 'item_price' => '40 zł' ),
				array( 'item_name' => 'Montaż hamulców hydr.', 'item_price' => '110 zł' ),
				array( 'item_name' => 'Odpowietrzenie Shimano / Tektro', 'item_price' => 'od 80 zł' ),
				array( 'item_name' => 'Odpowietrzenie Avid / Magura / SRAM', 'item_price' => 'od 110 zł' ),
				array( 'item_name' => 'Przelanie hamulca hydraulicznego', 'item_price' => '120 zł' ),
				array( 'item_name' => 'Prostowanie tarczy', 'item_price' => 'od 45 zł' ),
			),
		),
		array(
			'category_name' => 'Napęd',
			'items'         => array(
				array( 'item_name' => 'Wymiana suportu', 'item_price' => 'od 85 zł' ),
				array( 'item_name' => 'Wymiana suportu na prasie', 'item_price' => '220 zł' ),
				array( 'item_name' => 'Wymiana łańcucha', 'item_price' => '40 zł' ),
				array( 'item_name' => 'Wymiana kasety / wolnobiegu', 'item_price' => '70 zł' ),
				array( 'item_name' => 'Wymiana korby', 'item_price' => 'od 60 zł' ),
				array( 'item_name' => 'Wymiana pedałów', 'item_price' => '35 zł' ),
				array( 'item_name' => 'Czyszczenie i smarowanie napędu', 'item_price' => 'od 30 zł' ),
			),
		),
		array(
			'category_name' => 'Koła',
			'items'         => array(
				array( 'item_name' => 'Wymiana dętki / opony (przód/tył)', 'item_price' => '35 zł' ),
				array( 'item_name' => 'Montaż opony tubeless (za koło)', 'item_price' => 'od 100 zł' ),
				array( 'item_name' => 'Centrowanie koła', 'item_price' => 'od 55 zł' ),
				array( 'item_name' => 'Centrowanie koła e-bike', 'item_price' => 'od 80 zł' ),
				array( 'item_name' => 'Zaplecenie koła', 'item_price' => 'od 200 zł' ),
				array( 'item_name' => 'Konserwacja piasty (przód)', 'item_price' => '50 zł' ),
				array( 'item_name' => 'Konserwacja piasty (tył)', 'item_price' => '85 zł' ),
			),
		),
		array(
			'category_name' => 'Pozostałe',
			'items'         => array(
				array( 'item_name' => 'Serwis sterów', 'item_price' => 'od 45 zł' ),
				array( 'item_name' => 'Montaż owijki', 'item_price' => 'od 65 zł' ),
				array( 'item_name' => 'Montaż bagażnika', 'item_price' => 'od 85 zł' ),
				array( 'item_name' => 'Montaż błotników', 'item_price' => 'od 50 zł' ),
				array( 'item_name' => 'Montaż fotelika dziecięcego', 'item_price' => 'od 70 zł' ),
				array( 'item_name' => 'Mycie roweru', 'item_price' => 'od 60 zł' ),
				array( 'item_name' => 'Pakowanie roweru', 'item_price' => '180 zł' ),
			),
		),
	);
}

/**
 * Seed ACF fields on front page when empty.
 */
function hexabike_seed_acf_defaults() {
	if ( ! function_exists( 'update_field' ) || get_option( 'hexabike_acf_seeded' ) ) {
		return;
	}

	$page_id = hexabike_front_page_id();
	if ( ! $page_id ) {
		return;
	}

	if ( get_field( 'hero_eyebrow', $page_id ) ) {
		update_option( 'hexabike_acf_seeded', 1 );
		return;
	}

	foreach ( hexabike_default_field_values() as $key => $value ) {
		update_field( $key, $value, $page_id );
	}

	update_option( 'hexabike_acf_seeded', 1 );
}
add_action( 'acf/init', 'hexabike_seed_acf_defaults' );

/**
 * Re-apply default content when revision bumps (e.g. after syncing from main).
 */
function hexabike_maybe_apply_content_revision() {
	if ( ! function_exists( 'update_field' ) ) {
		return;
	}

	$stored = (int) get_option( 'hexabike_content_revision', 0 );
	if ( $stored >= HEXABIKE_CONTENT_REVISION ) {
		return;
	}

	$page_id = hexabike_front_page_id();
	if ( ! $page_id ) {
		return;
	}

	foreach ( hexabike_default_field_values() as $key => $value ) {
		update_field( $key, $value, $page_id );
	}

	update_option( 'hexabike_content_revision', HEXABIKE_CONTENT_REVISION );
}
add_action( 'acf/init', 'hexabike_maybe_apply_content_revision', 20 );

/**
 * Reset seed flag on theme switch so re-activation can re-seed empty pages.
 */
function hexabike_reset_seed_flag() {
	delete_option( 'hexabike_acf_seeded' );
}
add_action( 'after_switch_theme', 'hexabike_reset_seed_flag' );
