# Fresh Blogs Giphy yorum seçici tasarımı

## Kapsam

Giphy entegrasyonu yalnızca yazı yorumları ve yorum yanıtları için kullanılacak. Yazı kapağı, yazı içi görsel veya marketing ekranı bu entegrasyonun dışında kalacak. Mevcut local GIF dosyası yükleme akışı korunacak.

## Kullanıcı deneyimi

- Yorum formunda ve her yanıt formunda mevcut `GIF seç` kontrolünün yanında `Giphy'den seç` kontrolü bulunacak.
- Kontrol, sayfa düzenini bozmayan erişilebilir bir modal açacak.
- Modal; arama input'u, sonuç grid'i, yükleniyor durumu, boş sonuç durumu, hata durumu ve `Powered by GIPHY` attribution alanı içerecek.
- GIF seçildiğinde modal kapanacak, formda seçilen GIF'in küçük önizlemesi ve kaldırma kontrolü görünecek.
- Kullanıcı local GIF yüklerse Giphy seçimi temizlenecek; Giphy GIF'i seçerse local dosya input'u temizlenecek. Böylece bir yorumda iki GIF kaynağı aynı anda gönderilmeyecek.
- Giphy erişimi başarısız olduğunda kullanıcı local GIF yüklemeye devam edebilecek; hata Türkçe ve sakin bir uyarı olarak gösterilecek.

## Teknik mimari

- Resmi Web SDK paketleri `@giphy/js-fetch-api` ve `@giphy/js-components` Vite bağımlılığı olarak kullanılacak.
- Entegrasyon Blade yüzeyinde izole bir `resources/js/giphy-comment-picker.js` entrypoint'i olacak; route-rendered sayfalar Blade kalacak.
- `resources/views/posts/show.blade.php`, ana yorum formu ve yanıt formlarına ortak `data-giphy-picker` işaretleyicileri ekleyecek. Her form kendi gizli `giphy_id` alanını ve önizleme alanını taşıyacak.
- API anahtarı `GIPHY_API_KEY` olarak `.env` içinde tutulacak ve `config/services.php` üzerinden Blade data attribute'una aktarılacak. Anahtar JavaScript kaynak dosyasına yazılmayacak.
- Giphy SDK seçiminin sonucu yalnızca GIF ID olarak gönderilecek. `CommentController` regex doğrulamasını sürdürecek ve local/Giphy çakışmasını server-side da engelleyecek.
- `giphy_id` mevcut comments tablosunda kullanılacak; yeni migration gerekmeyecek.
- Görüntüleme tarafında local GIF ve Giphy GIF ayrı dallarda render edilecek. Giphy URL'si yalnızca güvenli ID'den üretilecek.

## Hata ve güvenlik davranışı

- Eksik API anahtarında picker gizlenmeyecek; kullanıcıya Giphy'nin yapılandırılmadığı bilgisi verilecek ve local GIF seçimi kullanılabilir kalacak.
- Giphy arama çağrıları istemci tarafında SDK üzerinden yapılacak; sonuçlar gösterilmeden önce SDK'nin döndürdüğü ID ve görsel URL'si kullanılacak.
- Backend `giphy_id` değerini boş veya `^[A-Za-z0-9_-]+$` dışında kabul etmeyecek.
- `gif` ve `giphy_id` aynı istekle gelirse istek doğrulama hatası dönecek; mevcut local dosya davranışı sessizce ezilmeyecek.
- Reduced-motion tercihi modalın açılış/kapanış hareketlerini devre dışı bırakacak.
- Klavye odağı modal içinde tutulacak, Escape ile kapanacak, butonlar anlamlı `aria-label` değerleri taşıyacak.

## Test planı

- Feature test: geçerli `giphy_id` ile yorum oluşturma başarılı olur.
- Feature test: geçerli `giphy_id` ile yanıt oluşturma başarılı olur.
- Feature test: hatalı ID reddedilir.
- Feature test: local GIF ve Giphy GIF aynı anda gönderilirse reddedilir.
- Feature test: kaydedilen Giphy GIF'i yorum görünümünde render edilir.
- Doğrulama: Pint, ilgili Pest testleri, Blade cache, TypeScript kontrolü ve Vite build.

## Tasarım güncellemesi — local GIF kaldırıldı

Kullanıcının son kararıyla local GIF yükleme akışı tamamen kaldırılmıştır. Yorum ve yanıt formlarında yalnızca Giphy picker bulunur; `gif` alanı backend'de `prohibited` olarak doğrulanır. Giphy erişimi başarısız olduğunda hata gösterilir, local dosya fallback'i sunulmaz. Legacy `gif_path` kolonu mevcut eski verileri bozmamak için şemada tutulur ancak yeni akışta kullanılmaz.

## Referans

- [GIPHY Web SDK](https://developers.giphy.com/docs/sdk/web/)
- [GIPHY API quick start](https://developers.giphy.com/docs/api/quick-start-guide/)
