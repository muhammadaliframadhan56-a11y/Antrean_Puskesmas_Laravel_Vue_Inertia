#!/usr/bin/env bash
# Membuat proyek Laravel baru + memasang kode Antrean Puskesmas (Linux/macOS/Git Bash)
set -e
NAME="${1:-antrean-puskesmas}"
HERE="$(cd "$(dirname "$0")" && pwd)"
cd "$HERE/.."

composer create-project laravel/laravel "$NAME"
cd "$NAME"

composer require inertiajs/inertia-laravel
npm install
npm install vue @inertiajs/vue3 @vitejs/plugin-vue
npm install -D tailwindcss @tailwindcss/vite

cp -R "$HERE/kode/." .
echo "APP_TIMEZONE=Asia/Jakarta" >> .env

php artisan migrate:fresh --seed --force
echo
echo "Selesai. Jalankan:  cd $NAME && composer run dev   (lalu buka http://localhost:8000)"
