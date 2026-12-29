@php($messages = [
    401 => ['Önce giriş yapmalısın', 'Bu sayfayı görmek için hesabınla oturum aç.'],
    403 => ['Bu alana erişemezsin', 'Bu işlem için gerekli yetkiye sahip görünmüyorsun.'],
    404 => ['Bu sayfa bulunamadı', 'Aradığın içerik taşınmış, kaldırılmış veya hiç yayınlanmamış olabilir.'],
    405 => ['Bu adres doğrudan açılamaz', 'Bu bağlantı yalnızca site içindeki bir form tarafından kullanılıyor.'],
    419 => ['Sayfanın süresi doldu', 'Güvenliğin için formu yeniden açıp tekrar göndermelisin.'],
    429 => ['Biraz yavaşlayalım', 'Çok fazla istek aldık. Lütfen kısa bir süre sonra tekrar dene.'],
    500 => ['Beklenmeyen bir hata oldu', 'Hata kaydedildi, Fresh Blogs ekibi inceleyecek. Birazdan tekrar deneyebilirsin.'],
    503 => ['Birazdan yeniden buradayız', 'Kısa bir bakım yapıyoruz. Lütfen biraz sonra tekrar dene.'],
])
@php($message = $messages[$code] ?? ($code >= 500 ? $messages[500] : ['İşlem tamamlanamadı', 'İsteğin işlenemedi. Önceki sayfaya dönüp tekrar deneyebilirsin.']))
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · Fresh Blogs</title>
    @include('layouts.partials.icons')
    @if (file_exists(public_path('build/manifest.json')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/features/mascot.js'])
    @endif
    @include('layouts.partials.preferences')
</head>
<body class="fb-body">
    <main class="fb-status-screen">
        <section class="fb-status-card">
            <x-mascot state="sad" :line="'hata '.$code" />
            
            <h1>{{ $message[0] }}</h1>
            <p>{{ $message[1] }}</p>
            <div class="fb-status-actions"><a href="{{ route('home') }}" class="fb-button fb-button-primary">Ana sayfaya dön</a><a href="{{ route('feed') }}" class="fb-button">Yazılara git</a></div>
        </section>
    </main>
</body>
</html>
