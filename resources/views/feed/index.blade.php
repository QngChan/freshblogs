@extends('layouts.fresh')

@section('title', 'Keşfet — Fresh Blogs')

@section('content')
<main class="min-h-[calc(100svh-65px)] px-4 py-8 sm:px-6 lg:px-10">
    <div class="mx-auto grid w-full max-w-7xl gap-8 lg:grid-cols-[minmax(0,1fr)_280px]">
        <section class="min-w-0">
            <header class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"><div><p class="mb-2 text-sm font-medium text-[#0b6e4f]">Fresh Blogs</p><h1 class="text-4xl font-semibold tracking-[-0.05em]">Taze fikirler.</h1><p class="mt-3 max-w-xl text-sm leading-6 text-[#515154]">Bugün ne öğrenmek, ne üretmek veya neyin üzerine düşünmek istersin?</p></div><a href="{{ route('posts.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#0b6e4f] px-5 text-sm font-semibold text-white">Yazı oluştur</a></header>
            <div class="relative mb-5"><form method="GET" action="{{ route('feed') }}" class="flex gap-2"><label class="flex min-h-12 flex-1 items-center gap-3 rounded-2xl border border-black/10 bg-white px-4"><span aria-hidden="true">⌕</span><span class="sr-only">Yazı ara</span><input id="live-search" name="q" value="{{ $filters['q'] }}" autocomplete="off" placeholder="Yazılarda ara" class="w-full bg-transparent text-sm outline-none placeholder:text-[#8e8e93]"></label><button class="min-h-12 rounded-2xl bg-[#1d1d1f] px-5 text-sm font-semibold text-white">Ara</button></form><div id="live-search-results" class="absolute z-10 mt-2 hidden w-full overflow-hidden rounded-2xl border border-black/10 bg-white p-2 shadow-xl" aria-live="polite"></div></div>
            <div class="mb-5 flex flex-wrap gap-2">@foreach ([['Yeni', 'new'], ['Gündem', 'hot'], ['En çok okunan', 'top']] as [$label, $value])<a href="{{ route('feed', array_filter(['sort' => $value, 'q' => $filters['q'], 'category' => $filters['category']])) }}" class="rounded-full px-4 py-2 text-sm font-medium {{ $filters['sort'] === $value ? 'bg-[#1d1d1f] text-white' : 'text-[#515154] hover:bg-black/5' }}">{{ $label }}</a>@endforeach<a href="{{ route('archive') }}" class="rounded-full px-4 py-2 text-sm font-medium text-[#515154] hover:bg-black/5">Arşiv</a><a href="{{ route('trending') }}" class="rounded-full px-4 py-2 text-sm font-medium text-[#515154] hover:bg-black/5">Trendler</a></div>
            <div id="feed-posts" class="grid gap-4">@forelse ($posts as $post) @include('feed.partials.cards', ['posts' => collect([$post])]) @empty<div class="rounded-3xl border border-black/10 bg-white p-10 text-center"><p class="font-semibold">Henüz eşleşen yazı yok.</p><p class="mt-2 text-sm text-[#515154]">Arama kelimeni değiştir veya ilk yazıyı sen oluştur.</p></div>@endforelse</div>
            @if ($posts->hasMorePages())<button id="load-more" type="button" data-next-url="{{ $posts->nextPageUrl() }}" class="mx-auto mt-6 block min-h-11 rounded-full border border-black/10 bg-white px-5 text-sm font-semibold">Daha fazla yükle</button>@endif
        </section>
        <aside class="hidden lg:block"><div class="sticky top-8 rounded-3xl border border-black/10 bg-white p-5"><h2 class="font-semibold">Konular</h2><div class="mt-4 flex flex-wrap gap-2">@foreach ($categories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="rounded-full bg-black/5 px-3 py-2 text-xs font-medium text-[#515154]">{{ $category->name }}</a>@endforeach</div><div class="mt-8 border-t border-black/10 pt-5 text-sm leading-6 text-[#515154]"><p class="font-semibold text-[#1d1d1f]">Kendi fikrini paylaş.</p><p class="mt-2">Her kullanıcı kendi yazısını yayınlayabilir. İyi bir başlıkla başla, gerisini akışa bırak.</p></div></div></aside>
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
        input.addEventListener('input', () => { clearTimeout(timer); const query = input.value.trim(); if (query.length < 2) { box.classList.add('hidden'); box.innerHTML = ''; return; } timer = setTimeout(async () => { const response = await fetch('{{ route('search.posts') }}?q=' + encodeURIComponent(query), {headers: {Accept: 'application/json'}}); const payload = await response.json(); box.innerHTML = payload.data.length ? payload.data.map((item) => `<a href="${escape(item.url)}" class="block rounded-xl px-3 py-2 hover:bg-black/5"><span class="block text-sm font-semibold">${escape(item.title)}</span><span class="mt-1 block text-xs text-[#6e6e73]">${escape(item.author)} · ${escape(item.excerpt)}</span></a>`).join('') : '<p class="px-3 py-2 text-sm text-[#6e6e73]">Eşleşme yok.</p>'; box.classList.remove('hidden'); }, 250); });
        document.addEventListener('click', (event) => { if (!box.contains(event.target) && event.target !== input) box.classList.add('hidden'); });
    }
    const more = document.querySelector('#load-more');
    const container = document.querySelector('#feed-posts');
    more?.addEventListener('click', async () => { more.disabled = true; more.textContent = 'Yükleniyor...'; const response = await fetch(more.dataset.nextUrl, {headers: {Accept: 'text/html'}}); container.insertAdjacentHTML('beforeend', await response.text()); const nextUrl = response.headers.get('X-Next-Url'); if (response.headers.get('X-Has-More') === '1' && nextUrl) { more.dataset.nextUrl = nextUrl; more.disabled = false; more.textContent = 'Daha fazla yükle'; } else { more.remove(); } });
});
</script>
@endpush
@endsection
