#!/usr/bin/env bash
# Pierwsza konfiguracja lokalnego WordPress + motyw Hexabike.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

# Homebrew Docker / Colima (gdy brak Docker Desktop)
export PATH="/usr/local/bin:/opt/homebrew/bin:$PATH"
if [[ -z "${DOCKER_HOST:-}" && -S "${HOME}/.colima/default/docker.sock" ]]; then
  export DOCKER_HOST="unix://${HOME}/.colima/default/docker.sock"
fi
if ! command -v docker >/dev/null 2>&1; then
  echo "Błąd: nie znaleziono docker. Zainstaluj Docker Desktop lub: brew install colima docker docker-compose && colima start"
  exit 1
fi
if ! docker info >/dev/null 2>&1; then
  echo "Błąd: Docker nie działa. Uruchom: colima start   lub   otwórz Docker Desktop"
  exit 1
fi

if [[ ! -f .env ]]; then
  cp .env.example .env
  echo "Utworzono .env z .env.example"
fi

# shellcheck disable=SC1091
set -a && source .env && set +a

WP_PORT="${WP_PORT:-8080}"
WP_URL="${WP_URL:-http://localhost:${WP_PORT}}"

echo "==> Uruchamianie kontenerów..."
docker compose up -d

echo "==> Oczekiwanie na MySQL i WordPress..."
for i in $(seq 1 60); do
  if docker compose exec -T db mysqladmin ping -h localhost --silent 2>/dev/null; then
    break
  fi
  sleep 2
done

for i in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-config.php 2>/dev/null; then
    break
  fi
  sleep 2
done

sleep 3

link_extra_plugins() {
  docker compose exec -T wordpress bash -lc '
    shopt -s nullglob
    for d in /var/www/html/wp-content/plugins-extra/*/; do
      name=$(basename "$d")
      target="/var/www/html/wp-content/plugins/$name"
      if [[ ! -e "$target" ]]; then
        ln -sf "$d" "$target"
        echo "Podłączono wtyczkę: $name"
      fi
    done
  '
}

wp() {
  docker compose run --rm wpcli "$@"
}

link_extra_plugins

if wp core is-installed 2>/dev/null; then
  echo "WordPress jest już zainstalowany — aktualizuję motyw i wtyczki..."
else
  echo "==> Instalacja WordPress..."
  wp core install \
    --url="$WP_URL" \
    --title="${WP_TITLE:-Hexabike}" \
    --admin_user="${WP_ADMIN_USER:-admin}" \
    --admin_password="${WP_ADMIN_PASSWORD:-admin}" \
    --admin_email="${WP_ADMIN_EMAIL:-dev@hexabike.local}" \
    --skip-email
fi

echo "==> Wtyczki..."
if wp plugin is-installed advanced-custom-fields-pro 2>/dev/null; then
  wp plugin activate advanced-custom-fields-pro || true
elif wp plugin is-installed advanced-custom-fields 2>/dev/null; then
  wp plugin activate advanced-custom-fields || true
else
  wp plugin install advanced-custom-fields --activate
fi

echo "==> Motyw Hexabike..."
wp theme activate hexabike

echo "==> Strona główna..."
PAGE_ID=$(wp post list --post_type=page --name=strona-glowna --field=ID --format=ids 2>/dev/null || true)
if [[ -z "$PAGE_ID" ]]; then
  PAGE_ID=$(wp post create \
    --post_type=page \
    --post_title='Strona główna' \
    --post_name=strona-glowna \
    --post_status=publish \
    --porcelain)
fi

wp option update show_on_front page
wp option update page_on_front "$PAGE_ID"

echo "==> Permalinki..."
wp rewrite structure '/%postname%/' --hard

echo ""
echo "=============================================="
echo "  Gotowe!"
echo "  Witryna:  $WP_URL"
echo "  Panel:    $WP_URL/wp-admin"
echo "  Login:    ${WP_ADMIN_USER:-admin}"
echo "  Hasło:    ${WP_ADMIN_PASSWORD:-admin}"
echo ""
echo "  ACF: Wejdź w ACF → Field Groups → Sync"
echo "       (grupa „Hexabike — Strona główna”)"
echo "  Potem edytuj stronę główną — pola ACF"
echo "       wypełnią się automatycznie (seeder)."
echo "=============================================="
