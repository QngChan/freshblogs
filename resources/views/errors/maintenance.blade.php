<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Fresh Blogs kısa bir mola veriyor</title>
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
            <x-mascot line="bakım sürüyor" />
            
            <h1>Birazdan yeniden buradayız</h1>
            <p>Kısa bir bakım yapıyoruz. Bu sırada yazılar kapalı, biraz sonra tekrar dene.</p>
            <div class="fb-status-actions"><a href="{{ route('home') }}" class="fb-button fb-button-primary">Tekrar dene</a>@guest<a href="{{ route('login') }}" class="fb-button">Yönetici girişi</a>@else<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="fb-button">Çıkış yap</button></form>@endguest</div>
        </section>
    </main>
</body>
</html>
