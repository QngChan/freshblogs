# Fresh Blogs — Kalıcı Geliştirme Günlüğü

Bu dosya, Codex/agent oturumları arasında kalıcı devir-teslim notudur. Her çalışma turunda yapılan değişiklikler, alınan kararlar, doğrulama sonuçları ve açık işler güncellenmelidir. Yeni oturum önce bu dosyayı, sonra `AGENTS.md` ve `PROJE-SURECI.md` dosyalarını okumalıdır.

## Proje özeti

- Ürün adı: Fresh Blogs.
- Konu: teknoloji, tasarım ve üretkenlik odaklı; Reddit benzeri blog akışı.
- Görsel kimlik: yeşil (`--fb-primary`), koyu yeşil (`--fb-secondary`), sarı vurgu (`--fb-signal`); içerik öncelikli sade akış, ASCII maskot Fidan.
- Backend: Laravel 13, PHP 8.4+, varsayılan yerel SQLite (isteğe bağlı yerel MySQL). Docker, Vercel ve Supabase kullanılmaz.
- Görünür sayfalar: Blade + Tailwind CSS 4 + Vite.
- React ve Inertia kurulu değil; tarayıcı etkileşimleri `resources/js/features` altında düz JavaScript.
- Ürün dili: Türkçe.

## Kalıcı kurallar

- Her kullanıcı yazı oluşturabilir.
- Yazı yaşam döngüsü: `draft`, `published`, `archived`.
- Yazma işlemleri server-authoritative, kullanıcıya scoped ve CSRF korumalı olmalı.
- Yeni visible route sayfaları Blade olmalı; Inertia/React sayfası eklenmemeli.
- Yeni frontend route çağrıları gerektiğinde Wayfinder kullanılmalı.
- Mevcut bağımlılıklar onay olmadan değiştirilmemeli.
- PHP dosyalarından sonra `vendor/bin/pint --format agent` çalıştırılmalı.
- Davranış değişikliklerinde ilgili Pest feature testleri eklenmeli.
- Üst seviye teslim dosyaları: `README.md`, `PROJE-SURECI.md`, `database/freshblogs.sql`, seed verileri ve örnek hesaplar.

## Tamamlanan işler

### Temel ürün ve Blade dönüşümü

- Fresh Blogs marka adı ve Türkçe ürün dili uygulandı.
- Public landing, login/register, feed, post detail, editor, account, settings ve admin ekranları Blade olarak düzenlendi.
- Apple esintili görsel sistem, responsive layout, açık/koyu tema ve reduced-motion yaklaşımı uygulandı.
- Landing/auth ekranlarına hafif CSS 3D görsel katmanları eklendi.
- ZIP projesinin eski Laravel 9/Mix/AdminLTE frontend yaklaşımı taşınmadı.

### İçerik ve kullanıcı özellikleri

- Her kullanıcı için post oluşturma ve sahiplik politikaları.
- Draft/published/archived post yaşam döngüsü.
- Kategoriler, post görselleri ve çoklu görsel yükleme.
- Yorumlar, yanıtlar, yorum/post reaksiyonları ve en iyi yanıt.
- GIF yorum desteği ve GIF dosyalarının public disk üzerinde saklanması.
- Yorum raporlama, moderasyon filtreleri ve `comment_moderation_attempts` kayıtları.
- Kaydetme, okuma geçmişi, takip, yazar profilleri, RSS, arşiv/trend, canlı arama ve anketler.
- Otomatik taslak, yazı önizleme, içindekiler ve okuma deneyimi.
- İletişim mesajları ve kullanıcının kendi mesaj/yorum geçmişi ekranları.

### Auth, güvenlik ve yönetim

- Laravel Fortify auth, 2FA ve passkey altyapısı.
- Blade hesap ayarları, görünüm/güvenlik ekranları ve açık oturum yönetimi.
- Admin/content manager yetkilendirmesi.
- Admin post/kategori/yorum/moderasyon/duyuru/iletişim yönetimi.
- Bakım modu, site ayarları ve özel 403/404/419/429/500 hata ekranları.
- Activity log ve exception log kayıt/yönetim ekranları.

### Web Push

- Kurulu paket: `minishlink/web-push` 11.0.1.
- `web_push_subscriptions.subscription` JSON alanı ve server-side subscription endpoint’i.
- VAPID ayarları: `WEBPUSH_SUBJECT`, `WEBPUSH_PUBLIC_KEY`, `WEBPUSH_PRIVATE_KEY`.
- `WebPushService`, `SendAnnouncementPush` queued job ve `notifications:send-push` Artisan komutu.
- Scheduler: `routes/console.php` içinde her dakika push komutu.
- `public/sw.js` service worker ve `resources/js/web-push.js` izole browser interaction.
- Bildirimler sayfasında tarayıcı bildirimlerini açma düğmesi.

### Teslim ve doğrulama

