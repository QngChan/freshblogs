@extends('layouts.fresh')

@php
    $postUrl = route('posts.show', $post);
    $isPublished = $post->isPublished();
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->seoDescription(),
        'image' => url($post->coverUrl()),
        'datePublished' => $post->published_at?->toAtomString(),
        'dateModified' => $post->updated_at?->toAtomString(),
        'author' => ['@type' => 'Person', 'name' => $post->author->name, 'url' => route('authors.show', $post->author)],
        'publisher' => ['@type' => 'Organization', 'name' => \App\Models\SiteSetting::value('site_name') ?: 'Fresh Blogs', 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/icons/icon-512.png')]],
        'mainEntityOfPage' => $postUrl,
        'inLanguage' => 'tr-TR',
        'keywords' => $post->tags->pluck('name')->merge($post->categories->pluck('name'))->implode(', '),
        'commentCount' => $commentCount,
    ];
@endphp

@section('title', ($post->meta_title ?: $post->title).' — Fresh Blogs')
@section('description', $post->seoDescription())
@section('canonical', $postUrl)
@section('og_type', 'article')
@if ($post->cover_image)
    @section('og_image', url($post->coverUrl()))
@endif
@if ($isPreview)
    @section('robots', 'noindex,nofollow')
@endif
@push('head')
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <main class="fb-reading-page" data-reading-page data-saved-progress="{{ $savedProgress }}" @if (auth()->check() && ! $isPreview) data-history-url="{{ route('reading-history.store', $post) }}" @endif>
        <article class="fb-reading-article">
            @if ($isPreview)
                <div class="fb-preview-banner" role="status">
                    <p><strong>Önizleme</strong> {{ $post->isScheduled() ? $post->published_at->translatedFormat('d F Y H:i').' tarihinde yayınlanacak.' : ($isPublished ? 'Bu yazı yayında; görüntülenme sayılmıyor.' : 'Bu yazı yayında değil, yalnızca sen ve editörler görebilir.') }}</p>
                    @can('update', $post)<a href="{{ route('posts.edit', $post) }}" class="fb-button">Düzenlemeye dön</a>@endcan
                </div>
            @endif
            <a href="{{ route('feed') }}" class="fb-reading-back"><x-icon name="arrow-left" /> Yazılara dön</a>
            <header class="fb-reading-header">
                <div class="fb-tag-list mt-0">@foreach ($post->categories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="fb-tag">{{ $category->name }}</a>@endforeach</div>
                <h1 class="{{ mb_strlen($post->title) > 45 ? 'is-long' : '' }}">{{ $post->title }}</h1>
                @if ($post->excerpt)<p class="fb-reading-excerpt">{{ $post->excerpt }}</p>@endif
                <div class="fb-reading-meta"><a href="{{ route('authors.show', $post->author) }}" class="fb-inline-link">{{ $post->author->name }}</a>@if ($post->published_at)<time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->translatedFormat('d F Y') }}</time>@endif<span>{{ $post->read_time_minutes }} dk okuma</span><span>{{ number_format($post->views, 0, ',', '.') }} görüntülenme</span><a href="#yorumlar">{{ $commentCount }} yorum</a></div>
                <div class="fb-reading-actions" id="etkilesim">
                    @if ($isPublished)
                        <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="up"><button class="fb-button {{ $currentReaction === 'up' ? 'is-selected' : '' }}" type="submit" aria-pressed="{{ $currentReaction === 'up' ? 'true' : 'false' }}"><x-icon name="thumbs-up" /> Faydalı <span>{{ $post->up_count }}</span></button></form>
                        <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="down"><button class="fb-button {{ $currentReaction === 'down' ? 'is-selected' : '' }}" type="submit" aria-pressed="{{ $currentReaction === 'down' ? 'true' : 'false' }}"><x-icon name="thumbs-down" /> Katılmıyorum <span>{{ $post->down_count }}</span></button></form>
                        <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">@csrf<button class="fb-button {{ $isBookmarked ? 'is-selected' : '' }}" type="submit" aria-pressed="{{ $isBookmarked ? 'true' : 'false' }}"><x-icon name="bookmark" /> {{ $isBookmarked ? 'Kaydedildi' : 'Kaydet' }}</button></form>
                    @endif
                    @if (! auth()->user()?->is($post->author))
                        <form method="POST" action="{{ route('authors.follow', $post->author) }}">@csrf<button class="fb-button {{ $isFollowing ? 'is-selected' : '' }}" type="submit" aria-pressed="{{ $isFollowing ? 'true' : 'false' }}">{{ $isFollowing ? 'Takip ediliyor' : 'Yazarı takip et' }}</button></form>
                    @endif
                    @can('update', $post)<a href="{{ route('posts.edit', $post) }}" class="fb-button">Düzenle</a>@endcan
                </div>
                <div class="fb-reading-actions fb-reading-share">
                    @if ($isPublished)
                        <button type="button" class="fb-toolbar-link" data-copy-link="{{ $postUrl }}">Bağlantıyı kopyala</button>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($postUrl) }}" target="_blank" rel="noopener" lang="en" class="fb-toolbar-link">LinkedIn</a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($postUrl) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="fb-toolbar-link">X</a>
                    @endif
                    <button type="button" class="fb-toolbar-link" data-print>Yazdır / PDF</button>
                </div>
            </header>

            @if ($savedProgress >= 5 && $savedProgress < 95)
                <div class="fb-resume" data-resume><span>Bu yazının %{{ $savedProgress }} kadarını okumuştun.</span><button type="button" class="fb-button fb-button-primary" data-resume-button>Kaldığın yerden devam et</button></div>
            @endif
            @if ($post->cover_image)<figure class="fb-reading-cover"><img src="{{ $post->coverUrl() }}" alt="{{ $post->title }} kapak görseli"></figure>@endif
            @if (count($body['toc']) > 0)
                <nav aria-label="İçindekiler" class="fb-reading-toc"><span class="fb-label">İçindekiler</span><ol>@foreach ($body['toc'] as $item)<li class="{{ $item['level'] === 3 ? 'is-sub' : '' }}"><a href="#{{ $item['id'] }}">{{ $item['title'] }}</a></li>@endforeach</ol></nav>
            @endif

            <div class="fb-reading-progress" aria-hidden="true"><div><div data-reading-progress></div></div><span data-reading-percent class="fb-label">%0</span></div>
            <div class="fb-reading-content fb-prose" data-reading-content>{!! $body['html'] !!}</div>

            @if ($post->images->isNotEmpty())<div class="fb-reading-gallery">@foreach ($post->images as $image)<figure><img src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="{{ $image->alt ?: $post->title.' görseli '.$loop->iteration }}" loading="lazy"></figure>@endforeach</div>@endif
            @if ($post->tags->isNotEmpty())<div class="fb-tag-list fb-reading-tags" aria-label="Etiketler">@foreach ($post->tags as $tag)<a href="{{ route('feed', ['tag' => $tag->slug]) }}" class="fb-tag" rel="tag">#{{ $tag->name }}</a>@endforeach</div>@endif
            @include('posts.partials.poll', ['poll' => $post->poll, 'canVote' => auth()->check() && $isPublished])

            <section class="fb-comments" id="yorumlar">
                <h2>Yorumlar ({{ $commentCount }})</h2>
                @error('body')<p class="fb-form-error" role="alert">{{ $message }}</p>@enderror
                @error('giphy_id')<p class="fb-form-error" role="alert">{{ $message }}</p>@enderror
                @if (! $isPublished)
                    <p class="fb-status mt-4">Yorumlar yazı yayınlandığında açılır.</p>
                @elseif (auth()->check())
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="fb-comment-form" data-giphy-form>
                        @csrf
                        <textarea name="body" minlength="2" maxlength="500" rows="4" aria-label="Yorumun" placeholder="Bu yazı hakkında ne düşünüyorsun?">{{ old('body') }}</textarea>
                        <div class="fb-comment-submit">@include('posts.partials.giphy-picker')<button class="fb-button fb-button-primary" type="submit">Yorum gönder</button></div>
                    </form>
                @else
                    <p class="fb-status mt-4"><a href="{{ route('login') }}" class="fb-inline-link">Giriş yap</a> veya <a href="{{ route('register') }}" class="fb-inline-link">kayıt ol</a> ve düşünceni paylaş.</p>
                @endif
                <div class="mt-5">
                    @forelse ($post->comments as $comment)
                        @include('posts.partials.comment', ['comment' => $comment, 'isReply' => false])
                    @empty
                        <p class="fb-empty">Henüz yorum yok. İlk düşünceyi sen bırak.</p>
                    @endforelse
                </div>
            </section>
        </article>
        <div class="fb-reading-toolbar" data-reading-toolbar role="toolbar" aria-label="Okuma ayarları"><span class="fb-reading-toolbar-progress" data-reading-percent>%0</span><div class="fb-reading-toolbar-group"><button type="button" data-font-size="smaller" aria-label="Yazıyı küçült">A−</button><span data-reading-size-label aria-live="polite">Standart</span><button type="button" data-font-size="larger" aria-label="Yazıyı büyüt">A+</button></div><div class="fb-reading-toolbar-group fb-reading-widths"><button type="button" data-reading-width="narrow">Dar</button><button type="button" data-reading-width="balanced">Dengeli</button><button type="button" data-reading-width="wide">Geniş</button></div><button type="button" data-reading-mode aria-pressed="false">Okuma modu</button></div>
    </main>
@push('scripts')
    @vite(['resources/js/features/reading-page.js', 'resources/js/features/giphy-comment-picker.js'])
@endpush
@endsection
