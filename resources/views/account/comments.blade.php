@extends('layouts.fresh')

@section('title', 'Yorumlarım · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Hesap / Katkılar</span><h1 class="fb-page-title">Yorumlarım.</h1><p class="fb-page-lede">Bıraktığın düşünceleri ve devam eden konuşmaları tek bir yerde bul.</p></div></header><div class="fb-post-list mt-8">@forelse ($comments as $comment)<a href="{{ route('posts.show', $comment->post) }}#comment-{{ $comment->id }}" class="fb-post-card"><span class="fb-feed-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span><span class="fb-card-kicker">{{ $comment->created_at?->diffForHumans() }}</span><h3>{{ $comment->post->title }}</h3><p>{{ $comment->body ?: 'GIF yorumu' }}</p></span><span class="fb-card-arrow" aria-hidden="true">↗</span></a>@empty<div class="fb-empty"><strong>Henüz yorum yapmadın.</strong><p>Bir yazıya gidip konuşmaya dahil ol.</p></div>@endforelse</div><div class="mt-6">{{ $comments->links() }}</div></main>
@endsection