- `database/freshblogs.sql` yeni migration alanlarıyla güncellendi.
- `README.md`, `PROJE-SURECI.md` ve `AGENTS.md` güncellendi.
- Son doğrulama: 48 test, 155 assertion başarılı.
- `vendor/bin/pint --format agent` başarılı.
- `php artisan view:cache --no-interaction` başarılı.
- `npm.cmd run types:check` başarılı.
- `npm.cmd run build` başarılı.

## Mevcut durum ve bilinen engel

- Projenin `.env` dosyası MySQL `freshblogs` veritabanını kullanıyor.
- MySQL/XAMPP servisi son kontrolde kapalıydı; doğrudan `php artisan migrate` bağlantı reddi verdi.
- Pest testleri SQLite bellek veritabanında migration'ları çalıştırarak başarılı oldu.
- MySQL servisi açıldıktan sonra çalıştırılması gereken komutlar:

```bash
php artisan migrate --seed --no-interaction
php artisan queue:work
php artisan schedule:work
```

## Sonraki işler

1. MySQL/XAMPP servisi açıldığında gerçek veritabanında migration ve seed çalıştırmak.
2. `.env` içine gerçek VAPID anahtarlarını ekleyip tarayıcı push akışını manuel test etmek.
3. Admin duyurusu oluşturup queue worker üzerinden gerçek bildirim gönderimini doğrulamak.
4. Gerekiyorsa landing/feed/auth ekranlarını kullanıcı geri bildirimine göre görsel olarak inceltmek.
5. Her yeni değişiklikten sonra bu günlüğün “Değişiklik günlüğü” bölümüne kayıt eklemek.

## Değişiklik günlüğü

### 2026-12-22 — Giphy picker düzeltmesi ve local GIF kaldırma

- Yorum/yanıt Blade formu yeniden düzenlendi; local dosya input'u kaldırıldı ve yalnızca resmi `@giphy/js-fetch-api` + `@giphy/js-components` picker akışı kullanılıyor.
- `resources/js/giphy-comment-picker.js` eklendi: modal, arama/trend grid'i, GIF seçimi, önizleme, kapatma davranışı ve `Powered by GIPHY` attribution içeriyor.
- `StoreCommentRequest` local `gif` alanını `prohibited` yapıyor; `CommentController` yeni local dosya kaydetmiyor ve Giphy ID doğrulamasını sürdürüyor.
- Kayıtlı yorum/yanıt GIF'leri Giphy media URL'si üzerinden render ediliyor; mevcut legacy `gif_path` kolonu veri kaybını önlemek için şemada bırakıldı fakat artık kullanılmıyor.
- `@giphy/js-components@5.13.0` ve `@giphy/js-fetch-api@5.8.0` eklendi; Giphy anahtarı `.env`/`config/services.php` üzerinden aktarılıyor.
- Baseline testleri Giphy yorumunu ve local GIF reddini kapsayacak şekilde güncellendi. Doğrulama: 51 test, 164 assertion, Pint, Blade cache, TypeScript ve Vite build başarılı.

### 2026-12-22 — Demo veri seti

- Normal `DatabaseSeeder` akışı korunarak ayrı `demo:seed` Artisan komutu eklendi. Varsayılanlar: 1000 demo kullanıcısı, 1000 post, 5000 top-level yorum, 5000 yanıt ve post izlenmesine göre ağırlıklı post beğenileri.
- `DemoDataSeeder` gerçekçi Türkçe teknoloji/tasarım/üretkenlik içerik kataloğundan yayınlanmış yazılar üretiyor; demo verileri `demo-*`/`demo.%` isim alanıyla ayrıştırılıyor.
- `DemoCoverDownloader`, Unsplash kaynak havuzunu önbelleğe alıp ImageMagick ile 500 ayrı `storage/app/public/posts/covers/*.webp` dosyası üretti. `--covers-only` mevcut veriyi yeniden oluşturmadan kapakları tamamlar.
- Yeniden üretim koruması eklendi: mevcut demo veri varken `--fresh` olmadan komut başarısız olur; `--fresh` yalnızca demo kullanıcı/post/kategori kapsamını temizler.
- `DemoDataCommandTest` ile küçük dataset, tekrar üretim koruması ve reaksiyon/yorum/yanıt ilişkileri test edildi.
- Gerçek MySQL veritabanında bekleyen migration tamamlandı ve demo veri üretimi başarıyla tamamlandı; 500 WebP kapak doğrulandı.

### 2026-12-22 — Giphy yorum entegrasyonu tasarım aşaması

