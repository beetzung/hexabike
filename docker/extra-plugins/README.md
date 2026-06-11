# Dodatkowe wtyczki (lokalnie)

Umieść tutaj rozpakowane wtyczki, których nie ma w repozytorium.

## ACF Pro (zalecane dla pełnego cennika)

1. Rozpakuj **Advanced Custom Fields PRO** do:

   ```
   docker/extra-plugins/advanced-custom-fields-pro/
   ```

   Struktura: `docker/extra-plugins/advanced-custom-fields-pro/acf.php`

2. Uruchom ponownie kontenery: `make restart`

3. W panelu WP: **Wtyczki** → aktywuj **Advanced Custom Fields PRO**

4. **ACF → Field Groups → Sync** — grupa z motywu `acf-json/`

Bez ACF Pro zainstaluje się darmowa wersja ACF (`advanced-custom-fields`) — cennik z zagnieżdżonym repeaterem nie będzie działał w pełni.
