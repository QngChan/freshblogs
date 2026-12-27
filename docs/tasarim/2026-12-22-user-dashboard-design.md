# Fresh Blogs kullanıcı dashboard tasarımı

## Amaç

Giriş yapan kullanıcının keşfetme, kendi içeriklerini takip etme ve hesap aktivitelerini tek bir merkezden yönetebilmesini sağlamak. Mevcut ayrı sayfalar korunacak; `/dashboard` bu sayfaların kişiselleştirilmiş özetini sunacak.

## Kapsam

- `/dashboard` rotası mevcut feed görünümünden kullanıcı kontrol merkezine dönüştürülecek.
- Dashboard yalnızca giriş yapmış kullanıcılar tarafından görülebilecek.
- Admin kullanıcılarının `/admin` paneli ayrı kalacak.
- Mevcut keşfet, yazılar, mesajlar, bildirimler, oturumlar ve ayarlar rotaları silinmeyecek.
- Kullanıcıya özel istatistikler ve önizlemeler server-side hazırlanacak.

## Kullanıcı deneyimi

Dashboard iki katmanlı olacak:

1. Sol menü / mobil sekmeler
   - Genel bakış
   - Keşfet
   - Yazılarım
   - Mesajlar
   - Bildirimler
   - Oturumlar
   - Ayarlar

2. Genel bakış içeriği
   - Kullanıcı adıyla karşılama ve yeni yazı oluşturma çağrısı.
   - Yazı sayısı, yayınlanan yazı sayısı, toplam görüntülenme, beğeni ve yorum istatistikleri.
   - Popüler/yeni yazılardan keşfet önizlemesi.
   - Son yazılar; yayın durumu, görüntülenme ve etkileşim bilgileri.
   - Son bildirimler ve mesajlar için kısa listeler.
   - Mevcut oturum cihazı, tarayıcısı ve son aktivite bilgisi.
   - Yazı oluşturma, profil ve okuma listesine hızlı erişim.

Kartlar açık/koyu temaya uyacak, ürünün Apple-esintili sakin görsel kimliğini koruyacak ve mobilde tek sütuna düşecek. Dashboard içerik yoğunluğunu artırmak yerine önemli bilgiyi kısa özetlerle sunacak.

## Teknik mimari

- Mevcut `FeedController` yerine dashboard verilerini hazırlayan ayrı `DashboardController` kullanılacak.
- Route model binding ve `auth` middleware mevcut proje konvansiyonuna göre korunacak.
- Kullanıcıya ait post, yorum, reaksiyon, bildirim, mesaj ve oturum sorguları controller içinde hazırlanacak; Blade içinde sorgu yapılmayacak.
- İstatistikler aggregate sorgularla hesaplanacak; post listelerinde gerekli ilişkiler eager load edilecek.
- Son listeler sınırlı sayıda kayıt döndürecek.
- Dashboard Blade görünümü mevcut `layouts.fresh` yapısını kullanacak.
- Giriş başarılı olduğunda Fortify'nin mevcut `/dashboard` home ayarı kullanılmaya devam edecek.

## Veri ve güvenlik

- Tüm kullanıcıya özel sorgular `auth()->user()` kapsamından başlayacak.
- Başka kullanıcıların yazı istatistikleri, mesajları veya oturum bilgileri dashboard üzerinden görünmeyecek.
- Oturum yönetimi mevcut user-scoped controller ve CSRF korumalı formlarla çalışacak.
- Boş veri durumları Türkçe açıklamalar ve uygun aksiyon bağlantılarıyla gösterilecek.
- Admin dashboard'u kullanıcı dashboard'uyla karıştırılmayacak.

## Test planı

- Giriş yapmamış kullanıcı `/dashboard` sayfasına erişememeli.
- Giriş yapmış kullanıcı dashboard'u ve kendi istatistiklerini görebilmeli.
- Kullanıcının dashboard'unda başka kullanıcının post, mesaj veya oturum verisi görünmemeli.
- Dashboard'da yazı, bildirim, mesaj ve oturum önizlemeleri doğru kullanıcıya ait olmalı.
- Boş içerik durumları hata vermeden render edilmeli.
- Doğrulama: ilgili Pest testleri, Pint, Blade cache, TypeScript kontrolü ve Vite build.

## Kapsam dışı

- Ayrı sayfaların silinmesi.
- Admin panelinin yeniden tasarlanması.
- Yeni bir frontend framework'ü veya dashboard için yeni dependency eklenmesi.
- Gerçek zamanlı websocket dashboard güncellemeleri.