- Kullanıcı kapsamı yalnızca yorumlar ve yanıtlar olarak netleştirdi; yazı kapağı ve yazı içi GIF kapsam dışında.
- Onaylanan tasarım `docs/superpowers/specs/2026-12-22-giphy-comment-picker-design.md` dosyasına yazıldı.
- Tasarım; resmi Giphy Web SDK, Blade üzerinde izole picker JavaScript'i, mevcut local GIF fallback'i, `giphy_id` doğrulaması, erişilebilir modal, attribution ve feature testlerini kapsıyor.
- Spec self-review tamamlandı; TODO/TBD veya kapsam çelişkisi bulunmuyor. Kullanıcı spec dosyasını gözden geçirip uygulama planına geçişi onaylamalı.

### 2026-12-22 — Fourmeta düzenleme turu

- Marketing Blade görünümü Fourmeta referansındaki yapıya yaklaştırıldı: üstte sade logo/menü, büyük editoryal hero, slogan yanında popüler yazılar paneli ve tam genişlikte kapak rayı.
- Kapak rayı iki kopyalı CSS marquee olarak sürekli sağdan sola akıyor; her kapak doğrudan ilgili `posts.show` rotasına gidiyor. Yazının kendi kapağı varsa Storage URL kullanılıyor, yoksa editoryal Unsplash fallback görseli gösteriliyor.
- Hero altına canlı blog araması eklendi. `LiveSearchController` üzerinden başlık/özet sonuçları AJAX ile gösteriliyor ve form gönderimi feed aramasına devam ediyor.
- Fourmeta renk dili için marketing paleti siyah/krem/turuncuya geçirildi; konu bölümü en çok kullanılan kategorileri pill olarak gösteriyor.
- GSAP gecikse veya engellense bile hero reveal ve kapak hareketinin çalışması için CSS motion fallback eklendi. Video oynatma da muted `play()` fallback'iyle yeniden deneniyor; reduced-motion tercihi korunuyor.
- Doğrulama tamamlandı: Pint başarılı, Blade view cache başarılı, `npm.cmd run types:check` başarılı, `npm.cmd run build` başarılı ve Pest 48/48 test - 155 assertion başarılı.

### 2026-12-22

- Landing hero slogan yanına CSS tabanlı Fresh Blogs maskotu eklendi; mouse/pointer hareketini GSAP ile yumuşak takip ediyor, gözleri pointer yönüne bakıyor ve reduced-motion'da statik kalıyor. Alt konu şeridi iki eş grup ile kesintisiz sağdan sola sonsuz marquee animasyonuna dönüştürüldü.
- Fourmeta referanslı landing yeniden tasarlandı: video hero, büyük tipografi, GSAP scroll reveal, marquee, sürüklenebilir featured post track, gerçek metrikler, editoryal statement ve CTA eklendi. Dış medya için Pexels/Unsplash kaynakları kullanıldı; Fourmeta varlıkları kopyalanmadı.
- Blade ekranlarındaki sabit açık tema renkleri için ortak dark appearance override katmanı eklendi; kart, border, divider, yardımcı metin, input arka planı ve hover yüzeyleri dark modda okunabilir hale getirildi.
- Ana sayfanın `public/index.php` değil, `/` rotası üzerinden `resources/views/marketing/home.blade.php` olduğu netleştirildi. `public/index.php` Laravel'in zorunlu teknik giriş dosyası olarak korunuyor.
- `public/index.php` eksik olduğu için `php artisan serve` hatası düzeltildi; Laravel standart public bootstrap dosyası geri eklendi.
- Kalıcı agent context dosyası oluşturuldu.
- Bu dosyanın her turda güncellenmesi AGENTS kurallarına eklendi.
- Web Push subscription JSON alanı, VAPID service, queue job, scheduler command, service worker ve bildirim UI tamamlandı.
- Web Push ve baseline özellikleri için feature testleri eklendi.
- SQL export ve teslim dokümanları güncellendi.
- Final doğrulama: 48/48 test, 155 assertion; Pint, Blade cache, TypeScript ve production build başarılı.

## Yeni oturum başlangıç kontrol listesi

- [ ] Bu dosyayı oku.
- [ ] `AGENTS.md` ve `PROJE-SURECI.md` dosyalarını oku.
- [ ] `php artisan route:list --except-vendor` ile mevcut rotaları kontrol et.
- [ ] Son değişikliklerden sonra test/build durumunu doğrula.
- [ ] Yapılan her değişikliği bu dosyanın günlüğüne ekle.

## 2026-12-22 — Kullanıcı dashboard tasarım spec'i

- Giriş sonrası merkezi kullanıcı kontrol paneli için onaylanan tasarım `docs/superpowers/specs/2026-12-22-user-dashboard-design.md` dosyasına yazıldı.
- Dashboard kapsamı: keşfet önizlemesi, kullanıcının yazı istatistikleri ve son yazıları, mesajlar, bildirimler, aktif oturum ve hızlı işlemler.
- Mevcut ayrı sayfalar korunacak; `/dashboard` bu sayfaların kullanıcıya özel özet merkezi olacak.
- Spec self-review tamamlandı; TODO/TBD veya kapsam çelişkisi bulunmuyor.
- Spec commit'i: `089d3ec` (`docs: define user dashboard design`).
- Kullanıcı spec dosyasını gözden geçirip uygulama aşamasını onaylamalı.

