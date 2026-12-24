<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fresh Blogs')</title>
    @vite('resources/css/app.css')
    <script>if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');</script>
</head>
<body class="fb-body">
    <main class="fb-auth-shell">
        <section class="fb-auth-signal" aria-label="Fresh Blogs">
            <div class="fb-auth-grid" aria-hidden="true"></div>
            <div class="fb-auth-top"><a href="{{ route('home') }}" class="fb-wordmark"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a><span class="fb-mono-label">SIGNAL / 01</span></div>
            <div class="fb-auth-copy"><span class="fb-mono-label">Bir fikrin varsa</span><h1>Oku.<br>Yaz.<br><em>İz bırak.</em></h1><p>Meraklı insanların düşüncelerini açık, sakin ve kalıcı bir akışta buluşturan yayın alanı.</p></div>
            <div class="fb-auth-coordinate"><span>41.0082° N</span><span>28.9784° E</span></div>
        </section>
        <section class="fb-auth-form">
            <div class="fb-auth-form-inner">
                <div class="fb-auth-mobile-head"><a href="{{ route('home') }}" class="fb-wordmark"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a><button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir">◐</button></div>
                <div class="fb-auth-heading"><span class="fb-mono-label">{{ request()->routeIs('register') ? 'HESAP / 02' : 'HESAP / 01' }}</span><h2>@yield('heading')</h2><p>@yield('description')</p></div>
                <div class="fb-auth-content">@yield('content')</div>
                <div class="fb-auth-foot"><span>FRESH BLOGS / {{ now()->format('Y') }}</span><a href="{{ route('about') }}">Manifesto ↗</a></div>
            </div>
        </section>
    </main>
    <script>document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => { const dark = document.documentElement.classList.toggle('dark'); localStorage.theme = dark ? 'dark' : 'light'; }));</script>
</body>
</html>
