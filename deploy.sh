#!/usr/bin/env bash
#
# Deploy mampir.my.id di VPS (tanpa Node.js / npm).
#
# Pemakaian (dari folder aplikasi):
#   ./deploy.sh            # tarik kode terbaru dari origin/main lalu deploy
#   ./deploy.sh --seed     # sama, plus jalankan seeder (HATI-HATI: pengaturan
#                          # situs & paket harga bawaan akan ditimpa nilai default)
#
# Variabel opsional:
#   BRANCH=main            # branch yang di-deploy
#   PHP_BIN=php            # path ke PHP 8.4
#   COMPOSER_BIN=composer  # path ke Composer
#
set -Eeuo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
BRANCH="${BRANCH:-main}"
PHP_BIN="${PHP_BIN:-php}"
COMPOSER_BIN="${COMPOSER_BIN:-composer}"
RUN_SEEDER=false

for arg in "$@"; do
    case "$arg" in
        --seed) RUN_SEEDER=true ;;
        -h|--help) sed -n '2,13p' "$0"; exit 0 ;;
        *) echo "Opsi tidak dikenal: $arg" >&2; exit 1 ;;
    esac
done

cd "$APP_DIR"

git_cmd() {
    git -c safe.directory="$APP_DIR" "$@"
}

artisan() {
    "$PHP_BIN" artisan "$@"
}

step() {
    printf '\n\033[1;33m==> %s\033[0m\n' "$1"
}

# --- Cek awal ---------------------------------------------------------------

step "Cek prasyarat"
command -v "$PHP_BIN" >/dev/null || { echo "PHP tidak ditemukan ($PHP_BIN)." >&2; exit 1; }
command -v "$COMPOSER_BIN" >/dev/null || { echo "Composer tidak ditemukan ($COMPOSER_BIN)." >&2; exit 1; }
"$PHP_BIN" -v | head -n 1

if [ -n "$(git_cmd status --porcelain --untracked-files=no)" ]; then
    echo "Ada perubahan lokal yang belum di-commit. Batalkan atau commit dulu:" >&2
    git_cmd status --short --untracked-files=no >&2
    exit 1
fi

# --- Mode maintenance (otomatis dibuka lagi kalau deploy gagal) -------------

APP_IS_DOWN=false
bring_app_up() {
    if [ "$APP_IS_DOWN" = true ]; then
        artisan up || true
    fi
}
trap 'echo; echo "Deploy GAGAL. Situs dibuka kembali." >&2; bring_app_up' ERR

if [ -f vendor/autoload.php ] && [ -f .env ]; then
    step "Aktifkan mode maintenance"
    artisan down --retry=15 || true
    APP_IS_DOWN=true
fi

# --- Kode ------------------------------------------------------------------

step "Tarik kode terbaru dari origin/$BRANCH"
git_cmd fetch origin "$BRANCH"
git_cmd checkout "$BRANCH"
git_cmd merge --ff-only "origin/$BRANCH"
git_cmd log --oneline -1

step "Install dependensi Composer (tanpa paket dev)"
"$COMPOSER_BIN" install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# --- Environment & database -------------------------------------------------

if [ ! -f .env ]; then
    step "Buat .env dari .env.example"
    cp .env.example .env
    echo "PENTING: sesuaikan APP_URL, APP_ENV=production, dan APP_DEBUG=false di .env"
fi

if ! grep -qE '^APP_KEY=.+' .env; then
    step "Buat APP_KEY"
    artisan key:generate --force
fi

DATABASE_IS_NEW=false
if [ ! -f database/database.sqlite ]; then
    step "Buat file database SQLite"
    touch database/database.sqlite
    DATABASE_IS_NEW=true
fi

step "Jalankan migrasi"
artisan migrate --force

if [ "$DATABASE_IS_NEW" = true ] || [ "$RUN_SEEDER" = true ]; then
    step "Jalankan seeder"
    artisan db:seed --force
fi

# --- Folder yang harus bisa ditulis -------------------------------------------

step "Siapkan folder upload & storage"
mkdir -p public/uploads/posts storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache public/uploads database || echo "Peringatan: sebagian izin folder tidak bisa diubah (cek pemilik file)." >&2

# --- Cache produksi -----------------------------------------------------------

step "Bangun ulang cache"
artisan optimize:clear
artisan config:cache
artisan route:cache
artisan view:cache

# --- Selesai -----------------------------------------------------------------

trap - ERR
step "Matikan mode maintenance"
artisan up
APP_IS_DOWN=false

printf '\n\033[1;32mDeploy selesai: %s\033[0m\n' "$(git_cmd log --oneline -1)"
