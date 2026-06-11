# Lokalne środowisko (Docker)

W gałęzi **`wp-env`** motyw Hexabike uruchamiasz lokalnie w WordPress przez Docker Compose.

## Wymagania

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (lub Docker Engine + Compose v2)
- ~2 GB wolnego miejsca na obrazy i wolumeny

## Szybki start

```bash
git checkout wp-env
cp .env.example .env    # opcjonalnie — setup utworzy .env sam
make setup
```

Po zakończeniu:

| | |
|---|---|
| **Witryna** | http://localhost:8080 |
| **Panel** | http://localhost:8080/wp-admin |
| **Login** | `admin` / `admin` (zmień w `.env`) |

Otwórz w przeglądarce: `make open`

## Komendy Make

| Komenda | Opis |
|---------|------|
| `make up` | Uruchom kontenery w tle |
| `make down` | Zatrzymaj kontenery |
| `make setup` | Pierwsza instalacja WP + motyw + ACF + strona główna |
| `make logs` | Logi WordPress |
| `make wp plugin list` | WP-CLI (dowolna komenda `wp`) |
| `make shell` | Shell w kontenerze WordPress |
| `make destroy` | Usuń kontenery **i dane** (czysta baza) |

## Jak to działa

- Katalog repozytorium jest montowany jako motyw:  
  `wp-content/themes/hexabike`
- Rdzeń WordPress i baza MySQL żyją w wolumenach Docker (`wp_data`, `db_data`)
- Zmiany w plikach PHP/CSS motywu są widoczne od razu po odświeżeniu

## ACF

1. Po `make setup` wejdź w **ACF → Field Groups → Sync** i zsynchronizuj grupę **Hexabike — Strona główna**
2. Edytuj **Strony → Strona główna** — pola ACF; przy pierwszym uruchomieniu seeder (`inc/acf-defaults.php`) uzupełni treść z `legacy/index.html`

### ACF Pro (pełny cennik)

Darmowa wersja ACF z repozytorium WP nie obsługuje zagnieżdżonego repeatera cennika.

Rozpakuj ACF Pro do:

```
docker/extra-plugins/advanced-custom-fields-pro/acf.php
```

Potem: `make restart` i `make setup` (lub aktywuj wtyczkę w panelu).

Szczegóły: [docker/extra-plugins/README.md](../docker/extra-plugins/README.md)

## Konfiguracja `.env`

| Zmienna | Domyślnie | Opis |
|---------|-----------|------|
| `WP_PORT` | `8080` | Port na hoście |
| `WP_URL` | `http://localhost:8080` | URL instalacji WP |
| `WP_ADMIN_USER` | `admin` | Login administratora |
| `WP_ADMIN_PASSWORD` | `admin` | Hasło |
| `WORDPRESS_DEBUG` | `1` | Tryb debug WP |

## Rozwiązywanie problemów

**Port zajęty** — zmień `WP_PORT` i `WP_URL` w `.env`, potem `make restart`.

**Pusta strona / brak stylów** — upewnij się, że aktywny jest motyw **Hexabike** i zsynchronizowano pola ACF.

**Od zera** — `make destroy` i ponownie `make setup`.

**Uprawnienia plików (Linux)** — jeśli WP-CLI zgłasza błędy zapisu, uruchom:  
`docker compose exec wordpress chown -R www-data:www-data /var/www/html`
