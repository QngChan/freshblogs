<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fresh Blogs')</title>
    @vite('resources/css/app.css')
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="fb-body {{ request()->routeIs('home') ? 'fb-marketing-body' : '' }}">
    @if (request()->routeIs('home'))
        <header class="fb-public-nav">
            <a href="{{ route('home') }}" class="fb-wordmark" aria-label="Fresh Blogs ana sayfa"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a>
            <nav class="fb-public-links" aria-label="Ana menü">
                <a href="#popular">Seçkiler</a>
                <a href="#topics">Konular</a>
                <a href="{{ route('about') }}">Manifesto</a>
                <a href="{{ route('feed') }}">Akış</a>
                @auth
                    <a class="fb-nav-action" href="{{ route('dashboard') }}">Kontrol merkezi <span aria-hidden="true">↗</span></a>
                @else
                    <a class="fb-nav-action" href="{{ route('login') }}">Giriş yap <span aria-hidden="true">↗</span></a>
                @endauth
                <button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir"><span aria-hidden="true">◐</span></button>
            </nav>
        </header>
        @yield('content')
    @elseif (auth()->check())
        <div class="fb-app-shell">
            <aside class="fb-sidebar" aria-label="Uygulama menüsü">
                <div class="fb-sidebar-inner">
                    <div class="fb-sidebar-topline"><span>FB / 24</span><span>TR</span></div>
                    <a href="{{ route('dashboard') }}" class="fb-wordmark" aria-label="Fresh Blogs kontrol merkezi"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a>
                    <div class="fb-account-chip"><span class="fb-avatar">{{ str(mb_substr(auth()->user()->name, 0, 1))->upper() }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span></div>
                    <nav class="fb-side-nav" aria-label="Hesap menüsü">
                        <p class="fb-nav-label">Çalışma alanı</p>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}"><b>01</b><span>Kontrol merkezi</span></a>
                        <a href="{{ route('feed') }}" class="{{ request()->routeIs('feed') ? 'is-active' : '' }}"><b>02</b><span>Keşfet</span></a>
                        <a href="{{ route('posts.create') }}" class="{{ request()->routeIs('posts.create') || request()->routeIs('posts.edit') ? 'is-active' : '' }}"><b>03</b><span>Yeni yazı</span></a>
                        <a href="{{ route('reading.saved') }}" class="{{ request()->routeIs('reading.saved') ? 'is-active' : '' }}"><b>04</b><span>Okuma listesi</span></a>
                        <p class="fb-nav-label">İletişim</p>
                        <a href="{{ route('account.comments') }}" class="{{ request()->routeIs('account.comments') ? 'is-active' : '' }}"><b>05</b><span>Yorumlarım</span></a>
                        <a href="{{ route('account.messages') }}" class="{{ request()->routeIs('account.messages') ? 'is-active' : '' }}"><b>06</b><span>Mesajlarım</span></a>
                        <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'is-active' : '' }}"><b>07</b><span>Bildirimler</span></a>
                        <p class="fb-nav-label">Hesap</p>
                        <a href="{{ route('account.sessions') }}" class="{{ request()->routeIs('account.sessions*') ? 'is-active' : '' }}"><b>08</b><span>Oturumlar</span></a>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'is-active' : '' }}"><b>09</b><span>Ayarlar</span></a>
                    </nav>
                    <div class="fb-sidebar-footer">
                        <button type="button" data-theme-toggle class="fb-sidebar-control"><span>◐</span> Tema değiştir</button>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="fb-sidebar-control"><span>↗</span> Çıkış yap</button></form>
                    </div>
                </div>
            </aside>
            <div class="fb-app-main">
                <div class="fb-mobile-bar"><a href="{{ route('dashboard') }}" class="fb-wordmark"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a><button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir">◐</button></div>
                @if (session('success'))
                    <div class="fb-flash fb-flash-success" role="status"><span aria-hidden="true">✓</span>{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    @else
        <header class="fb-public-nav fb-public-nav-compact">
            <a href="{{ route('home') }}" class="fb-wordmark" aria-label="Fresh Blogs ana sayfa"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a>
            <nav class="fb-public-links" aria-label="Ana menü">
                <a href="{{ route('home') }}">Ana sayfa</a>
                <a href="{{ route('about') }}">Manifesto</a>
                <a class="fb-nav-action" href="{{ route('login') }}">Giriş yap <span aria-hidden="true">↗</span></a>
                <button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir">◐</button>
            </nav>
        </header>
        @yield('content')
    @endif

    <aside id="cookie-banner" class="fb-cookie" hidden><p>Fresh Blogs, temel tercihlerini hatırlamak için çerez kullanır.</p><button id="cookie-accept" type="button">Anladım</button></aside>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => {
                const dark = document.documentElement.classList.toggle('dark');
                localStorage.theme = dark ? 'dark' : 'light';
            }));
            const banner = document.querySelector('#cookie-banner');
            if (!localStorage.getItem('freshblogs_cookie_notice')) banner?.removeAttribute('hidden');
            document.querySelector('#cookie-accept')?.addEventListener('click', () => { localStorage.setItem('freshblogs_cookie_notice', '1'); banner?.setAttribute('hidden', 'hidden'); });
        });
    </script>
</body>
</html>
