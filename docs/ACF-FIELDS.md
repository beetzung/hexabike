# Hexabike — pola ACF

Dokumentacja pól grupy **Hexabike — Strona główna** dla motywu WordPress.

## Wymagania

- WordPress 6.0+
- [Advanced Custom Fields PRO](https://www.advancedcustomfields.com/pro/) — **wymagane** dla zagnieżdżonego repeatera cennika (`pricelist_categories` → `items`)

## Import pól

### Sposób 1: Sync (zalecany)

1. Skopiuj folder motywu do `wp-content/themes/hexabike/`
2. Aktywuj motyw **Hexabike**
3. Zainstaluj i aktywuj **ACF Pro**
4. Przejdź do **ACF → Field Groups**
5. Kliknij **Sync available** przy grupie „Hexabike — Strona główna” (plik: `acf-json/group_hexabike_front.json`)

### Sposób 2: Import ręczny

1. **ACF → Tools → Import Field Groups**
2. Wybierz plik `acf-json/group_hexabike_front.json`
3. Import

### Ustawienia WordPress

1. **Ustawienia → Czytanie** → „Strona statyczna” → wybierz stronę główną (np. „Strona główna”)
2. Edytuj tę stronę — pojawią się zakładki pól ACF
3. Po pierwszej aktywacji motywu puste pola mogą zostać uzupełnione automatycznie (seeder w `inc/acf-defaults.php`). Aby ponowić seed: usuń opcję `hexabike_acf_seeded` z bazy lub przełącz motyw ponownie **przed** wypełnieniem pól ręcznie.

### Menu

**Wygląd → Menu** — przypisz menu do lokalizacji „Menu główne” i „Menu stopki”. Przykładowe linki (Custom Links):

| URL | Etykieta |
|-----|----------|
| `#services` | Serwis rowerowy |
| `#ski` | Serwis narciarski |
| `#storage` | Przechowalnia |
| `#pricelist` | Cennik |
| `#contact` | Kontakt |

Bez przypisanego menu motyw wyświetla domyślne linki.

---

## Grupa pól

| Właściwość | Wartość |
|------------|---------|
| **Klucz grupy** | `group_hexabike_front` |
| **Tytuł** | Hexabike — Strona główna |
| **Lokalizacja** | Typ strony = Strona główna (`front_page`) |

---

## Rejestr pól

### Hero

| Slug | Etykieta | Typ | Domyślnie (przykład) |
|------|----------|-----|----------------------|
| `hero_eyebrow` | Nadtytuł | text | Serwis Rowerowy & Narciarski · Warszawa |
| `hero_headline` | Nagłówek | textarea | Jeździj**Lepiej.**Jedź Dalej. (`<em>` dozwolone) |
| `hero_sub` | Podtytuł | textarea | Profesjonalny serwis rowerowy… |
| `hero_btn_primary` | Przycisk główny | link | #contact — Umów wizytę |
| `hero_btn_secondary` | Przycisk drugi | link | #services — Nasze usługi |
| `hero_stats` | Statystyki | repeater | |
| ↳ `stat_num` | Liczba / tekst | text | 3, 8+, 2K+, mobilny |
| ↳ `stat_label` | Etykieta | text | Warsztaty w Warszawie, … |

### Serwis rowerowy

| Slug | Etykieta | Typ |
|------|----------|-----|
| `services_tag` | Etykieta sekcji | text |
| `services_title` | Tytuł | textarea (`<br>`) |
| `services_desc` | Opis | textarea |
| `services_items` | Usługi | repeater |
| ↳ `icon` | Ikona (emoji) | text |
| ↳ `title` | Tytuł | text |
| ↳ `text` | Opis | textarea |
| ↳ `price` | Cena | text |

### Lokalizacje

| Slug | Etykieta | Typ |
|------|----------|-----|
| `locations_tag` | Etykieta sekcji | text |
| `locations_title` | Tytuł | textarea |
| `locations_items` | Lokalizacje | repeater |
| ↳ `badge` | Etykieta | text |
| ↳ `title` | Nazwa | text |
| ↳ `address` | Adres | textarea |
| ↳ `phone` | Telefon | link |
| ↳ `email` | E-mail | text |
| ↳ `is_mobile` | Serwis mobilny | true/false |
| ↳ `hours_heading` | Nagłówek godzin | text |
| ↳ `hours` | Godziny | repeater |
| ↳↳ `day` | Dzień | text |
| ↳↳ `hours` | Godziny | text |
| ↳ `coverage_heading` | Nagłówek obszaru | text |
| ↳ `mobile_coverage` | Obszar (mobilny) | textarea |

### O nas

| Slug | Etykieta | Typ |
|------|----------|-----|
| `about_image` | Zdjęcie | image |
| `about_badge_num` | Odznaka — liczba | text |
| `about_badge_label` | Odznaka — tekst | textarea |
| `about_tag` | Etykieta sekcji | text |
| `about_title` | Tytuł | textarea |
| `about_paragraphs` | Akapity | repeater → `text` |
| `about_list` | Lista | repeater → `item` |

### Serwis narciarski

| Slug | Etykieta | Typ |
|------|----------|-----|
| `ski_tag` | Etykieta sekcji | text |
| `ski_title` | Tytuł | textarea |
| `ski_intro` | Wprowadzenie | textarea |
| `ski_cards` | Karty | repeater → `icon`, `title`, `text`, `price` |

### Przechowalnia

| Slug | Etykieta | Typ |
|------|----------|-----|
| `storage_tag` | Etykieta sekcji | text |
| `storage_title` | Tytuł | textarea |
| `storage_paragraphs` | Akapity | repeater → `text` |
| `storage_features` | Cechy | repeater → `item` |
| `storage_prices_heading` | Nagłówek cennika | text |
| `storage_prices` | Ceny | repeater → `name`, `price` |
| `storage_cta` | Przycisk CTA | link |

### Cennik (ACF Pro)

| Slug | Etykieta | Typ |
|------|----------|-----|
| `pricelist_tag` | Etykieta sekcji | text |
| `pricelist_title` | Tytuł | text |
| `pricelist_intro` | Wprowadzenie | textarea |
| `pricelist_categories` | Kategorie | repeater |
| ↳ `category_name` | Kategoria | text |
| ↳ `items` | Pozycje | **nested repeater** |
| ↳↳ `item_name` | Usługa | text |
| ↳↳ `item_price` | Cena | text |
| `pricelist_note` | Nota prawna | textarea |

### Kontakt

| Slug | Etykieta | Typ |
|------|----------|-----|
| `contact_tag` | Etykieta sekcji | text |
| `contact_title` | Tytuł | text |
| `contact_blocks` | Bloki | repeater |
| ↳ `heading` | Nagłówek | text |
| ↳ `content` | Treść | wysiwyg |
| `contact_map_embed` | Mapa (iframe) | textarea |

### Stopka

| Slug | Etykieta | Typ |
|------|----------|-----|
| `footer_copyright` | Copyright | text |
| `footer_logo` | Logo stopki | image |

---

## Pliki motywu

| Plik | Opis |
|------|------|
| `acf-json/group_hexabike_front.json` | Eksport grupy pól (sync/import) |
| `inc/acf-defaults.php` | Domyślna treść + seeder przy pierwszym uruchomieniu |
| `inc/helpers.php` | `hexabike_field()`, `hexabike_link()`, itd. |
| `template-parts/sections/*.php` | Szablony sekcji |
| `legacy/index.html` | Oryginalny statyczny HTML (referencja) |

---

## Szablon PHP ↔ pole ACF

| Sekcja | Plik szablonu |
|--------|----------------|
| Hero | `template-parts/sections/hero.php` |
| Serwis rowerowy | `template-parts/sections/services.php` |
| Lokalizacje | `template-parts/sections/locations.php` |
| O nas | `template-parts/sections/about.php` |
| Serwis narciarski | `template-parts/sections/ski.php` |
| Przechowalnia | `template-parts/sections/storage.php` |
| Cennik | `template-parts/sections/pricelist.php` |
| Kontakt | `template-parts/sections/contact.php` |
