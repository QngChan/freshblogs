@extends('layouts.fresh')

@section('title', (\App\Models\SiteSetting::value('site_name') ?: 'Fresh Blogs').' — '.(\App\Models\SiteSetting::value('site_tagline') ?: 'Teknoloji, tasarım ve üretkenlik yazıları'))

@section('content')
    <main class="fb-landing">
        <section class="fb-home-section fb-home-hero">
            <div>
                <h1>Teknoloji, tasarım ve üretkenlik yazıları</h1>
                <p>Fresh Blogs’ta herkes yazabilir. Kayıt ol, taslağını hazırla, hazır olduğunda yayınla. Okumak için üye olman gerekmez.</p>
                <div class="fb-home-actions">
                    <a href="{{ route('feed') }}" class="fb-button fb-button-accent" data-mascot-line="İyi okumalar!">Yazıları oku</a>
                    @auth
                        <a href="{{ route('posts.create') }}" class="fb-button fb-button-quiet" data-mascot-line="Kalemi kap gel.">Yazı yaz</a>
                    @else
                        <a href="{{ route('register') }}" class="fb-button fb-button-quiet" data-mascot-line="Kayıtta görüşürüz.">Kayıt ol</a>
                    @endauth
                </div>
            </div>
            <x-mascot line="Merhaba, ben Fidan." />
        </section>

        <section id="popular" class="fb-home-section">
            <h2 class="fb-home-title">En çok beğenilen yazılar</h2>
            @if ($popularPosts->isEmpty())
                <p class="fb-empty">Henüz yayınlanmış yazı yok.</p>
            @else
                <div class="fb-home-popular">
                    @php($lead = $popularPosts->first())
                    <a href="{{ route('posts.show', $lead) }}" class="fb-home-lead" data-reveal><span class="fb-home-cover"><img src="{{ $lead->coverUrl() }}" alt=""></span><strong>{{ $lead->title }}</strong><small>{{ $lead->author->name }}, {{ $lead->read_time_minutes }} dk okuma</small></a>
                    <ol class="fb-home-list">
                        @foreach ($popularPosts->skip(1) as $post)
                            <li data-reveal><a href="{{ route('posts.show', $post) }}"><span class="fb-home-cover"><img src="{{ $post->coverUrl() }}" alt="" loading="lazy"></span><span><strong>{{ $post->title }}</strong><small>{{ $post->author->name }}, {{ $post->read_time_minutes }} dk okuma</small></span></a></li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        <section id="topics" class="fb-home-section fb-home-find">
            <h2 class="fb-home-title">Ne okumak istersin?</h2>
            <form method="GET" action="{{ route('feed') }}" class="fb-home-search" role="search" data-home-search data-search-url="{{ route('search.posts') }}">
                <label for="home-search" class="sr-only">Blog yazılarında ara</label>
                <input id="home-search" name="q" type="search" autocomplete="off" placeholder="Başlık, konu veya kelime yaz">
                <button type="submit" aria-label="Blog yazılarında ara"><x-icon name="search" /></button>
                <div id="home-search-results" class="fb-search-results" hidden></div>
            </form>
            <nav class="fb-home-topics" aria-label="Konular">
                @foreach ($popularCategories as $category)
                    <a href="{{ route('feed', ['category' => $category->slug]) }}">{{ $category->name }} <small>({{ $category->posts_count }})</small></a>
                @endforeach
            </nav>
        </section>

        <section class="fb-home-section fb-home-cta">
            <div>
                <h2>Sen de bir yazı yayınla</h2>
                <p>Şu ana kadar {{ number_format($metrics['authors'], 0, ',', '.') }} yazar, {{ $metrics['categories'] }} kategoride {{ number_format($metrics['posts'], 0, ',', '.') }} yazı yayınladı.</p>
            </div>
            <a href="{{ auth()->check() ? route('posts.create') : route('register') }}" class="fb-button">Yazmaya başla</a>
        </section>
    </main>
@endsection

@push('scripts')
    @vite(['resources/js/features/marketing-home.js', 'resources/js/features/mascot.js'])
@endpush