## 2026-12-22 — Kullanıcı dashboard uygulaması

- `/dashboard` artık `UserDashboardController` üzerinden kişiselleştirilmiş Blade kontrol merkezi render ediyor; giriş sonrası Fortify home yolu korunuyor.
- Dashboard'a kullanıcı istatistikleri (yazılar, yayınlananlar, görüntülenmeler, beğeniler, yorumlar), son yazılar, keşfet önizlemesi, bildirimler, mesajlar ve aktif oturum özeti eklendi.
- Kullanıcıya özel sorgularda `auth()->user()` kapsamı, eager loading, sınırlı önizleme listeleri ve aggregate count/sum kullanıldı; admin `/admin` paneli değiştirilmedi.
- Beğeni istatistiği yalnızca `up` reaksiyonlarını sayacak şekilde server-side filtrelendi.
- Responsive ve açık/koyu tema uyumlu `resources/views/dashboard/index.blade.php` oluşturuldu.
- `DashboardFeatureTest` ile misafir yönlendirmesi, dashboard render'ı, istatistik özeti ve özel veri izolasyonu kapsandı.
- Doğrulama: Pint, Blade cache, TypeScript, Vite build ve Pest başarılı — 53 test, 173 assertion.

### Mevcut durum ve sonraki adım

- Uygulama kodu ve dashboard görünümü hazır; manuel tarayıcı kontrolüyle gerçek demo verisi üzerinde görsel inceleme yapılabilir.
- Git çalışma ağacında bu uygulama turuna ait değişiklikler mevcut; commit/push kullanıcı talimatına göre ayrıca yapılabilir.

## 2026-12-22 — Uygulama sidebar ve siyah/beyaz tema

- Giriş yapılmış uygulama sayfalarında üst navigasyon kaldırıldı; `layouts/fresh.blade.php` içine masaüstü sabit sidebar ve mobil yatay menü eklendi.
- Sidebar; dashboard, keşfet, yazı oluşturma, okuma listesi, yorumlar, mesajlar, bildirimler, oturumlar, ayarlar, tema değişimi ve çıkış bağlantılarını içeriyor.
- Marketing ana sayfasının üst menüsü korunuyor; sidebar yalnızca authenticated uygulama kabuğunda gösteriliyor.
- Uygulama taban renkleri açık temada beyaz zemin/siyah metin, koyu temada siyah zemin/beyaz metin olarak güncellendi. Yeşil renk yalnızca marka vurgusunda bırakıldı.
- Dashboard içindeki eski tekrar eden menü kaldırıldı ve içerik sidebar sonrası tek ana kolon olarak düzenlendi.
- Doğrulama: Blade cache, dashboard testi, Pint, TypeScript, Vite build ve Pest başarılı — 53 test, 173 assertion.

## 2026-12-22 — Okuma modu yenilemesi

- Post detay sayfasındaki basit genişlik toggle'ı yerine odaklı okuma durumu eklendi.
- Sabit üst ilerleme rayı, yüzen okuma araç çubuğu, yüzde göstergesi ve Escape ile çıkış eklendi.
- Dar/dengeli/geniş içerik genişliği ve küçük/standart/büyük yazı boyutu tercihleri localStorage ile korunuyor.
- Masaüstü ve mobil toolbar stilleri, koyu tema uyumu ve reduced-motion desteği eklendi.
- Doğrulama: `php artisan view:cache --no-interaction`, `npm.cmd run types:check` ve `npm.cmd run build` başarılı.

### Mevcut durum ve sonraki adım

- Okuma modu kodu `resources/views/posts/show.blade.php`, stil katmanı `resources/css/app.css` içinde.
- Kullanıcı tarafından manuel tarayıcı görsel kontrolü bekleniyor; PHP veya veritabanı değişikliği yapılmadı.

## 2026-12-22 — Yetkili güvenlik ve yönerge incelemesi

