<!doctype html>
<html lang="tr" class="bg-white dark:bg-black">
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
<body class="min-h-svh bg-white font-sans text-black antialiased dark:bg-black dark:text-white {{ request()->routeIs('home') ? 'marketing-shell' : '' }}">
    @if (request()->routeIs('home'))
        <header class="border-b border-black/10 bg-white/80 backdrop-blur-xl dark:border-white/10 dark:bg-black/80">
            <div class="mx-auto flex min-h-16 w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-semibold tracking-tight"><span class="flex size-9 items-center justify-center rounded-full bg-black text-white dark:bg-white dark:text-black"><span aria-hidden="true">✦</span></span>Fresh Blogs</a>
                <nav class="marketing-site-nav flex items-center gap-1 text-sm font-medium" aria-label="Ana menü">
                    <a href="#popular">Popüler</a><a href="#topics">Etiketler</a><a href="{{ route('feed') }}">Akış</a><a href="{{ route('about') }}">Hakkımızda</a>
                    @auth <a href="{{ route('dashboard') }}">Kontrol merkezi</a> @else <a href="{{ route('login') }}">Giriş yap</a> @endauth
                    <button id="theme-toggle" type="button" aria-label="Temayı değiştir">◐</button>
                </nav>
            </div>
        </header>
        @yield('content')
    @elseif (auth()->check())
        <div class="app-shell">
            <aside class="app-sidebar" aria-label="Uygulama menüsü">
                <div class="app-sidebar-inner">
                    <a href="{{ route('dashboard') }}" class="app-sidebar-brand"><span class="app-sidebar-mark">✦</span><span>Fresh Blogs</span></a>
                    <div class="app-sidebar-user"><span class="app-sidebar-avatar">{{ str(mb_substr(auth()->user()->name, 0, 1))->upper() }}</span><span class="min-w-0"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span></div>
                    <nav class="app-sidebar-nav" aria-label="Hesap menüsü">
                        <p class="app-sidebar-label">Çalışma alanı</p>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}"><span aria-hidden="true">⌂</span>Genel bakış</a>
                        <a href="{{ route('feed') }}" class="{{ request()->routeIs('feed') ? 'is-active' : '' }}"><span aria-hidden="true">⌕</span>Keşfet</a>
                        <a href="{{ route('posts.create') }}" class="{{ request()->routeIs('posts.create') || request()->routeIs('posts.edit') ? 'is-active' : '' }}"><span aria-hidden="true">＋</span>Yazı oluştur</a>
                        <a href="{{ route('reading.saved') }}" class="{{ request()->routeIs('reading.saved') ? 'is-active' : '' }}"><span aria-hidden="true">▢</span>Okuma listesi</a>
                        <p class="app-sidebar-label">Hesap</p>
                        <a href="{{ route('account.comments') }}" class="{{ request()->routeIs('account.comments') ? 'is-active' : '' }}"><span aria-hidden="true">◌</span>Yorumlarım</a>
                        <a href="{{ route('account.messages') }}" class="{{ request()->routeIs('account.messages') ? 'is-active' : '' }}"><span aria-hidden="true">✉</span>Mesajlarım</a>
                        <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'is-active' : '' }}"><span aria-hidden="true">◉</span>Bildirimler</a>
                        <a href="{{ route('account.sessions') }}" class="{{ request()->routeIs('account.sessions*') ? 'is-active' : '' }}"><span aria-hidden="true">◫</span>Oturumlar</a>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'is-active' : '' }}"><span aria-hidden="true">⚙</span>Ayarlar</a>
                    </nav>
                    <div class="app-sidebar-footer">
                        <button id="theme-toggle" type="button" class="app-sidebar-theme" aria-label="Temayı değiştir"><span aria-hidden="true">◐</span> Tema değiştir</button>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="app-sidebar-logout"><span aria-hidden="true">↪</span>Çıkış yap</button></form>
                    </div>
                </div>
            </aside>
            <div class="app-main">
                @if (session('success'))<div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-10"><div class="rounded-2xl bg-black/5 px-4 py-3 text-sm font-medium dark:bg-white/10">{{ session('success') }}</div></div>@endif
                @yield('content')
            </div>
        </div>
    @else
        <header class="border-b border-black/10 bg-white/80 backdrop-blur-xl dark:border-white/10 dark:bg-black/80">
            <div class="mx-auto flex min-h-16 w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-semibold tracking-tight"><span class="flex size-9 items-center justify-center rounded-full bg-black text-white dark:bg-white dark:text-black"><span aria-hidden="true">✦</span></span>Fresh Blogs</a>
                <nav class="flex items-center gap-2 text-sm font-medium"><a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-[#333] hover:bg-black/5 dark:text-white/75 dark:hover:bg-white/10">Ana sayfa</a><a href="{{ route('login') }}" class="rounded-full bg-black px-4 py-2 text-white dark:bg-white dark:text-black">Giriş yap</a><button id="theme-toggle" type="button" class="rounded-full px-3 py-2 text-[#333] hover:bg-black/5 dark:text-white/75 dark:hover:bg-white/10" aria-label="Temayı değiştir">◐</button></nav>
            </div>
        </header>
        @yield('content')
    @endif

    <aside id="cookie-banner" class="fixed inset-x-4 bottom-4 z-20 mx-auto flex max-w-xl items-center justify-between gap-4 rounded-2xl border border-black/10 bg-white p-4 text-sm shadow-xl dark:border-white/10 dark:bg-black" hidden><p>Fresh Blogs, temel tercihlerini hatırlamak için çerez kullanır.</p><button id="cookie-accept" class="shrink-0 rounded-full bg-black px-4 py-2 text-xs font-semibold text-white dark:bg-white dark:text-black">Anladım</button></aside>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeButton = document.querySelector('#theme-toggle');
            themeButton?.addEventListener('click', () => { const dark = document.documentElement.classList.toggle('dark'); localStorage.theme = dark ? 'dark' : 'light'; });
            const banner = document.querySelector('#cookie-banner');
            if (!localStorage.getItem('freshblogs_cookie_notice')) banner?.removeAttribute('hidden');
            document.querySelector('#cookie-accept')?.addEventListener('click', () => { localStorage.setItem('freshblogs_cookie_notice', '1'); banner?.setAttribute('hidden', 'hidden'); });
        });
    </script>
</body>
</html>
