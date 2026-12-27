@extends('layouts.fresh')

@section('title', $author->name.' · Fresh Blogs')
@section('description', $author->name.' tarafından Fresh Blogs’ta yayınlanan yazılar.')
@section('og_type', 'profile')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div class="fb-author-head">
                <span class="fb-avatar fb-avatar-large" aria-hidden="true">{{ str(mb_substr($author->name, 0, 1))->upper() }}</span>
                <div><h1 class="fb-page-title">{{ $author->name }}</h1><p class="fb-page-lede">{{ $followersCount }} takipçi · {{ $posts->total() }} yayınlanmış yazı · {{ $author->created_at?->translatedFormat('F Y') }} tarihinden beri üye</p></div>
            </div>
            @if (auth()->user()?->is($author))
                <a href="{{ route('profile.edit') }}" class="fb-button">Profilini düzenle</a>
            @else
                <form method="POST" action="{{ route('authors.follow', $author) }}">@csrf<button type="submit" class="fb-button {{ $isFollowing ? '' : 'fb-button-primary' }}">{{ $isFollowing ? 'Takip ediliyor · Bırak' : 'Takip et' }}</button></form>
            @endif
        </header>
        <div class="fb-post-list mt-8">
            @forelse ($posts as $post)
                <a href="{{ route('posts.show', $post) }}" class="fb-post-card"><span class="min-w-0"><span class="fb-card-kicker">{{ $post->published_at?->format('d.m.Y') }} · {{ $post->read_time_minutes }} dk okuma</span><h2>{{ $post->title }}</h2><p>{{ $post->excerpt }}</p><span class="fb-post-card-meta">@foreach ($post->categories->take(2) as $category)<span>{{ $category->name }}</span>@endforeach</span></span></a>
            @empty
                <div class="fb-empty"><strong>Bu yazar henüz yayın yapmadı.</strong></div>
            @endforelse
        </div>
        <div class="mt-6">{{ $posts->links() }}</div>
    </main>
@endsection
