<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fresh Blogs / Yönetim')</title>
    @vite('resources/css/app.css')
    <script>if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');</script>
</head>
<body class="fb-body">
    <div class="fb-admin-shell">
        <aside class="fb-admin-sidebar">
            <div class="fb-sidebar-topline"><span>FB / OPS</span><span>PRIVATE</span></div>
            <a href="{{ route('home') }}" class="fb-wordmark"><span class="fb-wordmark-dot" aria-hidden="true"></span><span>FRESH / BLOGS</span></a>
            <div class="fb-admin-heading"><span>Yönetim merkezi</span><strong>OPERATIONS</strong></div>
            <nav class="fb-side-nav" aria-label="Yönetim menüsü">
                <p class="fb-nav-label">İçerik</p>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"><b>01</b><span>Genel bakış</span></a>
                <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'is-active' : '' }}"><b>02</b><span>Yazılar</span></a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}"><b>03</b><span>Kategoriler</span></a>
                <p class="fb-nav-label">Topluluk</p>
                <a href="{{ route('admin.moderation.reports.index') }}" class="{{ request()->routeIs('admin.moderation.*') ? 'is-active' : '' }}"><b>04</b><span>Moderasyon</span></a>
                <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'is-active' : '' }}"><b>05</b><span>Yorumlar</span></a>
                @if (auth()->user()->hasRole('admin'))
                    <p class="fb-nav-label">Sistem</p>
                    <a href="{{ route('admin.announcements.index') }}" class="{{ request()->routeIs('admin.announcements.*') ? 'is-active' : '' }}"><b>06</b><span>Duyurular</span></a>
                    <a href="{{ route('admin.contact-messages.index') }}" class="{{ request()->routeIs('admin.contact-messages.*') ? 'is-active' : '' }}"><b>07</b><span>İletişim</span></a>
                    <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}"><b>08</b><span>Ayarlar</span></a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="{{ request()->routeIs('admin.activity-logs.*') ? 'is-active' : '' }}"><b>09</b><span>Etkinlik günlüğü</span></a>
                    <a href="{{ route('admin.logs.index') }}" class="{{ request()->routeIs('admin.logs.*') ? 'is-active' : '' }}"><b>10</b><span>Hata kayıtları</span></a>
                @endif
            </nav>
            <div class="fb-sidebar-footer">
                <button type="button" data-theme-toggle class="fb-sidebar-control"><span>◐</span> Tema değiştir</button>
                <a href="{{ route('feed') }}" class="fb-sidebar-control"><span>↙</span> Akışa dön</a>
            </div>
        </aside>
        <main class="fb-admin-main">
            <div class="fb-admin-mobile-bar"><span class="fb-mono-label">FB / OPERATIONS</span><button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir">◐</button></div>
            @if (session('success'))
                <div class="fb-flash fb-flash-success" role="status"><span aria-hidden="true">✓</span>{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    <script>
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => { const dark = document.documentElement.classList.toggle('dark'); localStorage.theme = dark ? 'dark' : 'light'; }));
    </script>
</body>
</html>
