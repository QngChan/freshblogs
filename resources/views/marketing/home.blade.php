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
<main class="marketing-page overflow-hidden bg-[#050505] text-[#f4f1ea]">
    <section class="marketing-hero relative isolate overflow-hidden border-b border-white/15">
        <video class="marketing-hero-video" autoplay muted loop playsinline preload="metadata" poster="https://images.pexels.com/videos/3129977/free-video-3129977.jpg?auto=compress&cs=tinysrgb&fit=crop&w=1800&h=1100" aria-hidden="true">
            <source src="https://videos.pexels.com/video-files/3129977/3129977-hd_1920_1080_25fps.mp4" type="video/mp4">
        </video>
        <div class="marketing-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto min-h-[calc(100svh-64px)] w-full max-w-[1800px] px-5 pb-8 pt-10 sm:px-8 lg:px-14 lg:pb-12">
            <div class="flex items-center justify-between text-[11px] font-medium uppercase tracking-[0.2em] text-white/55">
                <span>Fresh Blogs / 01</span><span class="hidden sm:block">İstanbul · Türkiye</span>
            </div>

            <div class="marketing-hero-grid mt-24 grid gap-12 lg:grid-cols-[minmax(0,1fr)_300px] lg:items-start">
                <div class="max-w-5xl">
                    <p data-reveal class="mb-7 text-sm font-medium uppercase tracking-[0.22em] text-[#ff4d24]">Teknoloji · Tasarım · Üretkenlik</p>
                    <h1 data-reveal class="marketing-display max-w-5xl text-[clamp(3.6rem,9vw,10rem)] leading-[0.82] tracking-[-0.075em]">Düşün.<br><span class="text-[#ff4d24]">Üret.</span><br>Paylaş.</h1>
                    <div class="marketing-mascot" data-mascot role="img" aria-label="Fresh Blogs fikir maskotu"><span class="marketing-mascot-aura" aria-hidden="true"></span><span class="marketing-mascot-body" aria-hidden="true"><span class="marketing-mascot-eye marketing-mascot-eye-left"></span><span class="marketing-mascot-eye marketing-mascot-eye-right"></span><span class="marketing-mascot-mouth"></span></span><span class="marketing-mascot-spark marketing-mascot-spark-one" aria-hidden="true">✦</span><span class="marketing-mascot-spark marketing-mascot-spark-two" aria-hidden="true">·</span></div>
                    <p data-reveal class="mt-9 max-w-xl text-base leading-7 text-white/65 sm:text-lg">İyi fikirlerin kaybolmadığı; meraklı insanların yazdığı, okuduğu ve birlikte geliştirdiği yeni nesil blog akışı.</p>
                    <div data-reveal class="mt-9 flex flex-wrap items-center gap-3"><a href="{{ route('feed') }}" class="marketing-button marketing-button-primary">Akışı keşfet <span aria-hidden="true">↗</span></a><a href="{{ route('register') }}" class="marketing-button marketing-button-ghost">Kendi yazını yayınla</a></div>
                </div>

                <aside id="popular" class="marketing-popular-panel" data-reveal aria-label="En popüler blog yazıları">
                    <p class="marketing-kicker text-white/55">En popüler yazılar</p>
                    <div class="mt-5 divide-y divide-white/15">
                        @forelse ($popularPosts as $post)
                            <a href="{{ route('posts.show', $post) }}" class="marketing-popular-item group"><span class="marketing-popular-index">0{{ $loop->iteration }}</span><span class="min-w-0 flex-1"><strong class="block truncate text-sm font-medium text-white group-hover:text-[#ff4d24]">{{ $post->title }}</strong><small class="mt-1 block text-xs text-white/45">{{ $post->author->name }} · {{ $post->read_time_minutes }} dk</small></span><span class="text-white/55 transition-transform group-hover:translate-x-1">↗</span></a>
                        @empty
                            <p class="py-5 text-sm text-white/55">İlk popüler yazılar burada görünecek.</p>
                        @endforelse
                    </div>
                </aside>
            </div>

            <div class="marketing-cover-rail mt-20" aria-label="Popüler blog kapakları">
                <div class="marketing-cover-track">
                    @foreach (range(1, 2) as $group)
                        <div class="marketing-cover-group" aria-hidden="{{ $group === 2 ? 'true' : 'false' }}">
                            @forelse ($popularPosts as $post)
                                <a href="{{ route('posts.show', $post) }}" class="marketing-cover-card group"><img src="{{ $post->cover_image ? \Illuminate\Support\Facades\Storage::url($post->cover_image) : $editorialImages[($loop->index + $group - 1) % count($editorialImages)] }}" alt="{{ $post->title }}" class="marketing-cover-image"><span class="marketing-cover-label"><small>Popüler yazı</small><strong>{{ $post->title }}</strong><i aria-hidden="true">↗</i></span></a>
                            @empty
                                <a href="{{ route('feed') }}" class="marketing-cover-card"><img src="{{ $editorialImages[$group - 1] }}" alt="Fresh Blogs teknoloji görseli" class="marketing-cover-image"><span class="marketing-cover-label"><small>Fresh Blogs</small><strong>Yeni fikirleri keşfet</strong><i aria-hidden="true">↗</i></span></a>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            </div>

            <form method="GET" action="{{ route('feed') }}" class="marketing-search mt-12" data-home-search data-search-url="{{ route('search.posts') }}">
                <label for="home-search" class="sr-only">Blog yazılarında ara</label><span class="marketing-search-icon" aria-hidden="true">⌕</span><input id="home-search" name="q" type="search" autocomplete="off" placeholder="Bir fikir, konu veya yazı ara..." class="marketing-search-input"><button type="submit" aria-label="Blog yazılarında ara">↗</button><div id="home-search-results" class="marketing-search-results" hidden></div>
            </form>
            <a href="#topics" class="marketing-scroll-cue mt-12"><span>Kaydır</span><span class="marketing-scroll-line"></span><span aria-hidden="true">↓</span></a>
        </div>
    </section>

    <section id="topics" class="marketing-topics border-b border-white/15 bg-[#111111]">
        <div class="mx-auto grid max-w-[1800px] gap-12 px-5 py-24 sm:px-8 lg:grid-cols-[0.35fr_1fr] lg:px-14 lg:py-32" data-reveal>
            <div><p class="marketing-kicker text-white/55">02 / Konular</p><h2 class="marketing-section-title mt-4">İlgi alanını<br><span>seç.</span></h2></div>
            <div class="flex content-start flex-wrap gap-3">
                @forelse ($popularCategories as $category)
                    <a href="{{ route('feed', ['category' => $category->slug]) }}" class="marketing-topic-pill"><span>{{ $category->name }}</span><small>{{ $category->posts_count }}</small></a>
                @empty
                    <a href="{{ route('feed') }}" class="marketing-topic-pill"><span>Tüm yazılar</span><small>→</small></a>
                @endforelse
            </div>
        </div>
    </section>

    <section class="marketing-statement bg-[#f4f1ea] text-[#050505]">
        <div class="mx-auto grid max-w-[1800px] gap-12 px-5 py-24 sm:px-8 lg:grid-cols-[0.35fr_1fr] lg:px-14 lg:py-36" data-reveal><p class="marketing-kicker text-[#ff4d24]">03 / Fresh Blogs</p><div><p class="marketing-statement-copy">Büyük fikirler, onları paylaşacak <em>alan</em> bulduğunda büyür.</p><p class="mt-10 max-w-lg text-base leading-7 text-[#3f3b36]">Hızlı tüketilen içeriklerin arasında durup düşünmek için küçük ama iyi tasarlanmış bir alan.</p></div></div>
    </section>

    <section class="mx-auto grid max-w-[1800px] gap-5 px-5 py-24 sm:grid-cols-3 sm:px-8 lg:px-14 lg:py-32">
        @foreach ([['value' => $metrics['posts'], 'label' => 'Yayınlanmış yazı'], ['value' => $metrics['authors'], 'label' => 'Aktif yazar'], ['value' => $metrics['categories'], 'label' => 'Keşfedilecek kategori']] as $metric)
            <div class="marketing-metric" data-reveal><strong>{{ number_format($metric['value'], 0, ',', '.') }}</strong><span>{{ $metric['label'] }}</span></div>
        @endforeach
    </section>

    <section class="marketing-cta border-t border-white/15 px-5 py-28 text-center sm:px-8 lg:py-40" data-reveal><p class="marketing-kicker">04 / Sıra sende</p><h2 class="marketing-section-title mx-auto mt-5 max-w-4xl">Fikrini akışa<br><span>bırak.</span></h2><a href="{{ route('register') }}" class="marketing-button marketing-button-primary mt-10">Yazmaya başla <span aria-hidden="true">↗</span></a></section>
</main>
@endsection

@push('scripts')
    @vite('resources/js/marketing-home.js')
@endpush
