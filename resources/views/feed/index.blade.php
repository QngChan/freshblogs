@extends('layouts.fresh')

@section('title', 'Keşfet — Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div><span class="fb-mono-label">Fresh Blogs / Akış</span><h1 class="fb-page-title">Taze fikirler.</h1><p class="fb-page-lede">Bugün ne öğrenmek, ne üretmek veya neyin üzerine düşünmek istersin?</p></div>
            @auth<a href="{{ route('posts.create') }}" class="fb-button fb-button-primary">Yazı oluştur <span aria-hidden="true">＋</span></a>@endauth
        </header>

        <div class="fb-toolbar"><form method="GET" action="{{ route('feed') }}" class="fb-search-box"><label for="live-search" class="sr-only">Yazı ara</label><input id="live-search" name="q" value="{{ $filters['q'] }}" autocomplete="off" placeholder="Yazılarda ara..."><button type="submit" aria-label="Ara">↗</button></form><div class="fb-toolbar-links">@foreach ([['Yeni', 'new'], ['Gündem', 'hot'], ['En çok okunan', 'top']] as [$label, $value])<a href="{{ route('feed', array_filter(['sort' => $value, 'q' => $filters['q'], 'category' => $filters['category']])) }}" class="fb-toolbar-link {{ $filters['sort'] === $value ? 'is-active' : '' }}">{{ $label }}</a>@endforeach<a href="{{ route('archive') }}" class="fb-toolbar-link">Arşiv</a><a href="{{ route('trending') }}" class="fb-toolbar-link">Trendler</a></div></div>
        <div id="live-search-results" class="fb-search-results mt-3" hidden aria-live="polite"></div>

        <div class="fb-layout-grid">
            <section class="fb-main-column"><div id="feed-posts" class="fb-post-list">@forelse ($posts as $post) @include('feed.partials.cards', ['posts' => collect([$post])]) @empty<div class="fb-empty"><strong>Henüz eşleşen yazı yok.</strong><p>Arama kelimeni değiştir veya ilk yazıyı sen oluştur.</p></div>@endforelse</div>@if ($posts->hasMorePages())<button id="load-more" type="button" data-next-url="{{ $posts->nextPageUrl() }}" class="fb-button mx-auto mt-6">Daha fazla yükle <span aria-hidden="true">↓</span></button>@endif</section>
            <aside class="fb-side-column"><section class="fb-panel"><h2 class="fb-panel-title"><span>Konular</span><span class="fb-mono-label">{{ $categories->count() }} başlık</span></h2><div class="fb-tag-list">@foreach ($categories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="fb-tag">{{ $category->name }} <small>{{ $category->posts_count }}</small></a>@endforeach</div></section><section class="fb-panel"><span class="fb-mono-label">Yayın çağrısı</span><p class="mt-3 text-sm leading-6 text-[var(--fb-muted)]">Her kullanıcı kendi yazısını yayınlayabilir. İyi bir başlıkla başla, gerisini akışa bırak.</p>@auth<a href="{{ route('posts.create') }}" class="fb-inline-link mt-4 inline-block text-xs">Yazmaya başla ↗</a>@else<a href="{{ route('register') }}" class="fb-inline-link mt-4 inline-block text-xs">Hesap oluştur ↗</a>@endauth</section></aside>
        </div>
    </main>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('#live-search');
    const box = document.querySelector('#live-search-results');
    const escape = (value) => String(value).replace(/[&<>"']/g, (char) => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[char]));
    if (input && box) {
        let timer;
        input.addEventListener('input', () => { clearTimeout(timer); const query = input.value.trim(); if (query.length < 2) { box.hidden = true; box.innerHTML = ''; return; } timer = setTimeout(async () => { const response = await fetch('{{ route('search.posts') }}?q=' + encodeURIComponent(query), {headers: {Accept: 'application/json'}}); const payload = await response.json(); box.innerHTML = payload.data.length ? payload.data.map((item) => `<a class="marketing-search-result" href="${escape(item.url)}"><strong>${escape(item.title)}</strong><small>${escape(item.author)} · ${escape(item.excerpt)}</small></a>`).join('') : '<p class="p-3 text-sm text-[var(--fb-muted)]">Eşleşme yok.</p>'; box.hidden = false; }, 250); });
        document.addEventListener('click', (event) => { if (!box.contains(event.target) && event.target !== input) box.hidden = true; });
    }
    const more = document.querySelector('#load-more');
    const container = document.querySelector('#feed-posts');
    more?.addEventListener('click', async () => { more.disabled = true; more.textContent = 'Yükleniyor...'; const response = await fetch(more.dataset.nextUrl, {headers: {Accept: 'text/html'}}); container.insertAdjacentHTML('beforeend', await response.text()); const nextUrl = response.headers.get('X-Next-Url'); if (response.headers.get('X-Has-More') === '1' && nextUrl) { more.dataset.nextUrl = nextUrl; more.disabled = false; more.innerHTML = 'Daha fazla yükle <span aria-hidden="true">↓</span>'; } else { more.remove(); } });
});
</script>
@endpush
@endsection
