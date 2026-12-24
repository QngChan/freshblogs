@extends('layouts.fresh')

@section('title', $title.' · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Hesap / Okuma alanı</span><h1 class="fb-page-title">{{ $title }}.</h1></div><div class="fb-toolbar-links"><a href="{{ route('reading.saved') }}" class="fb-toolbar-link {{ request()->routeIs('reading.saved') ? 'is-active' : '' }}">Kayıtlar</a><a href="{{ route('reading.history') }}" class="fb-toolbar-link {{ request()->routeIs('reading.history') ? 'is-active' : '' }}">Geçmiş</a></div></header><div class="fb-post-list mt-8">@forelse ($items as $item)<a href="{{ route('posts.show', $item->post) }}" class="fb-post-card"><span class="fb-feed-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span><span class="fb-card-kicker">{{ $item->post->author->name }} · {{ ($item->last_read_at ?? $item->created_at)?->diffForHumans() }}</span><h3>{{ $item->post->title }}</h3><p>{{ $item->post->excerpt }}</p></span><span class="fb-card-arrow" aria-hidden="true">↗</span></a>@empty<div class="fb-empty"><strong>{{ $emptyMessage }}</strong></div>@endforelse</div><div class="mt-6">{{ $items->links() }}</div></main>
@endsection
