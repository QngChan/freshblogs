@extends('layouts.admin')

@section('title', 'Engellenen yorumlar · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Engellenenler</h1><p class="fb-page-count">{{ $pendingModerationCount }} bekleyen</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('admin.banned-words.edit') }}" class="fb-button">Yasaklı kelimeler</a><a href="{{ route('admin.comments.index') }}" class="fb-button">Yorumlara dön ↙</a></div>
        </header>
        <nav class="fb-toolbar-links mt-6" aria-label="Denetim kayıtlarını süz">
            @foreach (['pending' => 'Bekleyen', 'reviewed' => 'İncelenen', 'all' => 'Tümü'] as $value => $label)
                <a href="{{ route('admin.comments.blocked', ['status' => $value]) }}" class="fb-toolbar-link {{ $status === $value ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mt-5 grid gap-3">
            @forelse ($attempts as $attempt)
                @php($label = $attempt->status === 'pending' ? 'Bekliyor' : 'İncelendi')
                <article class="fb-panel mt-0!">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <strong class="text-sm">{{ $attempt->user?->name ?? 'Silinmiş kullanıcı' }}</strong>
                            <p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $attempt->created_at?->format('d.m.Y H:i') }} · @if ($attempt->post)<a href="{{ route('posts.show', $attempt->post) }}" class="fb-inline-link">{{ $attempt->post->title }}</a>@else Silinmiş yazı @endif</p>
                        </div>
                        <span class="fb-tag fb-status-tag" data-status="{{ $label }}">{{ $label }}</span>
                    </div>
                    <p class="fb-quote">{{ $attempt->body }}</p>
                    <p class="mt-3 text-xs text-[var(--fb-muted)]">Engelleme nedeni: {{ implode(', ', $attempt->matched_categories ?? []) }}</p>
                    @if ($attempt->status === 'pending')
                        <form method="POST" action="{{ route('admin.comment-moderation.review', $attempt) }}" class="mt-4">@csrf<button type="submit" class="fb-button">İncelendi olarak işaretle</button></form>
                    @elseif ($attempt->reviewer)
                        <p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $attempt->reviewer->name }} tarafından {{ $attempt->reviewed_at?->format('d.m.Y H:i') }} tarihinde incelendi.</p>
                    @endif
                </article>
            @empty
                <div class="fb-empty">Bu listede denetim kaydı yok.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $attempts->links() }}</div>
    </div>
@endsection
