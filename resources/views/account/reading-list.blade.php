@extends('layouts.fresh')

@section('title', $title.' · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><h1 class="fb-page-title">{{ $title }}</h1></div><div class="fb-toolbar-links"><a href="{{ route('reading.saved') }}" class="fb-toolbar-link {{ request()->routeIs('reading.saved') ? 'is-active' : '' }}">Kayıtlar</a><a href="{{ route('reading.history') }}" class="fb-toolbar-link {{ request()->routeIs('reading.history') ? 'is-active' : '' }}">Geçmiş</a></div></header><div class="fb-post-list mt-8">@forelse ($items as $item)<a href="{{ route('posts.show', $item->post) }}" class="fb-post-card"><span><span class="fb-card-kicker">{{ $item->post->author->name }} · {{ ($item->last_read_at ?? $item->created_at)?->diffForHumans() }}</span><h2>{{ $item->post->title }}</h2><p>{{ $item->post->excerpt }}</p></span></a>@empty<div class="fb-empty"><strong>{{ $emptyMessage }}</strong><a href="{{ route('feed') }}" class="fb-button fb-button-primary mt-5">Yazılara git</a></div>@endforelse</div><div class="mt-6">{{ $items->links() }}</div></main>
@endsection