- `yönerge web-1-2.docx` okunarak sınav gereksinimleri güvenlik bulgularından ayrıldı: temel kullanıcı/yönetim özellikleri, bakım modu, push, Türkçe arayüz, migration/seeder/README/SQL teslimi ve savunmada açıklanabilirlik zorunlu.
- Statik incelemede CSRF, temel rol middleware'leri, post/comment sahiplik politikaları, request doğrulamaları ve Blade HTML escaping kontrolleri genel olarak mevcut bulundu.
- Kritik teslim/güvenlik bulgusu: `.env` dosyası `.gitignore` içinde olmasına rağmen Git tarafından izleniyor; geçmişte de commit edilmiş. Dosyada `APP_KEY`, `APP_DEBUG=true` ve Giphy API anahtarı bulunuyor. Anahtarlar rotate edilmeli, `.env` geçmişten çıkarılmalı ve üretimde debug kapatılmalı.
- RSS herkese açıkken `resources/views/feed/rss.blade.php` yazar e-posta adresini yayınlıyor; gizlilik için kaldırılmalı.
- `CommentController::store()` moderasyon kontrolü yapıyor ancak `CommentController::update()` ve admin yorum güncellemesi aynı kontrolü çalıştırmıyor; temiz bir yorum sonradan yasaklı içeriğe çevrilebiliyor.
- Reaksiyon, bookmark, okuma geçmişi ve anket oy endpoint'leri postun yayınlanmış olduğunu doğrulamıyor; tahmin edilen ID ile taslak/arşiv postlara kullanıcı verisi yazılabiliyor.
- Public arama/feed pagination için üst sınır ve throttle yok; uzun sorgular ve yüksek sayfa değerleri kaynak tüketimi riski taşıyor. Takip, anket ve bazı diğer kullanıcı yazma endpoint'lerinde de throttle yok.
- Fortify'de email verification özelliği etkin değil ve `User` `MustVerifyEmail` uygulamıyor; buna karşın bazı ayarlar `verified` middleware'i altında. Yeni kayıt olan doğrulanmamış kullanıcı parola değişimi/hesap silme/güvenlik ekranlarına erişemiyor.
- `database/freshblogs.sql` 31 tablo DDL'i içeriyor ancak `INSERT` içermiyor; yönergenin “veritabanının dışa aktarılmış SQL'i” beklentisi için öğretmenle şema-only export'un yeterli olup olmadığı netleştirilmeli.
- Doğrulama: `php artisan test --compact` 53 test / 173 assertion başarılı; `npm.cmd run types:check` başarılı; `npm.cmd run build` başarılı; `vendor/bin/pint --dirty --format agent` başarılı; migration status tamamlandı. `composer audit` ağ/Packagist bağlantısı olmadığı için çalışmadı; PHPStan komutu PATH'te yok.

### Açık sonraki işler

1. `.env` ve commit geçmişini temizleyip APP_KEY/Giphy anahtarlarını rotate etmek.
2. Yorum update/admin update için ortak moderasyon doğrulaması eklemek ve gizli post yazma endpoint'lerini yayın durumu ile sınırlamak.
3. RSS'ten e-posta kaldırmak; arama/feed ve yazma endpoint'lerine uygun throttle/input limitleri eklemek.
4. Email verification kararını netleştirip ya Fortify email verification'ı etkinleştirmek ya da `verified` middleware'ini bu akıştan kaldırmak.

## 2026-12-23 — Yetkili kod denetimi bulgularının giderilmesi

- Kullanıcı yorum güncellemesi ve admin yorum güncellemesi moderasyon servisine bağlandı; engellenen içerik için moderasyon denemesi kaydediliyor.
- Taslak/arşiv postlara anket oyu, reaksiyon, bookmark ve okuma geçmişi yazılması 404 ile engellendi.
- RSS `author` alanından e-posta kaldırıldı; yalnızca yazar adı yayınlanıyor.
- Feed ve live search sorguları 100 karakterle sınırlandı; feed/load-more ve arama rotalarına throttle eklendi.
- Fortify e-posta doğrulaması etkinleştirildi; User `MustVerifyEmail` uyguluyor ve doğrulama Blade ekranı eklendi.
- Seeder parolaları sabit `password` değerinden çıkarıldı; local/production için `FRESHBLOGS_SEED_PASSWORD` veya `FRESHBLOGS_DEMO_PASSWORD` zorunlu, testte rastgele parola kullanılıyor. README ve `.env.example` güncellendi.
- `SecurityHardeningFeatureTest` eklendi: 5 test, 21 assertion. Genel doğrulama: 58 test, 194 assertion, Pint ve Blade cache başarılı.

### Kalan denetim notları

- SQL export dosyası şema odaklı; tam veri export'u isteniyorsa MySQL üzerinden ayrıca alınmalı.
- Web Push gerçek VAPID teslimi, 2FA/passkey uçtan uca akışı ve `composer audit` ağ erişimi olan ortamda ayrıca manuel doğrulanmalı.

## 2026-12-24 — Vercel pnpm lockfile düzeltmesi

- Vercel frozen install hatasının nedeni `package.json` içindeki Giphy paketlerinin `pnpm-lock.yaml` importer/specifier alanlarında bulunmamasıydı.
- `pnpm.cmd install --lockfile-only` ile lockfile yenilendi; ardından `pnpm.cmd install --frozen-lockfile` başarıyla tamamlandı.
- `pnpm.cmd run build` başarılı; Vercel'in `pnpm install` adımı artık `ERR_PNPM_OUTDATED_LOCKFILE` vermemeli.

## 2026-12-24 — Fresh Signal tam frontend yenilemesi

