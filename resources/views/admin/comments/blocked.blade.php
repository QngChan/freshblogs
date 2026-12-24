@extends('layouts.admin')

@section('title', 'Engellenen yorumlar · Fresh Blogs')

@section('content')
    <div class="fb-admin-content"><header class="fb-page-header"><div><span class="fb-mono-label">Otomatik denetim / Moderation</span><h1 class="fb-page-title">Engellenen yorumlar.</h1></div><a href="{{ route('admin.comments.index') }}" class="fb-button">Yorum yönetimine dön ↙</a></header><div class="mt-8 grid gap-3">@forelse ($attempts as $attempt)<article class="fb-panel"><div class="flex flex-wrap justify-between gap-3"><div><p class="font-medium">{{ $attempt->user?->name ?? 'Silinmiş kullanıcı' }} · {{ $attempt->post?->title ?? 'Silinmiş yazı' }}</p><p class="mt-1 text-xs text-[var(--fb-muted)]">{{ implode(', ', $attempt->matched_categories ?? []) }} · {{ $attempt->created_at?->format('d.m.Y H:i') }}</p></div><span class="fb-tag">{{ $attempt->status }}</span></div><p class="mt-4 border-l-2 border-amber-500 p-4 text-sm leading-7 text-[var(--fb-muted)]">{{ $attempt->body }}</p>@if ($attempt->status === 'pending')<form method="POST" action="{{ route('admin.comment-moderation.review', $attempt) }}" class="mt-4">@csrf<button type="submit" class="fb-button fb-button-primary">İncelendi olarak işaretle ↗</button></form>@endif</article>@empty<div class="fb-empty">Bekleyen denetim kaydı yok.</div>@endforelse</div><div class="mt-6">{{ $attempts->links() }}</div></div>
@endsection
