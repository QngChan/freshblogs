# Fresh Blogs

Teknoloji, tasarım ve üretkenlik üzerine, herkesin yazabildiği bir blog. Laravel 13, Blade ve Tailwind CSS 4 ile yazıldı; veritabanı bilgisayarında yerel çalışır.

GitHub: https://github.com/QngChan/freshblogs

## Kurulum

Gerekenler: **PHP 8.4+** (pdo_sqlite, openssl, mbstring, fileinfo), **Composer**, **Node.js 22+**.

Proje klasöründe tek komut:

```bash
composer setup
```

Bu komut paketleri kurar, `.env` dosyasını ve anahtarları oluşturur, `database/database.sqlite` dosyasını hazırlar, tabloları ve örnek verileri ekler, arayüzü derler.

Başlatmak için:

```bash
composer dev
```

Siteyi **http://localhost:8000** adresinden aç (passkey'in çalışması için `127.0.0.1` değil `localhost` kullan). `composer dev`; sunucuyu, kuyruğu, zamanlayıcıyı ve Vite'ı birlikte çalıştırır. Durdurmak için `Ctrl+C`.

### Adım adım kurulum

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan webpush:keys
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
```

## Giriş bilgileri

Tüm örnek hesapların parolası: `FreshBlogs2026!`

Daha önce kurulmuş bir veritabanında bu parola geçmiyorsa `php artisan db:seed --class=UserSeeder` hesapları eşitler; diğer verilere dokunmaz.

| Rol | E-posta |
| --- | --- |
| Yönetici | admin@freshblogs.test |
| Editör (içerik yöneticisi) | editor@freshblogs.test |
| Kullanıcı | user@freshblogs.test |
| Kullanıcı | deniz@freshblogs.test |

## MySQL kullanmak istersen

Varsayılan veritabanı SQLite dosyasıdır. Yerel MySQL (XAMPP, WAMP) için `freshblogs` adında boş bir veritabanı oluştur, `.env` içinde şunları ayarla:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=freshblogs
DB_USERNAME=root
DB_PASSWORD=
```

Ardından `php artisan migrate --seed` çalıştır **veya** `database/freshblogs.sql` dosyasını phpMyAdmin'den içe aktar. SQL dosyası tabloları ve örnek verileri birlikte içerir; kapak görselleri için ayrıca `php artisan db:seed` gerekir.

## Bilmen gerekenler

- **Push bildirimi:** Bildirimler sayfasından izin ver, ardından yönetim panelinde "push" işaretli bir duyuru gönder. İnternet bağlantısı ve `composer dev` açık olmalı.
- **E-postalar:** Yerelde gerçek e-posta gönderilmez; `storage/logs/laravel.log` dosyasına yazılır.
- **GIF seçici:** `.env` içine `GIPHY_API_KEY` eklenirse çalışır. Anahtar yoksa yorumlar GIF'siz çalışmaya devam eder.
- **Büyük demo verisi (isteğe bağlı):** `php artisan demo:seed --users=100 --posts=100 --skip-covers`
- **Bakım modu:** Yönetim > Site ayarları.

## Klasörler

| Klasör | İçerik |
| --- | --- |
| `app/Http/Controllers` | Sayfaların işlemleri (`Admin/` yönetim paneli) |
| `app/Services` | Bildirim, yayınlama, yorum denetimi gibi ortak işler |
| `app/Models` | Veritabanı modelleri |
| `resources/views` | Blade sayfaları |
| `resources/js/features` | Sayfalara özel küçük JavaScript dosyaları |
| `database/seeders` | Örnek veri, yazı metinleri (`content/`) ve kapaklar (`covers/`) |
| `docs` | Tasarım notları ve geliştirme günlüğü |
| `tests` | Pest testleri |

## Testler

```bash
php artisan test
```

Projenin nasıl geliştirildiği ve özellik listesi `PROJE-SURECI.md` dosyasındadır.
