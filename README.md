# Fresh Blogs

Fresh Blogs, Reddit benzeri sıralanabilir akış deneyimine sahip; teknoloji, tasarım ve üretkenlik odaklı bir blog uygulamasıdır.

## Teknoloji

- Laravel 13 ve PHP 8.5
- MySQL 8+
- Blade, Tailwind CSS 4 ve Vite
- Laravel Fortify, 2FA ve passkey desteği
- Minishlink Web Push ve VAPID desteği

## Kurulum

1. Projeyi klonlayın ve `composer install` çalıştırın.
2. `.env.example` dosyasını `.env` olarak kopyalayın.
3. `freshblogs` adlı MySQL veritabanını oluşturun ve `.env` içindeki `DB_*` değerlerini ayarlayın.
4. `FRESHBLOGS_SEED_PASSWORD` ve gerekiyorsa `FRESHBLOGS_DEMO_PASSWORD` değerlerini güçlü parolalarla doldurun.
5. `php artisan key:generate` çalıştırın.
6. `php artisan migrate --seed --no-interaction` çalıştırın.
7. Geliştirme sunucusunu `composer run dev` ile başlatın.

Alternatif olarak `database/freshblogs.sql` dosyası yalnızca veritabanı şemasını içe aktarmak için kullanılabilir. Uygulama tablolarını ve örnek verileri oluşturmanın önerilen yolu migration ve seeder komutudur.

## Demo veri seti

Normal `db:seed` akışını ağırlaştırmamak için büyük demo veri seti ayrı bir komutla üretilir:

```bash
php artisan demo:seed --fresh
```

Bu komut 1000 demo kullanıcısı, 1000 gerçekçi Türkçe teknoloji/tasarım/üretkenlik yazısı, her yazı için ağırlıklı izlenme ve beğeni verisi, 5000 yorum, 5000 yanıt ve 500 WebP kapak görseli üretir. Demo hesapların parolası `.env` içindeki `FRESHBLOGS_DEMO_PASSWORD` veya `FRESHBLOGS_SEED_PASSWORD` değeridir.

Kapakları veriyi yeniden oluşturmadan tamamlamak için:

```bash
php artisan demo:seed --covers-only --covers=500
```

Yalnızca veritabanı verisini oluşturmak için `--skip-covers` kullanılabilir. Mevcut demo verisini silip yeniden üretmek için `--fresh` zorunludur.

## Örnek hesaplar

Seeder aşağıdaki hesapları oluşturur. Tüm hesapların parolası `.env` içindeki `FRESHBLOGS_SEED_PASSWORD` değeridir:

| Rol | E-posta |
| --- | --- |
| Admin | admin@freshblogs.test |
| İçerik yöneticisi | editor@freshblogs.test |
| Kullanıcı | user@freshblogs.test |

## Temel akışlar

- Her kullanıcı yazı oluşturabilir; yazılar taslak, yayınlanmış veya arşivlenmiş olabilir.
- Feed arama, kategori ve sıralama filtreleriyle server-side çalışır.
- Yazı, yorum/yanıt, post ve yorum reaksiyonu, kaydetme, okuma geçmişi ve raporlama desteklenir.
- Yazar profilleri, takip, en iyi yanıt, yazı içi anket, RSS, canlı arama, arşiv/trend bağlantıları ve sosyal paylaşım bulunur.
- Yazı editörü kapak görseli/GIF, otomatik taslak saklama ve bölüm başlıklarından içindekiler üretimini destekler.
- Admin panelinde yazı yönetimi, duyurular, iletişim mesajları ve site ayarları bulunur.
- Admin tarafında moderasyon raporları, etkinlik günlüğü, bakım modu ve 2FA/passkey altyapısı bulunur.
- Hesap güvenliği bölümünde açık oturumlar listelenebilir ve mevcut oturum dışındaki kullanıcı oturumları kapatılabilir.
- Bakım modu ziyaretçileri bakım ekranına yönlendirir; admin ve giriş ekranları açık kalır.
- Blade sayfaları Türkçe, responsive, açık/koyu tema uyumlu ve reduced-motion dostudur.
- Profil, güvenlik ve görünüm ayarları da Blade olarak sunulur; passkey WebAuthn işlemi küçük bir Vite JavaScript adasıyla çalışır.
- Yorum GIF'leri, çoklu yazı görselleri, yorum moderasyon denemeleri ve exception log ekranları bulunur.
- Admin duyuruları rol hedefleme, zamanlama, aksiyon bağlantısı ve web push kuyruğu destekler.

Web Push için `.env` dosyasına `WEBPUSH_SUBJECT`, `WEBPUSH_PUBLIC_KEY` ve `WEBPUSH_PRIVATE_KEY` değerlerini ekleyin. Kuyruk için `php artisan queue:work`, zamanlanmış push görevi için `php artisan schedule:work` çalıştırın.

## Giphy yorumları

Yorum ve yanıt formlarında local GIF yükleme kaldırılmıştır. GIF seçimi yalnızca resmi Giphy Web SDK picker'ı üzerinden yapılır. `.env` içinde `GIPHY_API_KEY` tanımlı olmalıdır.

## Doğrulama

```text
php artisan test --compact
vendor/bin/pint --format agent
npm.cmd run types:check
npm.cmd run build
```

Proje kararları ve ilerleme notları `PROJE-SURECI.md` dosyasında tutulur.
