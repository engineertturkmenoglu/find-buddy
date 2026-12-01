# HobiPartner (Find Buddy)

Hobi eşleştirme platformu: kullanıcılar şehir, tarih ve hobi seçerek ilan açar; gelen eşleşme taleplerini onaylar ve onay sonrası mesajlaşır.

## Gereksinimler

- PHP 8.2+
- Composer
- Node.js 18+ (Vite için)
- SQLite (varsayılan) veya MySQL/PostgreSQL

## Tek komutla kurulum

```bash
chmod +x setup.sh
./setup.sh
```

Bu script: `.env` oluşturur (yoksa), `composer install`, `php artisan key:generate`, SQLite ise veritabanı dosyası, `migrate`, `npm install`, `npm run build`, `db:seed` çalıştırır.

## Manuel kurulum

```bash
# Bağımlılıklar
composer install
npm install

# Ortam
cp .env.example .env
php artisan key:generate

# Veritabanı (SQLite varsayılan)
touch database/database.sqlite
php artisan migrate

# Örnek hobiler ve kullanıcılar
php artisan db:seed

# Frontend build
npm run build
```

## Geliştirme

```bash
# Sunucu + Vite + queue + log (tek komut)
composer dev
```

Ayrı ayrı çalıştırmak için:

```bash
php artisan serve
npm run dev
# Gerekirse: php artisan queue:listen
```

Tarayıcı: http://localhost:8000

**Docker / Sail (MySQL):** `.env` zaten MySQL ile ayarlıysa önce `./vendor/bin/sail up -d` (veya `docker compose up -d`) çalıştır, sonra `./setup.sh` veya `sail composer install && sail npm install && sail npm run build && sail artisan migrate --force && sail artisan db:seed --force`.

## Test kullanıcıları (seed sonrası)

| Email | Şifre |
|-------|--------|
| ayse@hobipartner.local | password |
| mert@hobipartner.local | password |
| derya@hobipartner.local | password |
| can@hobipartner.local | password |
| test@example.com | password |

## Özellikler

- Kayıt / giriş (rate limit: 5 deneme/dakika login ve register)
- Profil: şehir, seviye, bio, hobiler, müsaitlik
- Aktivite ilanı: şehir, tarih, hobi, kısa not
- Eşleşme isteği gönderme ve onaylama/reddetme
- Onaylı eşleşmelerde mesajlaşma

## Güvenlik

- Giriş yapmış kullanıcı `/login` ve `/register` sayfalarında ana sayfaya yönlendirilir.
- Kritik POST isteklerinde throttle uygulanır (login, register, ilan, istek, mesaj).
- Blade `{{ }}` ile çıktı otomatik escape edilir.

## Test

```bash
composer test
```
