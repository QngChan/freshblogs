<!doctype html>
<html lang="tr" class="bg-[#f5f5f7] dark:bg-[#101312]">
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
<body class="min-h-svh bg-[#f5f5f7] font-sans text-[#1d1d1f] antialiased dark:bg-[#101312] dark:text-[#f5f7f5] {{ request()->routeIs('home') ? 'marketing-shell' : '' }}">
    <header class="border-b border-black/10 bg-white/80 backdrop-blur-xl dark:border-white/10 dark:bg-[#101312]/80">
        <div class="mx-auto flex min-h-16 w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-sm font-semibold tracking-tight">
                <span class="flex size-9 items-center justify-center rounded-full bg-[#0b6e4f] text-white"><span aria-hidden="true">✦</span></span>
                Fresh Blogs
            </a>
            @if (request()->routeIs('home'))
                <nav class="marketing-site-nav flex items-center gap-1 text-sm font-medium" aria-label="Ana menü">
                    <a href="#popular">Popüler</a>
                    <a href="#topics">Etiketler</a>
                    <a href="{{ route('feed') }}">Akış</a>
                    <a href="{{ route('about') }}">Hakkımızda</a>
                    @auth
                        <a href="{{ route('posts.create') }}" class="marketing-nav-cta">Yazı oluştur</a>
                    @else
                        <a href="{{ route('login') }}">Giriş yap</a>
                    @endauth
                    <button id="theme-toggle" type="button" aria-label="Temayı değiştir">◐</button>
                </nav>
            @else
            <nav class="flex items-center gap-2 text-sm font-medium">
                <a href="{{ route('feed') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Keşfet</a>
                @auth
                    <a href="{{ route('notifications.index') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Bildirimler</a>
                    <a href="{{ route('account.comments') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Yorumlarım</a>
                    <a href="{{ route('account.messages') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Mesajlarım</a>
                    <a href="{{ route('reading.saved') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Kayıtlar</a>
                    <a href="{{ route('account.export') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Verilerim</a>
                    <a href="{{ route('account.sessions') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Oturumlar</a>
                    <a href="{{ route('profile.edit') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">Ayarlar</a>
                    <a href="{{ route('contact.create') }}" class="hidden rounded-full px-4 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex">İletişim</a>
                    <a href="{{ route('posts.create') }}" class="rounded-full bg-[#0b6e4f] px-4 py-2 text-white hover:bg-[#095d43]">Yazı oluştur</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-full px-3 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10">Çıkış</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-[#1d1d1f] px-4 py-2 text-white dark:bg-white dark:text-[#101312]">Giriş yap</a>
                @endauth
                <button id="theme-toggle" type="button" class="hidden rounded-full px-3 py-2 text-[#515154] hover:bg-black/5 dark:text-[#a9b2ae] dark:hover:bg-white/10 sm:inline-flex" aria-label="Temayı değiştir">◐</button>
            </nav>
            @endif
        </div>
    </header>
    @if (session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-10"><div class="rounded-2xl bg-[#0b6e4f]/10 px-4 py-3 text-sm font-medium text-[#0b6e4f] dark:text-[#63d8b5]">{{ session('success') }}</div></div>
    @endif
    @yield('content')
    <aside id="cookie-banner" class="fixed inset-x-4 bottom-4 z-20 mx-auto flex max-w-xl items-center justify-between gap-4 rounded-2xl border border-black/10 bg-white p-4 text-sm shadow-xl" hidden><p class="text-[#515154]">Fresh Blogs, temel tercihlerini hatırlamak için çerez kullanır.</p><button id="cookie-accept" class="shrink-0 rounded-full bg-[#1d1d1f] px-4 py-2 text-xs font-semibold text-white">Anladım</button></aside>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeButton = document.querySelector('#theme-toggle');
            themeButton?.addEventListener('click', () => {
                const dark = document.documentElement.classList.toggle('dark');
                localStorage.theme = dark ? 'dark' : 'light';
            });
            const banner = document.querySelector('#cookie-banner');
            if (!localStorage.getItem('freshblogs_cookie_notice')) banner?.removeAttribute('hidden');
            document.querySelector('#cookie-accept')?.addEventListener('click', () => { localStorage.setItem('freshblogs_cookie_notice', '1'); banner?.setAttribute('hidden', 'hidden'); });
        });
    </script>
</body>
</html>
