@extends('layouts.fresh')

@section('title', 'Yorumlarım · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Yorumlarım</h1><p class="fb-page-lede">Yazılara yaptığın yorumlar ve yanıtlar.</p></div></header>
        @error('body')<p class="fb-flash fb-flash-error" role="alert"><x-icon name="alert" />{{ $message }}</p>@enderror
        <div class="fb-post-list mt-8">
            @forelse ($comments as $comment)
                <article class="fb-post-card">
                    
                    <div>
                        <span class="fb-card-kicker">{{ $comment->created_at?->diffForHumans() }}@if ($comment->status === 'hidden') · Moderasyonda gizlendi @endif</span>
                        <h2><a href="{{ route('posts.show', $comment->post) }}#comment-{{ $comment->id }}">{{ $comment->post->title }}</a></h2>
                        <p class="whitespace-pre-line">{{ $comment->body ?: 'GIF yorumu' }}</p>
                        @if ($comment->body)
                            <details class="fb-details mt-3">
                                <summary>Düzenle</summary>
                                <form method="POST" action="{{ route('comments.update', $comment) }}" class="fb-form mt-3">@csrf @method('PUT')<textarea name="body" rows="3" minlength="2" maxlength="500" required aria-label="Yorumunu düzenle" class="fb-input">{{ $comment->body }}</textarea><button type="submit" class="fb-button fb-button-primary w-fit">Kaydet</button></form>
                            </details>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Bu yorum silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="fb-text-button fb-text-danger">Sil</button></form>
                </article>
            @empty
                <div class="fb-empty"><strong>Henüz yorum yapmadın.</strong><p>Bir yazıya gidip ilk yorumunu bırak.</p><a href="{{ route('feed') }}" class="fb-button fb-button-primary mt-5">Yazılara git</a></div>
            @endforelse
        </div>
        <div class="mt-6">{{ $comments->links() }}</div>
    </main>
@endsection