- Kullanıcının “hiçbir eski frontend kalmasın” talebiyle public marketing, auth, authenticated app, admin, account, settings, post reading/editor, author, archive, contact, error ve maintenance Blade yüzeyleri Fresh Signal tasarım sistemine geçirildi.
- Yeni ortak sistem `resources/css/app.css` içinde siyah/beyaz temel, mint sinyal rengi, hairline grid, monospaced metadata, numaralı sidebar, keskin dikdörtgen paneller, erişilebilir focus durumları ve `prefers-reduced-motion` kurallarıyla tanımlandı.
- Marketing ana sayfası yeniden yazıldı: editorial hero, mouse-follow maskot, canlı sinyal paneli, sonsuz sağdan-sola kapak marquee, popüler yazı listesi, konu haritası, arama alanı, metrikler ve CTA artık yeni görsel dilde.
- Giriş/kayıt/şifre/2FA ekranları yeni siyah sinyal + beyaz form düzenine; giriş yapılmış sayfalar numaralı sidebar ve mobil yatay menüye; admin sayfaları operasyon sidebar'ına taşındı.
- Feed, dashboard, post detay/okuma modu, post editörü, yorumlar/Giphy, bildirimler, mesajlar, okuma listesi, oturumlar, profil, güvenlik, görünüm, iletişim, yazar, arşiv, moderasyon ve sistem logları eski yuvarlak kart düzeninden çıkarıldı.
- İşlevsel davranışlar korunuyor: Giphy yorum/yanıt picker, web push, passkey, post taslak otomatik kaydı, canlı arama, feed load-more, reactions, bookmark, poll ve okuma modu.
- Doğrulama turu: `php artisan view:cache` başarılı. Build/test/Pint ve browser smoke bu frontend diliminin sonunda tekrar çalıştırılacak.

### Son doğrulama

- `vendor/bin/pint --dirty --format agent` başarılı.
- `php artisan view:cache` başarılı.
- `php artisan test --compact` başarılı: 58 test, 194 assertion.
- `pnpm.cmd run build` başarılı; `pnpm.cmd run types:check` başarılı.
- `git diff --check` başarılı; Blade view'larda eski yuvarlak/palet sınıfı taramasında yalnızca okuma modu JS içindeki yardımcı utility ve route pattern'leri kaldı, görünür eski sayfa kabuğu kalmadı.
- Tarayıcı smoke testi local MySQL bağlantısı kapalı olduğu için landing render'ına ulaşmadan 500 verdi. `MySQL80`, `wampmariadb64` ve `wampmysqld64` servisleri duruyor; bu oturumda servis başlatma yetkisi yok. WAMP/MySQL açıldığında `php artisan serve` ile tekrar görsel kontrol yapılmalı.
- Devam eden doğrulama turunda WAMP içindeki MySQL 8.4.7 binary'si geçici foreground süreç olarak 3306'da başlatıldı; gerçek tarayıcı render'ı doğrulandı. Landing, login, feed, dashboard, admin dashboard, post reading mode ve post editor ekranları yeni tasarımda görsel olarak kontrol edildi; açık/koyu tema geçişi de landing üzerinde doğrulandı.
- Landing hero'nun sağ sinyal paneline en popüler üç yazı kompakt liste olarak eklendi; aşağıdaki editoryal popüler yazı listesi ve kapak marquee korunuyor.
- Hero değişikliği sonrası tekrar browser smoke yapıldı; açık tema görünümünde sinyal paneli, maskot ve sağ kolondaki popüler yazı listesi taşmasız render edildi.

## 2026-12-24 — Vercel Wayfinder PHP yokluğu düzeltmesi

- Vercel build logundaki hata incelendi: `@laravel/vite-plugin-wayfinder` `buildStart` aşamasında `php artisan wayfinder:generate --with-form` çağırıyor, ancak Vercel Node build ortamında `php` binary'si bulunmuyor.
- `vite.config.ts` artık PHP binary'sini güvenli biçimde kontrol ediyor; PHP mevcutsa yerel geliştirmede Wayfinder otomatik üretimi sürüyor, PHP yoksa Vercel derlemesi üretilmiş tipleri kullanarak devam ediyor.
- `resources/js/actions`, `resources/js/routes` ve `resources/js/wayfinder` üretilmiş Wayfinder çıktıları repoya dahil edilebilsin diye `.gitignore` içinden çıkarıldı.
- Doğrulama: PHP mevcut yerel build başarılı; PHP PATH'ten çıkarılarak yapılan Vercel-benzeri build de başarılı; `pnpm.cmd run build` toplamda başarılı.

### Bu işin sonraki adımı

1. Değişiklikleri GitHub `main` branch'ine gönderip Vercel deployment'ını yeniden tetiklemek.
2. Route değişikliklerinden sonra yerelde `php artisan wayfinder:generate --with-form --no-interaction` çalıştırıp üretilmiş dosyaları güncel tutmak.

## 2026-12-24 — Vercel output directory düzeltmesi

