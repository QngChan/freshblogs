@extends('layouts.fresh')

@php
    $heading = $activeTag ? '#'.$activeTag->name : ($activeCategory?->name ?? 'Yazılar');
    $hasFilter = $filters['q'] !== '' || $filters['category'] !== '' || $filters['tag'] !== '';
@endphp

@section('title', ($hasFilter ? ($filters['q'] !== '' ? '“'.$filters['q'].'” araması' : $heading) : 'Yazılar').' — Fresh Blogs')
@section('canonical', route('feed', array_filter(['category' => $filters['category'], 'tag' => $filters['tag']])))
@if ($filters['q'] !== '')
    @section('robots', 'noindex,follow')
@endif

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">{{ $heading }}</h1><p class="fb-page-lede">{{ $activeCategory?->description ?: 'Fresh Blogs yazarlarının yayınladığı tüm yazılar.' }}</p></div>
            @auth<a href="{{ route('posts.create') }}" class="fb-button fb-button-primary">Yazı oluştur</a>@endauth
        </header>

        <div class="fb-toolbar">
            <form method="GET" action="{{ route('feed') }}" class="fb-search-box" role="search">
                @foreach (['category', 'tag'] as $name)
                    @if ($filters[$name] !== '')<input type="hidden" name="{{ $name }}" value="{{ $filters[$name] }}">@endif
                @endforeach
                @if ($filters['sort'] !== 'new')<input type="hidden" name="sort" value="{{ $filters['sort'] }}">@endif
                <label for="live-search" class="sr-only">Yazı ara</label>
                <input id="live-search" name="q" type="search" value="{{ $filters['q'] }}" maxlength="100" autocomplete="off" placeholder="Yazılarda ara...">
                <button type="submit" aria-label="Ara"><x-icon name="search" /></button>
                <div id="live-search-results" class="fb-search-results" hidden aria-live="polite"></div>
            </form>
            <nav class="fb-toolbar-links" aria-label="Sıralama">
                @foreach (['new' => 'Yeni', 'hot' => 'Gündem', 'top' => 'En çok okunan'] as $value => $label)
                    <a href="{{ route('feed', array_filter([...$filters, 'sort' => $value])) }}" class="fb-toolbar-link {{ $filters['sort'] === $value ? 'is-active' : '' }}" @if ($filters['sort'] === $value) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
                <a href="{{ route('archive') }}" class="fb-toolbar-link">Arşiv</a>
            </nav>
        </div>

        @if ($hasFilter)
            <p class="fb-filter-status">
                <span><strong>{{ $posts->total() }}</strong> yazı bulundu {{ collect([$filters['q'] !== '' ? '“'.$filters['q'].'”' : null, $activeCategory?->name, $activeTag ? '#'.$activeTag->name : null])->filter()->map(fn ($label) => '· '.$label)->implode(' ') }}</span>
                <a href="{{ route('feed') }}" class="fb-inline-link">Filtreyi temizle</a>
            </p>
        @endif

        <div class="fb-layout-grid">
            <section class="fb-main-column" aria-label="Yazılar">
                <div id="feed-posts" class="fb-post-list">
                    @if ($posts->isEmpty())
                        <div class="fb-empty"><strong>Eşleşen yazı yok.</strong><p>Arama kelimeni değiştir, filtreyi temizle veya bu konudaki ilk yazıyı sen oluştur.</p></div>
                    @else
                        @include('feed.partials.cards')
                    @endif
                </div>
                @if ($posts->hasMorePages())
                    <button id="load-more" type="button" data-next-url="{{ $posts->nextPageUrl() }}" class="fb-button fb-load-more">Daha fazla yükle</button>
                @endif
            </section>
            <aside class="fb-side-column">
                <section class="fb-panel">
                    <h2 class="fb-panel-title"><span>Konular</span><span class="fb-label">{{ $categories->count() }} başlık</span></h2>
                    <div class="fb-tag-list">@foreach ($categories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="fb-tag {{ $filters['category'] === $category->slug ? 'is-active' : '' }}">{{ $category->name }} <small>{{ $category->posts_count }}</small></a>@endforeach</div>
                </section>
                @if ($tags->isNotEmpty())
                    @php($mostUsed = $tags->max('posts_count'))
                    <section class="fb-panel">
                        <h2 class="fb-panel-title"><span>Etiketler</span></h2>
                        <div class="fb-tag-cloud">@foreach ($tags as $tag)<a href="{{ route('feed', ['tag' => $tag->slug]) }}" class="{{ $filters['tag'] === $tag->slug ? 'is-active' : '' }}" style="font-size: {{ round(0.78 + 0.62 * $tag->posts_count / $mostUsed, 2) }}rem" title="{{ $tag->posts_count }} yazı">#{{ $tag->name }}</a>@endforeach</div>
                    </section>
                @endif
                <section class="fb-panel">
                    <h2 class="fb-panel-title"><span>Sen de yaz</span></h2>
                    <p class="mt-3 text-sm leading-6 text-[var(--fb-muted)]">Üye olan herkes yazı yayınlayabilir. Önce taslak kaydedip sonra yayınlayabilirsin.</p>
                    @auth<a href="{{ route('posts.create') }}" class="fb-inline-link mt-4 inline-block text-xs">Yazmaya başla</a>@else<a href="{{ route('register') }}" class="fb-inline-link mt-4 inline-block text-xs">Hesap oluştur</a>@endauth
                    <a href="{{ route('rss') }}" class="fb-inline-link mt-4 ml-4 inline-block text-xs">RSS</a>
                </section>
            </aside>
        </div>
    </main>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('#live-search');
    const box = document.querySelector('#live-search-results');
    const escape = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => `&#${char.charCodeAt(0)};`);
    let timer;

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const query = input.value.trim();
        if (query.length < 2) { box.hidden = true; return; }
        timer = setTimeout(async () => {
            const response = await fetch('{{ route('search.posts') }}?q=' + encodeURIComponent(query), {headers: {Accept: 'application/json'}});
            if (!response.ok || input.value.trim() !== query) return;
            const {data} = await response.json();
            box.innerHTML = data.length
                ? data.map((item) => `<a class="fb-search-result" href="${escape(item.url)}"><strong>${escape(item.title)}</strong><small>${escape(item.author)} · ${escape(item.excerpt)}</small></a>`).join('')
                : '<p class="fb-search-none">Eşleşme yok.</p>';
            box.hidden = false;
        }, 250);
    });
    document.addEventListener('click', (event) => { if (!box.contains(event.target) && event.target !== input) box.hidden = true; });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') box.hidden = true; });

    const more = document.querySelector('#load-more');
    more?.addEventListener('click', async () => {
        more.disabled = true;
        more.textContent = 'Yükleniyor...';
        try {
            const response = await fetch(more.dataset.nextUrl);
            if (!response.ok) throw new Error();
            document.querySelector('#feed-posts').insertAdjacentHTML('beforeend', await response.text());
            more.dataset.nextUrl = response.headers.get('X-Next-Url');
            if (response.headers.get('X-Has-More') !== '1') { more.remove(); return; }
            more.textContent = 'Daha fazla yükle';
        } catch {
            more.textContent = 'Yüklenemedi, tekrar dene';
        }
        more.disabled = false;
    });

    // Sonsuz kaydırma: düğme görünür olunca kendiliğinden yükler; düğme klavye kullanıcıları için kalır.
    if (more) {
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting || more.disabled) return;
            more.click();
            observer.unobserve(more);
        }, {rootMargin: '200px'});
        observer.observe(more);
        new MutationObserver(() => { if (!more.disabled && more.isConnected && !more.textContent.includes('tekrar')) observer.observe(more); })
            .observe(more, {attributes: true, attributeFilter: ['disabled']});
    }
});
</script>
@endpush
@endsection
