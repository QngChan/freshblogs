{{-- Tek yorum: hem ana yorum hem yanıt için kullanılır ($comment, $post, $isReply). --}}
@php($myReaction = $comment->reactions->first()?->reaction)
<div id="comment-{{ $comment->id }}" class="{{ $isReply ? 'fb-comment-reply' : 'fb-comment' }}">
    <div class="fb-comment-head">
        <span class="fb-comment-author">
            <span class="fb-avatar" aria-hidden="true">{{ str(mb_substr($comment->user->name, 0, 1))->upper() }}</span>
            <a href="{{ route('authors.show', $comment->user) }}">{{ $comment->user->name }}</a>
            @if ($comment->user_id === $post->user_id)<span class="fb-badge">Yazar</span>@endif
            @if ($comment->is_best)<span class="fb-badge fb-badge-signal"><x-icon name="check" /> En iyi yanıt</span>@endif
        </span>
        <time datetime="{{ $comment->created_at?->toAtomString() }}" title="{{ $comment->created_at?->format('d.m.Y H:i') }}">{{ $comment->created_at?->diffForHumans() }}@if ($comment->updated_at?->gt($comment->created_at?->addMinute())) · düzenlendi @endif</time>
    </div>
    @if ($comment->quotedComment?->status === 'visible')
        <blockquote class="fb-comment-quote"><a href="#comment-{{ $comment->quoted_comment_id }}">{{ $comment->quotedComment->user->name }}</a>: {{ str($comment->quotedComment->body ?: 'GIF')->limit(120) }}</blockquote>
    @endif
    @if ($comment->body !== '')<p class="fb-comment-body">{{ $comment->body }}</p>@endif
    @if ($comment->giphy_id)<img src="https://media.giphy.com/media/{{ $comment->giphy_id }}/giphy.gif" alt="{{ $comment->user->name }} tarafından eklenen GIF" loading="lazy">@endif

    @if ($post->isPublished())
        <div class="fb-comment-actions">
            <form method="POST" action="{{ route('comments.reaction', $comment) }}">@csrf<input type="hidden" name="reaction" value="up"><button type="submit" class="{{ $myReaction === 'up' ? 'is-active' : '' }}" aria-pressed="{{ $myReaction === 'up' ? 'true' : 'false' }}" aria-label="Faydalı ({{ $comment->up_count }})"><x-icon name="thumbs-up" /> {{ $comment->up_count }}</button></form>
            <form method="POST" action="{{ route('comments.reaction', $comment) }}">@csrf<input type="hidden" name="reaction" value="down"><button type="submit" class="{{ $myReaction === 'down' ? 'is-active' : '' }}" aria-pressed="{{ $myReaction === 'down' ? 'true' : 'false' }}" aria-label="Katılmıyorum ({{ $comment->down_count }})"><x-icon name="thumbs-down" /> {{ $comment->down_count }}</button></form>
            @auth
                @if (! $isReply && (auth()->id() === $post->user_id || auth()->user()->canManageContent()))
                    <form method="POST" action="{{ route('comments.best', $comment) }}">@csrf<button type="submit">{{ $comment->is_best ? 'En iyi yanıtı kaldır' : 'En iyi yanıt yap' }}</button></form>
                @endif
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Bu yorum silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="is-danger">Sil</button></form>
                @endcan
                <details name="comment-{{ $comment->id }}">
                    <summary>Yanıtla</summary>
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="fb-comment-form" data-giphy-form>
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="body" minlength="2" maxlength="500" rows="2" aria-label="{{ $comment->user->name }} adlı kişiye yanıtın" placeholder="{{ $comment->user->name }} adlı kişiye yanıt yaz..."></textarea>
                        <div class="fb-comment-submit">@include('posts.partials.giphy-picker')<button class="fb-button fb-button-primary" type="submit">Yanıtla</button></div>
                    </form>
                </details>
                @can('update', $comment)
                    <details name="comment-{{ $comment->id }}">
                        <summary>Düzenle</summary>
                        <form method="POST" action="{{ route('comments.update', $comment) }}" class="fb-comment-form" data-giphy-form>
                            @csrf @method('PUT')
                            <textarea name="body" minlength="2" maxlength="500" rows="3" aria-label="Yorumu düzenle">{{ $comment->body }}</textarea>
                            @if ($comment->giphy_id)<label class="fb-comment-check"><input type="checkbox" name="remove_gif" value="1"> Mevcut GIF’i kaldır</label>@endif
                            <div class="fb-comment-submit">@include('posts.partials.giphy-picker')<button class="fb-button fb-button-primary" type="submit">Güncelle</button></div>
                        </form>
                    </details>
                @endcan
                @if ($comment->user_id !== auth()->id())
                    <details name="comment-{{ $comment->id }}">
                        <summary>Raporla</summary>
                        <form method="POST" action="{{ route('comments.report', $comment) }}" class="fb-comment-form">
                            @csrf
                            <label class="fb-label" for="reason-{{ $comment->id }}">Neden</label>
                            <select id="reason-{{ $comment->id }}" name="reason" class="fb-input"><option value="spam">Spam veya reklam</option><option value="abuse">Hakaret veya taciz</option><option value="other">Diğer</option></select>
                            <textarea name="details" maxlength="500" rows="2" aria-label="Rapor açıklaması" placeholder="İstersen kısaca açıkla..."></textarea>
                            <div class="fb-comment-submit"><button class="fb-button" type="submit">Raporu gönder</button></div>
                        </form>
                    </details>
                @endif
            @endauth
        </div>
    @endif

    @unless ($isReply)
        @foreach ($comment->replies as $reply)
            @include('posts.partials.comment', ['comment' => $reply, 'isReply' => true])
        @endforeach
    @endunless
</div>
