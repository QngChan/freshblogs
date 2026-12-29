<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.partials.seo')
    @fonts
    @vite('resources/css/app.css')
    @include('layouts.partials.preferences')
</head>
<body class="fb-body {{ request()->routeIs('home') ? 'fb-marketing-body' : '' }}">
    @includeWhen(session()->has('impersonator_id'), 'layouts.partials.impersonation')
    @if (request()->routeIs('home') || auth()->guest())
        <header class="fb-public-nav {{ request()->routeIs('home') ? '' : 'fb-public-nav-compact' }}">
            <a href="{{ route('home') }}" class="fb-wordmark" aria-label="Fresh Blogs ana sayfa">@include('layouts.partials.brand')</a>
            <nav id="fb-menu" class="fb-public-links" aria-label="Ana menü">
                @if (request()->routeIs('home'))
                    <a href="#popular">Beğenilenler</a>
                    <a href="#topics">Konular</a>
                @else
                    <a href="{{ route('home') }}">Ana sayfa</a>
                @endif
                <a href="{{ route('feed') }}">Yazılar</a>
                <a href="{{ route('archive') }}">Arşiv</a>
                <a href="{{ route('about') }}">Hakkımızda</a>
                <a href="{{ route('contact.create') }}">İletişim</a>
                @guest<a href="{{ route('register') }}">Kayıt ol</a>@endguest
            </nav>
            <div class="fb-public-actions">
                @auth
                    <a class="fb-nav-action" href="{{ route('dashboard') }}">Kontrol merkezi</a>
                @else
                    <a class="fb-nav-action" href="{{ route('login') }}">Giriş yap</a>
                @endauth
                <button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir"><x-icon name="contrast" /></button>
                <button type="button" data-menu-toggle class="fb-menu-toggle" aria-controls="fb-menu" aria-expanded="false" aria-label="Menüyü aç veya kapat"><span aria-hidden="true"></span></button>
            </div>
        </header>
        @include('layouts.partials.notices')
        @yield('content')
    @else
        <div class="fb-app-shell">
            <aside id="fb-menu" class="fb-sidebar" aria-label="Uygulama menüsü">
                <div class="fb-sidebar-inner">
                    
                    <a href="{{ route('dashboard') }}" class="fb-wordmark" aria-label="Fresh Blogs kontrol merkezi">@include('layouts.partials.brand')</a>
                    <div class="fb-account-chip"><span class="fb-avatar">{{ str(mb_substr(auth()->user()->name, 0, 1))->upper() }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span></div>
                    <nav class="fb-side-nav" aria-label="Hesap menüsü">
                        <p class="fb-nav-label">Çalışma alanı</p>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}"><x-icon name="home" /><span>Kontrol merkezi</span></a>
                        <a href="{{ route('feed') }}" class="{{ request()->routeIs('feed') ? 'is-active' : '' }}"><x-icon name="compass" /><span>Yazılar</span></a>
                        <a href="{{ route('archive') }}" class="{{ request()->routeIs('archive') ? 'is-active' : '' }}"><x-icon name="archive" /><span>Arşiv</span></a>
                        <a href="{{ route('posts.create') }}" class="{{ request()->routeIs('posts.create') || request()->routeIs('posts.edit') ? 'is-active' : '' }}"><x-icon name="pen" /><span>Yeni yazı</span></a>
                        <a href="{{ route('reading.saved') }}" class="{{ request()->routeIs('reading.*') ? 'is-active' : '' }}"><x-icon name="list" /><span>Okuma listesi</span></a>
                        <p class="fb-nav-label">İletişim</p>
                        <a href="{{ route('account.comments') }}" class="{{ request()->routeIs('account.comments') ? 'is-active' : '' }}"><x-icon name="comment" /><span>Yorumlarım</span></a>
                        <a href="{{ route('account.messages') }}" class="{{ request()->routeIs('account.messages') ? 'is-active' : '' }}"><x-icon name="mail" /><span>Mesajlarım</span></a>
                        <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'is-active' : '' }}"><x-icon name="bell" /><span>Bildirimler</span>@if ($unreadNotifications)<em class="fb-badge" aria-label="{{ $unreadNotifications }} okunmamış bildirim">{{ min($unreadNotifications, 99) }}</em>@endif</a>
                        <p class="fb-nav-label">Hesap</p>
                        <a href="{{ route('account.sessions') }}" class="{{ request()->routeIs('account.sessions*') ? 'is-active' : '' }}"><x-icon name="device" /><span>Oturumlar</span></a>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'is-active' : '' }}"><x-icon name="settings" /><span>Ayarlar</span></a>
                        @if (auth()->user()->canManageContent())
                            <a href="{{ route('admin.dashboard') }}"><x-icon name="shield" /><span>Yönetim paneli</span></a>
                        @endif
                    </nav>
                    <div class="fb-sidebar-footer">
                        <button type="button" data-theme-toggle class="fb-sidebar-control"><x-icon name="contrast" /> Tema değiştir</button>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="fb-sidebar-control"><x-icon name="logout" /> Çıkış yap</button></form>
                    </div>
                </div>
            </aside>
            <div class="fb-app-main">
                <div class="fb-mobile-bar">
                    <a href="{{ route('dashboard') }}" class="fb-wordmark">@include('layouts.partials.brand')</a>
                    <div class="fb-public-actions">
                        <button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir"><x-icon name="contrast" /></button>
                        <button type="button" data-menu-toggle class="fb-menu-toggle {{ $unreadNotifications ? 'has-unread' : '' }}" aria-controls="fb-menu" aria-expanded="false" aria-label="Menüyü aç veya kapat"><span aria-hidden="true"></span></button>
                    </div>
                </div>
                @include('layouts.partials.notices')
                @yield('content')
            </div>
        </div>
    @endif

    <aside id="cookie-banner" class="fb-cookie" hidden><p>Fresh Blogs, temel tercihlerini hatırlamak için çerez kullanır. <a href="{{ route('privacy') }}" class="fb-inline-link">Aydınlatma metni</a></p><button id="cookie-accept" type="button">Anladım</button></aside>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => {
                const dark = document.documentElement.classList.toggle('dark');
                localStorage.theme = dark ? 'dark' : 'light';
            }));
            const menuButton = document.querySelector('[data-menu-toggle]');
            const setMenu = (open) => {
                document.body.classList.toggle('fb-menu-open', open);
                menuButton?.setAttribute('aria-expanded', String(open));
            };
            menuButton?.addEventListener('click', () => setMenu(!document.body.classList.contains('fb-menu-open')));
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenu(false); });
            document.querySelectorAll('#fb-menu a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
            const banner = document.querySelector('#cookie-banner');
            if (!localStorage.getItem('freshblogs_cookie_notice')) banner?.removeAttribute('hidden');
            document.querySelector('#cookie-accept')?.addEventListener('click', () => { localStorage.setItem('freshblogs_cookie_notice', '1'); banner?.setAttribute('hidden', 'hidden'); });
        });
    </script>
</body>
</html>
