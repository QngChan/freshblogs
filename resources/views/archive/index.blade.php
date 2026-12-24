@extends('layouts.fresh')

@section('title', 'Arşiv · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Fresh Blogs / Arşiv</span><h1 class="fb-page-title">Tüm yazılar.</h1><p class="fb-page-lede">Yeni fikirlerden geçmiş notlara kadar Fresh Blogs arşivi.</p></div></header><div class="fb-post-list mt-8">@forelse ($posts as $post)<a href="{{ route('posts.show', $post) }}" class="fb-post-card"><span class="fb-feed-index">{{ $post->published_at?->format('y') }}</span><span><span class="fb-card-kicker">{{ $post->published_at?->format('F Y') }}</span><h3>{{ $post->title }}</h3><p>{{ $post->author->name }} · {{ $post->read_time_minutes }} dk okuma</p></span><span class="fb-card-arrow" aria-hidden="true">↗</span></a>@empty<div class="fb-empty"><strong>Arşiv henüz boş.</strong></div>@endforelse</div><div class="mt-6">{{ $posts->links() }}</div></main>
@endsection
