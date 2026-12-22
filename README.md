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
4. `php artisan key:generate` çalıştırın.
5. `php artisan migrate --seed --no-interaction` çalıştırın.
6. Geliştirme sunucusunu `composer run dev` ile başlatın.

Alternatif olarak `database/freshblogs.sql` dosyası yalnızca veritabanı şemasını içe aktarmak için kullanılabilir. Uygulama tablolarını ve örnek verileri oluşturmanın önerilen yolu migration ve seeder komutudur.

## Örnek hesaplar

Seeder aşağıdaki hesapları oluşturur. Tüm hesapların parolası `password` değeridir:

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

## Doğrulama

```text
php artisan test --compact
vendor/bin/pint --format agent
npm.cmd run types:check
npm.cmd run build
```

Proje kararları ve ilerleme notları `PROJE-SURECI.md` dosyasında tutulur.
