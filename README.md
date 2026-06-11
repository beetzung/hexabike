# Hexabike — motyw WordPress

Jednostronicowa witryna serwisu rowerowego Hexabike (Warszawa).

## Gałęzie

| Gałąź | Opis |
|-------|------|
| `main` | Statyczny landing (`legacy/index.html`) |
| `wp` | Motyw WordPress + ACF |
| **`wp-env`** | Jak `wp` + **lokalne Docker (WordPress)** |

## Lokalny start (gałąź `wp-env`)

```bash
git checkout wp-env
make setup
```

→ http://localhost:8080 — szczegóły w **[docs/LOCAL.md](docs/LOCAL.md)**

## Produkcja

Skopiuj repozytorium do `wp-content/themes/hexabike/`, zainstaluj ACF Pro, zsynchronizuj pola z `acf-json/`.  
Rejestr pól: **[docs/ACF-FIELDS.md](docs/ACF-FIELDS.md)**