- Wayfinder sorunu çözüldükten sonra Vercel frontend build'i başarıyla tamamlandı; ikinci hata `STATIC_BUILD_NO_OUT_DIR` oldu.
- Vercel varsayılan olarak `dist` arıyordu, ancak Laravel/Vite çıktısı `public/build` altında ve Laravel public kökü `public` klasörü.
- Kök dizine `vercel.json` eklendi: `public` output directory, `pnpm run build` build command ve frozen pnpm install tanımlandı.
- Not: Bu ayar statik build/output hatasını çözer. Laravel PHP backend'inin production'da çalışması için Vercel dışında PHP destekli bir runtime/hosting bağlantısı ayrıca yapılandırılmalıdır.

## 2026-12-24 — Laravel runtime için Vercel container yapılandırması

- Kullanıcının paylaştığı `FNvg_F1D` dosyasının içeriği Laravel `public/index.php` idi; bu, Vercel'in PHP dosyasını çalıştırmak yerine statik dosya olarak sunduğunu doğruladı.
- Statik `outputDirectory: public` yaklaşımı kaldırıldı; Laravel isteklerini çalıştırmak için Vercel container service yapılandırmasına geçildi.
- `Dockerfile` eklendi: Node/Pnpm frontend build'i, Composer production dependency kurulumu ve FrankenPHP runtime aynı image içinde hazırlanıyor.
- `Caddyfile` eklendi: yalnızca `/app/public` web kökü olarak sunuluyor ve tüm Laravel route'ları `public/index.php` üzerinden çalışıyor.
- `.dockerignore` eklendi; `.env`, local dependency klasörleri ve test dosyaları image'a alınmıyor.
- Vercel deployment ortamında `APP_KEY`, database bağlantısı, `APP_URL`, Giphy ve VAPID gibi gerekli environment variable'lar ayrıca tanımlanmalı. Kalıcı veritabanı ve dosya depolama external service olmalı.

## 2026-12-24 — Supabase aktarımı ve animasyon teşhisi

- Supabase projesi `freshblogs` (`esktnpmotawuidqquyor`) kontrol edildi; `public` şemasında henüz tablo yok.
- MySQL DDL, PostgreSQL uyumlu olarak yerelde deterministik biçimde üretildi ve `.tmp-supabase-schema.sql` içinde hazırlandı; ancak Supabase SQL Editor eski sorgu metnini çalıştırmaya devam ettiği için henüz uzak veritabanında çalıştırılmadı.
- Güvenlik gereği doğrulanmamış veya eski SQL tekrar çalıştırılmadı. Uzak aktarım için Supabase Connect ekranından alınan PostgreSQL bağlantı bilgileri veya çalışan bir Supabase bağlantı aracı gerekiyor.
- Vercel container imajına `pdo_pgsql` ve `pgsql` PHP uzantıları eklendi; Laravel artık Supabase PostgreSQL bağlantısını çalıştırabilecek.
- Vercel projesinde şu an Supabase entegrasyonu/DB environment variable'ları görünmüyor; `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT=5432`, `DB_DATABASE=postgres`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require` ve `APP_KEY` gibi değerler Vercel Production ortamına eklenmeden backend uzak veritabanına bağlanamaz.
- Vercel'in frontend animasyonlarını otomatik olarak düzeltmeyeceği not edildi. Üretimde asset yüklenmesi ve JavaScript hataları ayrıca doğrulanmalı; `prefers-reduced-motion` veya init hatası varsa kodda düzeltilmeli.

### Mevcut durum ve sonraki adım

1. Supabase Connect üzerinden PostgreSQL bağlantı bilgileri alınacak; şema ve veri güvenli biçimde aktarılacak.
2. Vercel Production environment değişkenleri eklenecek ve yeni deployment başlatılacak.
3. `https://freshblogs.vercel.app/` üzerinde asset/animation smoke testi yapılacak; gerekirse animasyon başlangıç kodu düzeltilecek.

## 2026-12-24 — Üretim 500 doğrulaması

- `https://freshblogs.vercel.app/` PowerShell üzerinden kontrol edildi; yanıt `HTTP 500` ve Fresh Blogs hata sayfası.
- Bu nedenle production'da animasyon/asset incelemesine geçmeden önce Laravel'in Supabase veritabanına bağlanması gerekiyor; sayfa render aşamasında hata alıyor.
- Supabase Connect ekranı yalnızca `postgresql://postgres:[YOUR-DATABASE-PASSWORD]@db.esktnpmotawuidqquyor.supabase.co:5432/postgres` yer tutucusunu gösteriyor. Database parolası olmadan yerel MySQL verisini uzak PostgreSQL'e güvenli biçimde aktarmak mümkün değil.
- Yerel makinede `psql`, `pg_dump` ve `pdo_pgsql` bulunmadı; PHP'de yalnızca `pdo_mysql` mevcut. Docker CLI da kurulu değil.
- `.tmp-supabase-schema.sql` 14.512 baytlık PostgreSQL uyumlu şema olarak hazır; uzak SQL Editor'a henüz uygulanmadı.

