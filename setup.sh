#!/usr/bin/env bash
# Membuat project Laravel 13 baru lalu menimpa dengan kode Gantangan.
# Pakai: bash setup.sh nama-folder-tujuan
set -e
TARGET="${1:-gantangan-app}"
SRC="$(cd "$(dirname "$0")" && pwd)"

composer create-project laravel/laravel:^13.0 "$TARGET"
cp -R "$SRC/app" "$SRC/bootstrap" "$SRC/database" "$SRC/resources" "$SRC/routes" "$SRC/tests" "$TARGET/"
cp "$SRC/README.md" "$TARGET/README.md"

cd "$TARGET"
php artisan migrate:fresh --seed --no-interaction
echo "Selesai. Jalankan: cd $TARGET && php artisan serve"
