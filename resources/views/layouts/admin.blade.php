<!doctype html>
<html lang="tr" class="bg-[#f5f5f7]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fresh Blogs Yönetim')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-svh bg-[#f5f5f7] text-[#1d1d1f] antialiased">
    <div class="mx-auto flex min-h-svh max-w-[1600px] flex-col lg:flex-row">
        <aside class="border-b border-black/10 bg-white p-5 lg:min-h-svh lg:w-64 lg:border-b-0 lg:border-r">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">Fresh Blogs</a>
            <p class="mt-1 text-xs text-[#6e6e73]">Yönetim merkezi</p>
            <nav class="mt-8 grid gap-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Genel bakış</a>
                <a href="{{ route('admin.posts.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Yazılar</a>
                <a href="{{ route('admin.categories.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Kategoriler</a>
                <a href="{{ route('admin.moderation.reports.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Moderasyon</a>
                <a href="{{ route('admin.comments.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Yorumlar</a>
                @if (auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.announcements.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Duyurular</a>
                    <a href="{{ route('admin.contact-messages.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">İletişim mesajları</a>
                    <a href="{{ route('admin.settings.edit') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Site ayarları</a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Etkinlik günlüğü</a>
                    <a href="{{ route('admin.logs.index') }}" class="rounded-xl px-3 py-2 hover:bg-black/5">Hata kayıtları</a>
                @endif
            </nav>
            <a href="{{ route('feed') }}" class="mt-8 inline-flex text-sm text-[#0b6e4f]">Akışa dön →</a>
        </aside>
        <main class="min-w-0 flex-1 p-5 sm:p-8 lg:p-10">
            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-[#0b6e4f]/10 px-4 py-3 text-sm font-medium text-[#0b6e4f]">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