### Bloker ve devam koşulu

- Kullanıcıdan Supabase database parolası alınmalı veya kullanıcı Supabase'te parolayı resetleyip geçici parolayı sağlamalı. Parola GitHub'a, `.env` dosyasına veya sohbete kalıcı olarak yazılmamalı.
- Parola alındığında: PostgreSQL istemcisi/uygun aktarım yöntemiyle şema + yerel veri aktarılacak, Vercel Production env değerleri ayarlanacak, deployment yeniden tetiklenecek ve ardından animasyon smoke testi yapılacak.

## 2026-12-27 — Yönerge denetimi, tam test ve yerel kurulum

**Bu bölüm önceki Vercel/Supabase/Docker notlarını geçersiz kılar.**

- Docker, Caddy, Vercel, pnpm kilidi, Supabase şeması ve `laravel/sail` kaldırıldı. `.env` Git takibinden çıkarıldı (geçmişte hâlâ var; Giphy anahtarı yenilenmeli).
- Tek komut: `composer setup` (`app:setup`, `webpush:keys`). Çalıştırma: `composer dev` (sunucu, kuyruk, zamanlayıcı, Vite).
- Klasörler: sayfa JS'leri `resources/js/features`, tasarım notları `docs/tasarim`, bu dosya `docs/`.
- Düzeltilen kritik hatalar: kayıt 500 veriyordu, tarayıcıdan yazı oluşturulamıyordu, 2FA tamamlanamıyordu, Windows'ta push anahtarı/şifrelemesi çalışmıyordu (`resources/openssl/openssl.cnf`), rate limit sayaçları ortaktı.
- Temel projeyle eşitlenen özellikler `PROJE-SURECI.md` bölüm 4'te, ek özellikler bölüm 5'te.
- Yeni throttle kuralları üçüncü parametre olarak benzersiz ad ister: `throttle:10,1,ad`.
- Testler: 150 geçti (o tur). Push gerçek Chrome'da uçtan uca doğrulandı.

### Açık konular

- `vendor/bin/phpstan analyse` 135 bulgu veriyor (çoğu generic tip bilgisi); `composer test` ve CI bu yüzden kırmızı olur.
- React başlangıç dosyaları (87 dosya: `resources/js` altındaki `app.tsx`, `pages`, `components`, `layouts`, `hooks`, `lib`, `types`; `app.blade.php`, `HandleInertiaRequests`, `components.json`) silindi. Bağlı 28 npm paketi ve `inertiajs/inertia-laravel` kaldırıldı.

## 2026-12-27 — Yeni renkler, ASCII maskot ve şablon görünümünün temizlenmesi

**Bu bölüm önceki mint/siyah-beyaz, marquee ve sinyal paneli notlarını geçersiz kılar.**

- Palet `resources/css/app.css` içinde `--fb-*` değişkenleriyle tanımlı; koyu tema aynı adları ezer. Yazı tipi Schibsted Grotesk.
- Maskot: `<x-mascot>` bileşeni ve `resources/js/features/mascot.js`. İfadeler: idle, smile, hush (iki göz kapalı), peek (tek göz açık), sad. Ana sayfa, giriş ekranları ve hata sayfalarında kullanılır.
- İkonlar `<x-icon name="...">` (Lucide yolları). Unicode ok ve sembol kullanılmaz.
- Kaldırılanlar: başlık üstü etiketler, bölüm ve menü numaraları, koordinatlar, kayan kapak şeridi, sert gölgeler, slogan metinleri, kullanılmayan yaklaşık 2100 satır CSS.
- `impeccable` skill'i `.claude/skills/impeccable` altında (Git dışında). Tarama: `npx impeccable detect http://localhost:8000`. Son sonuç: 32 sayfa, iki tema, 0 slop bulgusu; tek kalite notu yönetim özetindeki bilinçli hizalama.
- Doğrulama: 151 test, 38 tarayıcı animasyon/maskot kontrolü, 390/768/1024 px genişlikte taşma yok, Pint, TypeScript ve build başarılı.
- Hareket tercihi: `layouts/partials/preferences.blade.php` `<html>` üzerine `less-motion` (cihaz az hareket istiyor) veya `no-motion` (kullanıcı kapattı) sınıfı koyar. `less-motion` yalnızca kayma ve yakınlaşmayı durdurur; maskot, solma ve renk geçişleri çalışır. Görünüm ayarlarında "Hepsi açık" cihaz ayarını ezer. CSS ve JS'te `prefers-reduced-motion` doğrudan kullanılmaz, bu sınıflara bakılır.
- Örnek hesaplar `UserSeeder` içinde; eski veritabanında parolalar `php artisan db:seed --class=UserSeeder` ile eşitlenir.
