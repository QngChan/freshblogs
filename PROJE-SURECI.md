# Fresh Blogs Proje Süreci

## Proje konusu ve kimlik

Fresh Blogs; teknoloji, tasarım ve üretkenlik konularında yazıların paylaşıldığı, Reddit benzeri sıralanabilir bir blog akışıdır. Marka dili Apple'ın içerik öncelikli, sade ve erişilebilir yaklaşımını; landing ve kimlik doğrulama ekranları ise hafif CSS 3D katmanlarıyla daha etkileyici bir sunumu referans alır.

## Mimari kararlar

- Backend: Laravel 13 ve PHP 8.5.
- Görünür tüm site sayfaları: Blade + Tailwind CSS 4 + Vite.
- React/TypeScript: yalnızca passkey gibi izole tarayıcı etkileşimlerinde kullanılabilir.
- Kimlik doğrulama: Laravel Fortify, 2FA ve passkey.
- Veritabanı: yerel MySQL `freshblogs`; testler SQLite bellek veritabanında çalışır.
- Kullanıcı dili: Türkçe; açık/koyu tema ve reduced-motion desteği.

## Roller

- Ziyaretçi: landing, public feed, arama, kategoriler ve yayınlanmış yazılar.
- Kullanıcı: yazı, yorum/yanıt, reaksiyon, kaydetme, okuma geçmişi, takip ve bildirimler.
- İçerik yöneticisi: yazı, görsel, kategori, yorum ve moderasyon yönetimi.
- Admin: tüm içerik yetkileri, kullanıcı/rol, duyuru, ayarlar, bakım modu, push ve log yönetimi.

## Zorunlu temel özellikler

Auth, yazı/kategori/görsel yönetimi, taslak-yayın-arşiv yaşam döngüsü, yorum ve yanıtlar, reaksiyonlar, GIF, raporlama, moderasyon denemeleri, duyurular, iletişim mesajları, web push, bakım modu, site ayarları, exception logları, özel hata sayfaları, responsive Blade ekranları, seed verileri, SQL export ve örnek hesaplar tamamlandı.

Ek olarak takip, yazar profilleri, RSS, canlı arama, arşiv/trend, kaydedilenler, okuma geçmişi, veri export'u, KVKK çerez bandı, anketler, otomatik taslak, admin istatistikleri, etkinlik günlüğü, 2FA, açık oturum yönetimi ve erişilebilirlik iyileştirmeleri eklendi.

## Demo veri üretimi

`demo:seed` komutu normal `DatabaseSeeder` akışından ayrı tutulur. Varsayılan çalışmada 1000 demo kullanıcısı, 1000 yayınlanmış ve Türkçe içerikli post, post izlenme/beğeni dağılımı, 5000 yorum, 5000 yanıt ve 500 WebP kapak oluşturulur. Yüksek izlenmeli yazılar ağırlıklı olarak daha fazla yorum alır.

```bash
php artisan demo:seed --fresh
php artisan demo:seed --covers-only --covers=500
```

Komut tekrar çalıştırılırken veri kaybını önlemek için mevcut demo veri seti varsa `--fresh` ister. Sadece SQLite/test gibi ağ erişimi olmayan ortamlarda `--skip-covers` ile veri tabanı seti oluşturulabilir.

## Web Push akışı

VAPID anahtarları `WEBPUSH_SUBJECT`, `WEBPUSH_PUBLIC_KEY` ve `WEBPUSH_PRIVATE_KEY` ile yapılandırılır. Kullanıcı bildirim ekranından service worker aboneliği oluşturur. Admin duyurusu push olarak işaretlendiğinde `SendAnnouncementPush` kuyruğa alınır. Zamanı gelen duyurular `notifications:send-push` komutuyla ve scheduler üzerinden gönderilir. Kuyruk için `php artisan queue:work`, scheduler için `php artisan schedule:work` çalıştırılmalıdır.

## Teslim doğrulaması

- [x] 50 feature test ve 162 assertion başarılı.
- [x] `vendor/bin/pint --format agent` başarılı.
- [x] `php artisan view:cache --no-interaction` başarılı.
- [x] `npm.cmd run types:check` başarılı.
- [x] `npm.cmd run build` başarılı.
- [x] `database/freshblogs.sql`, migration alanlarıyla güncellendi.
- [x] `README.md`, `AGENTS.md`, seed verileri ve örnek hesaplar güncel tutuldu.

Not: Son migration doğrulaması testlerin SQLite migration akışı içinde başarılıdır. Yerel MySQL servisi kapalı olduğunda doğrudan MySQL migration komutu bağlantı hatası verir; uygulama çalıştırılmadan önce MySQL/XAMPP servisinin açılması gerekir.
