@extends('layouts.admin')

@section('title', 'Yorum yönetimi · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Yorumlar</h1><p class="fb-page-count">{{ $comments->total() }} yorum</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('admin.banned-words.edit') }}" class="fb-button">Yasaklı kelimeler</a><a href="{{ route('admin.comments.blocked') }}" class="fb-button">Engellenenler ({{ $pendingModerationCount }})</a></div>
        </header>

        <nav class="fb-toolbar-links mt-6" aria-label="Yorumları süz">
            @foreach (['' => 'Tümü', 'visible' => 'Görünür', 'hidden' => 'Gizli', 'reported' => 'Raporlanan'] as $value => $label)
                <a href="{{ route('admin.comments.index', array_filter(['filter' => $value, 'q' => $search])) }}" class="fb-toolbar-link {{ $filter === $value ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('admin.comments.index') }}" class="fb-filter mt-3" role="search">
            @if ($filter)<input type="hidden" name="filter" value="{{ $filter }}">@endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Yorum metni veya kullanıcı ara" aria-label="Yorum metni veya kullanıcı ara" class="fb-input">
            <button type="submit" class="fb-button">Ara</button>
        </form>

        <div class="mt-5 grid gap-3">
            @forelse ($comments as $comment)
                <article class="fb-panel mt-0!">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <strong class="text-sm">{{ $comment->user->name }}</strong>
                            <p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $comment->created_at?->format('d.m.Y H:i') }} · <a href="{{ route('posts.show', $comment->post) }}#comment-{{ $comment->id }}" class="fb-inline-link">{{ $comment->post->title }}</a></p>
                        </div>
                        <span class="fb-tag fb-status-tag" data-status="{{ $comment->status === 'hidden' ? 'Gizli' : 'Görünür' }}">{{ $comment->status === 'hidden' ? 'Gizli' : 'Görünür' }}</span>
                    </div>
                    @if ($comment->body)<p class="fb-quote">{{ $comment->body }}</p>@endif
                    @if ($comment->giphy_id)<img src="https://media.giphy.com/media/{{ $comment->giphy_id }}/200.gif" alt="Yorumdaki GIF" loading="lazy" class="mt-3 max-h-32">@endif
                    <div class="fb-row-actions">
                        <form method="POST" action="{{ route('admin.comments.visibility', $comment) }}">@csrf<button type="submit">{{ $comment->status === 'hidden' ? 'Görünür yap' : 'Gizle' }}</button></form>
                        <details>
                            <summary>Düzenle</summary>
                            <form method="POST" action="{{ route('admin.comments.update', $comment) }}">@csrf @method('PUT')<textarea name="body" rows="3" maxlength="500" aria-label="Yorum metni" class="fb-input">{{ $comment->body }}</textarea><button type="submit" class="fb-button">Kaydet</button></form>
                        </details>
                        @if ($comment->open_reports_count)<a href="{{ route('admin.moderation.reports.index', ['status' => 'open']) }}">{{ $comment->open_reports_count }} açık rapor</a>@endif
                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Bu yorum ve yanıtları kalıcı olarak silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="is-danger">Sil</button></form>
                    </div>
                </article>
            @empty
                <div class="fb-empty">Bu süzgece uyan yorum yok.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $comments->links() }}</div>
    </div>
@endsection
