@extends('layouts.fresh')

@section('title', 'Görünüm ayarları · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Kişiselleştirme / Görünüm</span><h1 class="fb-page-title">Görünüm ayarları.</h1><p class="fb-page-lede">Fresh Blogs’un açık veya koyu görünümünü seç.</p></div></header><div class="fb-choice-grid"><button type="button" data-theme-choice="light" class="fb-choice"><span class="fb-mono-label">DAY / 01</span><strong>Açık</strong><span>Gündüz görünümü</span></button><button type="button" data-theme-choice="dark" class="fb-choice"><span class="fb-mono-label">NIGHT / 02</span><strong>Koyu</strong><span>Gece görünümü</span></button><button type="button" data-theme-choice="system" class="fb-choice"><span class="fb-mono-label">AUTO / 03</span><strong>Sistem</strong><span>Cihaz tercihini kullan</span></button></div></main>
@endsection

@push('scripts')<script>document.querySelectorAll('[data-theme-choice]').forEach((button) => button.addEventListener('click', () => { const choice = button.dataset.themeChoice; if (choice === 'system') { localStorage.removeItem('theme'); document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches); } else { localStorage.theme = choice; document.documentElement.classList.toggle('dark', choice === 'dark'); } }));</script>@endpush
