@php
    $isAdmin = auth()->user()->hasRole('admin');
    $navigation = [
        'İçerik' => [
            ['Genel bakış', 'admin.dashboard', 'admin.dashboard', 0, 'home'],
            ['Yazılar', 'admin.posts.index', 'admin.posts.*', 0, 'pen'],
            ['Kategoriler', 'admin.categories.index', 'admin.categories.*', 0, 'folder'],
        ],
        'Topluluk' => [
            ['Raporlar', 'admin.moderation.reports.index', 'admin.moderation.*', $openReportCount, 'flag'],
            ['Yorumlar', 'admin.comments.index', 'admin.comments.*', 0, 'comment'],
            ['Yasaklı kelimeler', 'admin.banned-words.edit', 'admin.banned-words.*', 0, 'ban'],
        ],
        ...($isAdmin ? ['Sistem' => [
            ['Kullanıcılar', 'admin.users.index', 'admin.users.*', 0, 'users'],
            ['Duyurular', 'admin.announcements.index', 'admin.announcements.*', 0, 'megaphone'],
            ['İletişim', 'admin.contact-messages.index', 'admin.contact-messages.*', $openMessageCount, 'mail'],
            ['Site ayarları', 'admin.settings.edit', 'admin.settings.*', 0, 'settings'],
            ['Etkinlik günlüğü', 'admin.activity-logs.index', 'admin.activity-logs.*', 0, 'history'],
            ['Hata kayıtları', 'admin.logs.index', 'admin.logs.*', 0, 'bug'],
        ]] : []),
    ];
@endphp
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Fresh Blogs / Yönetim')</title>
    @include('layouts.partials.icons')
    @fonts
    @vite('resources/css/app.css')
    @include('layouts.partials.preferences')
</head>
<body class="fb-body">
    @includeWhen(session()->has('impersonator_id'), 'layouts.partials.impersonation')
    <a href="#admin-content" class="fb-skip-link">İçeriğe geç</a>
    <div class="fb-admin-shell">
        <aside id="fb-menu" class="fb-admin-sidebar">
            <div class="fb-sidebar-topline"><span>Yönetim</span><span>{{ $isAdmin ? 'Yönetici' : 'Editör' }}</span></div>
            <a href="{{ route('home') }}" class="fb-wordmark">@include('layouts.partials.brand')</a>
            <div class="fb-account-chip"><span class="fb-avatar">{{ str(mb_substr(auth()->user()->name, 0, 1))->upper() }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span></div>
            <nav class="fb-side-nav" aria-label="Yönetim menüsü">
                @foreach ($navigation as $group => $links)
                    <p class="fb-nav-label">{{ $group }}</p>
                    @foreach ($links as [$label, $route, $pattern, $badge, $icon])
                        <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)]) @if (request()->routeIs($pattern)) aria-current="page" @endif>
                            <x-icon :name="$icon" /><span>{{ $label }}</span>
                            @if ($badge > 0)<em class="fb-nav-badge" title="{{ $badge }} bekleyen">{{ $badge > 99 ? '99+' : $badge }}</em>@endif
                        </a>
                    @endforeach
                @endforeach
            </nav>
            <div class="fb-sidebar-footer">
                <button type="button" data-theme-toggle class="fb-sidebar-control"><x-icon name="contrast" /> Tema değiştir</button>
                <a href="{{ route('dashboard') }}" class="fb-sidebar-control"><x-icon name="arrow-left" /> Siteye dön</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="fb-sidebar-control"><x-icon name="logout" /> Çıkış yap</button></form>
            </div>
        </aside>
        <main class="fb-admin-main" id="admin-content">
            <div class="fb-admin-mobile-bar">
                <a href="{{ route('admin.dashboard') }}" class="fb-wordmark">@include('layouts.partials.brand')</a>
                <button type="button" data-menu-toggle class="fb-menu-toggle {{ $openMessageCount + $openReportCount > 0 ? 'has-unread' : '' }}" aria-controls="fb-menu" aria-expanded="false" aria-label="Menüyü aç veya kapat"><span aria-hidden="true"></span></button>
            </div>
            @if (session('success'))
                <div class="fb-flash fb-flash-success" role="status"><x-icon name="check" />{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="fb-flash fb-flash-error" role="alert"><x-icon name="alert" />{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="fb-flash fb-flash-error" role="alert"><x-icon name="alert" />{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
    <script>
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            localStorage.theme = dark ? 'dark' : 'light';
        }));

        const menuButton = document.querySelector('[data-menu-toggle]');
        const setMenu = (open) => {
            document.body.classList.toggle('fb-menu-open', open);
            menuButton.setAttribute('aria-expanded', String(open));
        };
        menuButton.addEventListener('click', () => setMenu(!document.body.classList.contains('fb-menu-open')));
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenu(false); });

        document.querySelectorAll('form[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => {
            if (!confirm(form.dataset.confirm)) event.preventDefault();
        }));
    </script>
</body>
</html>
