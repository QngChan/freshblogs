@extends('layouts.admin')

@section('title', 'Yönetim özeti · Fresh Blogs')

@section('content')
    <div class="fb-admin-content"><header class="fb-page-header"><div><span class="fb-mono-label">Fresh Blogs / Operations</span><h1 class="fb-page-title">Genel bakış.</h1><p class="fb-page-lede">Bugünkü içerik ve topluluk özeti.</p></div></header><div class="fb-stat-grid">@foreach ([['Kullanıcı', $stats['users']], ['Toplam yazı', $stats['posts']], ['Yayındaki yazı', $stats['publishedPosts']], ['Yorum', $stats['comments']], ['Açık mesaj', $stats['openMessages']]] as [$label, $value])<div class="fb-stat"><span>{{ $label }}</span><strong>{{ number_format($value, 0, ',', '.') }}</strong></div>@endforeach</div><section class="fb-panel mt-8"><h2 class="fb-panel-title"><span>Son yazılar</span><a href="{{ route('admin.posts.index') }}">Tümünü gör ↗</a></h2><div class="fb-post-list mt-4">@forelse ($recentPosts as $post)<a href="{{ route('posts.show', $post) }}" class="fb-post-card"><span class="fb-feed-index">{{ $post->created_at->format('d.m') }}</span><span><h3>{{ $post->title }}</h3><span class="fb-post-card-meta"><span>{{ $post->author->name }}</span><span>{{ $post->status === 'published' ? 'Yayında' : 'Taslak' }}</span></span></span><span class="fb-card-arrow">↗</span></a>@empty<div class="fb-empty">Henüz yazı bulunmuyor.</div>@endforelse</div></section></div>
@endsection
