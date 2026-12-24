@extends('layouts.fresh')

@php
    $editorialImages = [
        'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=1200&q=85',
    ];
@endphp

@section('title', 'Fresh Blogs — Fikirlerin yeni akışı')

@section('content')
    <main class="fb-landing marketing-page">
        <section class="fb-landing-hero">
            <div class="fb-landing-inner">
                <div class="fb-landing-meta"><span>Fresh Blogs / 01</span><span>Technology · Design · Productivity</span><span class="hidden sm:inline">İstanbul · Türkiye</span></div>
                <div class="fb-landing-hero-grid">
                    <div data-reveal>
                        <span class="fb-landing-kicker">Sakin bir yayın alanı</span>
                        <h1 class="fb-landing-title">Düşün.<br><em>Üret.</em><br>Paylaş.</h1>
                        <p class="fb-landing-intro">İyi fikirlerin kaybolmadığı; meraklı insanların yazdığı, okuduğu ve birlikte geliştirdiği yeni nesil blog akışı.</p>
                        <div class="fb-landing-actions"><a href="{{ route('feed') }}" class="fb-action fb-action-primary">Akışı keşfet <span aria-hidden="true">↗</span></a><a href="{{ route('register') }}" class="fb-action">Kendi yazını yayınla</a></div>
                    </div>
                    <div class="fb-hero-side">
                        <aside class="fb-signal-panel" data-reveal data-reveal-delay="0.12" aria-label="Fresh Blogs canlı sinyali">
                            <div class="fb-signal-status"><span>LIVE / 24</span><strong>Fikir sinyali aktif</strong></div>
                            <div class="fb-mascot" data-mascot role="img" aria-label="Fresh Blogs fikir maskotu"><span class="marketing-mascot-eye"></span></div>
                            <div class="absolute right-4 bottom-4 left-4 flex items-center justify-between font-mono text-[10px] uppercase tracking-[0.14em] text-[var(--fb-muted)]"><span>Mouse ile keşfet</span><span>● 100%</span></div>
                        </aside>
                        <div class="fb-hero-popular" data-reveal data-reveal-delay="0.2" aria-label="Hero en popüler yazılar">
                            <div class="fb-hero-popular-head"><span>En popüler yazılar</span><span>Top / 03</span></div>
                            @foreach ($popularPosts->take(3) as $post)
                                <a href="{{ route('posts.show', $post) }}" class="fb-hero-popular-row"><b>0{{ $loop->iteration }}</b><span><strong>{{ $post->title }}</strong><small>{{ $post->author->name }} · {{ $post->read_time_minutes }} dk</small></span><span aria-hidden="true">↗</span></a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="fb-landing-foot"><a href="#popular" class="fb-scroll-marker text-[var(--fb-muted)] no-underline"><span>Kaydır</span><i></i><span aria-hidden="true">↓</span></a><span>Her hafta yeni bir bakış açısı</span></div>
            </div>
        </section>

        <section id="popular" class="fb-landing-section">
            <div class="fb-landing-section-head" data-reveal>
                <span class="fb-mono-label">02 / Editoryal seçki</span>
                <h2 class="fb-section-title">Şu an en çok<br><em>okunanlar.</em></h2>
            </div>
            <div class="fb-popular-list" data-reveal>
                @forelse ($popularPosts as $post)
                    <a href="{{ route('posts.show', $post) }}" class="fb-popular-row"><span class="fb-popular-number">0{{ $loop->iteration }}</span><span class="fb-popular-title">{{ $post->title }}</span><span class="fb-popular-meta">{{ $post->author->name }} · {{ $post->read_time_minutes }} dk</span><span class="fb-popular-arrow" aria-hidden="true">↗</span></a>
                @empty
                    <p class="py-8 text-sm text-[var(--fb-muted)]">İlk popüler yazılar burada görünecek.</p>
                @endforelse
            </div>
        </section>

        <section class="fb-cover-marquee" aria-label="Öne çıkan blog kapakları">
            <div class="fb-cover-track">
                @foreach (range(1, 2) as $group)
                    <div class="fb-cover-group" aria-hidden="{{ $group === 2 ? 'true' : 'false' }}">
                        @forelse ($popularPosts as $post)
                            <a href="{{ route('posts.show', $post) }}" class="fb-cover-card"><img src="{{ $post->cover_image ? \Illuminate\Support\Facades\Storage::url($post->cover_image) : $editorialImages[($loop->index + $group - 1) % count($editorialImages)] }}" alt="{{ $post->title }}" loading="lazy"><span class="fb-cover-overlay"><small>Fresh selection</small><strong>{{ $post->title }}</strong></span></a>
                        @empty
                            <a href="{{ route('feed') }}" class="fb-cover-card"><span class="fb-cover-placeholder"></span><span class="fb-cover-overlay"><small>Fresh Blogs</small><strong>Yeni fikirleri keşfet</strong></span></a>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </section>

        <section id="topics" class="fb-landing-section">
            <div class="fb-landing-section-head" data-reveal>
                <span class="fb-mono-label">03 / Konu haritası</span>
                <div><h2 class="fb-section-title">Merakının<br><em>koordinatlarını</em> bul.</h2><div class="fb-topic-grid mt-8">@forelse ($popularCategories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="fb-topic-link"><span>{{ $category->name }}</span><small>{{ $category->posts_count }}</small></a>@empty<a href="{{ route('feed') }}" class="fb-topic-link">Tüm yazılar ↗</a>@endforelse</div></div>
            </div>
        </section>

        <section class="fb-landing-section">
            <form method="GET" action="{{ route('feed') }}" class="fb-landing-search" data-home-search data-search-url="{{ route('search.posts') }}">
                <label for="home-search" class="sr-only">Blog yazılarında ara</label>
                <input id="home-search" name="q" type="search" autocomplete="off" placeholder="Bir fikir, konu veya yazı ara...">
                <button type="submit" aria-label="Blog yazılarında ara">↗</button>
                <div id="home-search-results" class="fb-search-results" hidden></div>
            </form>
        </section>

        <section class="fb-landing-section fb-landing-statement">
            <div class="fb-landing-section-head" data-reveal><span class="fb-mono-label">04 / Fresh Blogs</span><div><p class="fb-statement-copy">Büyük fikirler, onları paylaşacak <em>alan</em> bulduğunda büyür.</p><p class="mt-8 max-w-lg text-sm leading-7 text-white/60">Hızlı tüketilen içeriklerin arasında durup düşünmek için küçük ama iyi tasarlanmış bir yayın alanı.</p></div></div>
        </section>

        <section class="fb-landing-section">
            <div class="fb-metrics" data-reveal>
                @foreach ([['value' => $metrics['posts'], 'label' => 'Yayınlanmış yazı'], ['value' => $metrics['authors'], 'label' => 'Aktif yazar'], ['value' => $metrics['categories'], 'label' => 'Keşfedilecek kategori']] as $metric)
                    <div class="fb-metric"><strong>{{ number_format($metric['value'], 0, ',', '.') }}</strong><span>{{ $metric['label'] }}</span></div>
                @endforeach
            </div>
        </section>

        <section class="fb-landing-section fb-landing-cta" data-reveal><span class="fb-mono-label">05 / Sıra sende</span><h2 class="fb-section-title mx-auto mt-5 max-w-3xl">Fikrini akışa<br><em>bırak.</em></h2><a href="{{ route('register') }}" class="fb-action fb-action-primary mt-10">Yazmaya başla <span aria-hidden="true">↗</span></a></section>
    </main>
@endsection

@push('scripts')
    @vite('resources/js/marketing-home.js')
@endpush
