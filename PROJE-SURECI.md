# Fresh Blogs: Proje Süreci

## 1. Konu ve site adı

**Site adı:** Fresh Blogs
**Konu:** Teknoloji, tasarım ve üretkenlik

Herkesin yazı yayınlayabildiği, sıralanabilir bir akışı olan blog. Görsel kimlik: ana renk yeşil, ikincil renk koyu yeşil, vurgu rengi sarı. Maskot Fidan, terminal penceresinde ASCII karakterlerle çizilir; kayıt ve giriş formunda ad yazılırken gülümser, şifre yazılırken gözlerini kapatır, şifre gösterilince tek gözünü açar (`resources/views/components/mascot.blade.php`, `resources/js/features/mascot.js`).

## 2. Geliştirme adımları

1. **İnceleme:** Temel proje `blogornek11b` kuruldu, kullanıcı ve yönetim tarafı gezilip özellik listesi çıkarıldı.
2. **İskelet:** Laravel 13 projesi açıldı, Fortify ile giriş sistemi kuruldu.
3. **Veritabanı:** Yazı, kategori, yorum, tepki, duyuru, mesaj ve ayar tabloları migration olarak yazıldı.
4. **Temel özellikler:** Yazı yaşam döngüsü, yorumlar, moderasyon, duyurular, bakım modu, hata kayıtları.
5. **Tasarım:** Ortak Blade düzenleri ve `resources/css/app.css` içindeki tasarım sistemi hazırlandı.
6. **Ek özellikler:** Takip, anket, okuma geçmişi, 2FA, passkey, istatistikler ve diğerleri eklendi.
7. **Karşılaştırma:** Temel projeyle yeniden karşılaştırılıp eksikler tamamlandı: kullanıcı yönetimi, askıya alma, planlı yayın, etiketler, SEO, site bandı, bildirim raporu.
8. **Test:** Her sayfa ve form tarayıcıda denendi, bulunan hatalar düzeltildi, Pest testleri yazıldı.
9. **Teslim:** Tek komutla kurulum, örnek veri, SQL dosyası ve belgeler hazırlandı.

Geliştirme sırasında yapay zekâ araçlarından yardımcı olarak yararlanıldı.

## 3. Proje hiyerarşisi

### Roller

| Rol | Veritabanındaki değeri | Erişim |
| --- | --- | --- |
| Ziyaretçi | yok | Okuma sayfaları, arama, iletişim formu, kayıt ve giriş |
| Kullanıcı | `user` | Ziyaretçi + yazı yazma, yorum, tepki, kaydetme, takip, bildirimler, hesap ayarları |
| Editör | `content_manager` | Kullanıcı + yönetimde yazılar, kategoriler, yorumlar, raporlar, yasaklı kelimeler |
| Yönetici | `admin` | Editör + kullanıcılar, duyurular, iletişim mesajları, site ayarları, bakım modu, kayıtlar |

Erişim `routes/web.php` içindeki `auth`, `content.manager` ve `admin` middleware'leriyle, yazı ve yorum sahipliği ise `app/Policies` ile denetlenir.

### Sayfalar

- **Herkese açık:** Ana sayfa `/`, Akış `/feed`, Arşiv `/archive`, Yazı `/posts/{slug}`, Yazar `/authors/{id}`, Hakkımızda `/about`, İletişim `/contact`, KVKK `/kvkk`, RSS `/rss.xml`, `/sitemap.xml`, `/robots.txt`
- **Giriş işlemleri:** `/login`, `/register`, `/forgot-password`, `/reset-password`, e-posta doğrulama, iki aşamalı doğrulama
- **Kullanıcı menüsü:** Kontrol merkezi, Keşfet, Arşiv, Yeni yazı, Okuma listesi, Yorumlarım, Mesajlarım, Bildirimler, Oturumlar, Ayarlar (profil, güvenlik, görünüm)
- **Yönetim menüsü `/admin`:**
  - İçerik: Genel bakış, Yazılar, Kategoriler
  - Topluluk: Raporlar, Yorumlar, Yasaklı kelimeler
  - Sistem (yalnızca yönetici): Kullanıcılar, Duyurular, İletişim, Site ayarları, Etkinlik günlüğü, Hata kayıtları

## 4. Temel projeden çıkarılan özellikler

**Kullanıcı tarafı**

- Kayıt, giriş, çıkış, şifre sıfırlama
- Yazı listesi, arama, kategori ve etiket filtresi, popüler yazılar
- Yazı sayfası, görüntülenme, yazı tepkisi
- Yorum, yanıt, düzenleme, silme, yorum tepkisi, yorum bildirme
- Uygunsuz kelime denetimi
- Yazar/kullanıcı sayfası ve kendi yorumları
- Bildirimler: okundu, tümünü okundu say, silme
- Site üst bandı
- Hakkımızda ve iletişim formu
- SEO etiketleri, `sitemap.xml`, `robots.txt`

**Yönetim tarafı**

