#!/usr/bin/env bash
# HobiPartner – tek komutla kurulum
# Kullanım: chmod +x setup.sh && ./setup.sh
# Docker/Sail: Önce sail up -d, sonra sail composer install && sail npm install && sail npm run build && sail artisan migrate --force && sail artisan db:seed --force
set -e
cd "$(dirname "$0")"

echo "==> HobiPartner kurulumu"

# .env yoksa .env.example'dan kopyala
if [ ! -f .env ]; then
    echo "==> .env oluşturuluyor..."
    cp .env.example .env
fi

# APP_KEY boşsa üret
if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    echo "==> APP_KEY üretiliyor..."
    php artisan key:generate
fi

# SQLite kullanılıyorsa veritabanı dosyasını oluştur
if grep -q '^DB_CONNECTION=sqlite' .env 2>/dev/null; then
    if [ ! -f database/database.sqlite ]; then
        echo "==> SQLite veritabanı oluşturuluyor..."
        touch database/database.sqlite
    fi
fi

echo "==> Composer bağımlılıkları..."
composer install --no-interaction

echo "==> Veritabanı migrate..."
php artisan migrate --force

echo "==> NPM bağımlılıkları ve build..."
npm install
npm run build

echo "==> Örnek veri (seed)..."
php artisan db:seed --force

echo ""
echo "Kurulum tamam."
echo "Çalıştırmak için:  php artisan serve"
echo "Geliştirme:        composer dev"
echo ""