- Özet ekranı
- Yazı yönetimi, yayına alma/kaldırma, ileri tarihe planlama, görsel yükleme, SEO alanları
- Kategori ve etiketler, formdan yeni kategori
- Yorum ve rapor yönetimi
- Kullanıcı yönetimi: arama, rol, bilgi ve şifre değiştirme, askıya alma, silme, kullanıcı olarak görüntüleme
- Ziyaret ve kayıt istatistikleri
- Bildirim/duyuru gönderme, hedef kitle, okunma raporu, toplu silme
- İletişim mesajlarını okuma, yanıtlama, silme
- Site ayarları: ad, slogan, logo, paylaşım görseli, hakkımızda metni
- Hata kayıtları

**Ayrıca:** Bakım modu, push notification, özel hata sayfaları

## 5. Ek Özellik Havuzundan eklenenler

| No | Özellik | Puan | İlgili dosya |
| --- | --- | --- | --- |
| 1 | Tahmini okuma süresi | 1 | `PostController` |
| 2 | İçindekiler tablosu | 2 | `posts/show.blade.php`, `reading-page.js` |
| 3 | Okuma ilerleme çubuğu | 1 | `reading-page.js` |
| 4 | Karanlık mod | 1 | `layouts/fresh.blade.php` |
| 5 | Yazı boyutu ve okuma modu | 1 | `reading-page.js` |
| 6 | Okuma listesi | 2 | `BookmarkController` |
| 7 | Okuma geçmişi, kaldığın yerden devam | 2 | `ReadingHistoryController` |
| 10 | Yazdırma / PDF görünümü | 2 | `app.css` (`@media print`) |
| 12 | Canlı arama | 2 | `LiveSearchController` |
| 13 | Etiket bulutu | 1 | `FeedController` |
| 14 | Arşiv (yıl / ay) | 1 | `ArchiveController` |
| 15 | Trend yazılar (son 7 gün) | 1 | `FeedController` |
| 17 | Sonsuz kaydırma | 2 | `feed/index.blade.php` |
| 18 | Yazar takibi ve yeni yazı bildirimi | 2 | `FollowController`, `PostPublisher` |
| 21 | Yazı içi anket | 2 | `PollController` |
| 23 | En iyi yanıt | 1 | `CommentController` |
| 27 | Otomatik taslak kaydetme (tarayıcıda) | 2 | `post-editor.js` |
| 38 | Grafikli istatistikler | 2 | `Admin/DashboardController` |
| 39 | CSV dışa aktarma | 2 | `Admin/UserController`, `Admin/PostManagementController` |
| 40 | Etkinlik günlüğü | 2 | `ActivityLog` |
| 42 | İki adımlı doğrulama | 3 | `FortifyServiceProvider` |
| 44 | Oturum yönetimi | 2 | `SessionManagementController` |
| 45 | Yasaklı kelimeleri panelden yönetme | 1 | `Admin/BannedWordController` |
| 46 | KVKK çerez bandı ve aydınlatma metni | 1 | `marketing/privacy.blade.php` |
| 47 | Hesabımı sil / verilerimi indir | 2 | `AccountDataController` |
| 49 | RSS | 1 | `RssController` |
| 55 | GitHub'da yayınlama | 2 | https://github.com/QngChan/freshblogs |
| 56 | Otomatik testler | 3 | `tests/` |

**Toplam:** 47 puan

Kısmen bulunan, puana eklenmeyenler: 11 (kopyala düğmesi var, renklendirme yok), 53 (paylaşım düğmeleri var, sayaç yok), 58 (klavye ve ekran okuyucu düzenlemeleri var, tam denetim yapılmadı).

### Kendi bulduğumuz özellikler

- **H1. Passkey ile giriş:** Parolasız, cihaz kilidiyle giriş (`resources/js/features/passkey-*.js`).
- **H2. GIF'li yorumlar:** Giphy seçicisi (`giphy-comment-picker.js`).
- **H3. Markdown editörü:** Araç çubuğu, canlı önizleme ve metin içine görsel yükleme (`post-editor.js`).

## 6. Savunma için kısa yol haritası

| Konu | Bakılacak yer |
| --- | --- |
| Route | `routes/web.php` |
| Controller | `app/Http/Controllers/FeedController.php` |
| Middleware | `app/Http/Middleware/EnsureNotInMaintenance.php` (bakım modu) |
| Migration | `database/migrations` |
| Seeder | `database/seeders/DatabaseSeeder.php`, `PostSeeder.php` |
| Eloquent ilişkileri | `app/Models/Post.php` |
| Blade düzeni | `resources/views/layouts/fresh.blade.php` |
| Form doğrulama | `app/Http/Requests/StorePostRequest.php` |

**Push bildirimi nasıl gidiyor?** Tarayıcı abonelik oluşturur (`web-push.js`), sunucu bunu kaydeder (`WebPushSubscriptionController`). Yönetici duyuru gönderince `SendAnnouncementPush` işi kuyruğa girer, `WebPushService` mesajı VAPID anahtarıyla imzalayıp gönderir, `public/sw.js` bildirimi gösterir. İleri tarihli duyuruları zamanlayıcı gönderir.

## 7. Doğrulama

- Pest testleri: 151 test başarılı.
- `composer setup` boş bir klasörde baştan denendi.
- Migration ve seeder hem SQLite hem MySQL üzerinde çalıştırıldı.
- `database/freshblogs.sql` boş bir MySQL veritabanına geri yüklenerek denendi.
