@extends('layouts.admin')

@section('title', 'Moderasyon · Fresh Blogs')

@php
    $statusLabels = ['open' => 'Açık', 'reviewed' => 'İncelendi', 'resolved' => 'Çözüldü', 'dismissed' => 'Reddedildi'];
    $reasonLabels = ['spam' => 'İstenmeyen içerik (spam)', 'abuse' => 'Hakaret veya taciz', 'other' => 'Diğer'];
@endphp

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Raporlar</h1><p class="fb-page-count">{{ $reports->total() }} rapor</p></div></header>
        <nav class="fb-toolbar-links mt-6" aria-label="Raporları süz">
            @foreach (['' => 'Tümü', ...$statusLabels] as $value => $label)
                <a href="{{ route('admin.moderation.reports.index', array_filter(['status' => $value])) }}" class="fb-toolbar-link {{ $status === $value ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mt-5 grid gap-3">
            @forelse ($reports as $report)
                <article class="fb-panel mt-0!">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <strong class="text-sm">{{ $reasonLabels[$report->reason] ?? $report->reason }}</strong>
                            <p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $report->user->name }} bildirdi · {{ $report->created_at?->format('d.m.Y H:i') }}</p>
                        </div>
                        <span class="fb-tag fb-status-tag" data-status="{{ $statusLabels[$report->status] ?? $report->status }}">{{ $statusLabels[$report->status] ?? $report->status }}</span>
                    </div>
                    <p class="fb-quote">{{ $report->comment->body ?: 'Yalnızca GIF içeren yorum' }}</p>
                    <p class="mt-3 text-xs text-[var(--fb-muted)]">Yorumu yazan: {{ $report->comment->user->name }} · <a href="{{ route('posts.show', $report->comment->post) }}#comment-{{ $report->comment_id }}" class="fb-inline-link">{{ $report->comment->post->title }}</a></p>
                    @if ($report->details)<p class="mt-2 text-xs text-[var(--fb-muted)]">Açıklama: {{ $report->details }}</p>@endif
                    @if ($report->reviewer)<p class="mt-2 text-xs text-[var(--fb-muted)]">{{ $report->reviewer->name }} tarafından {{ $report->reviewed_at?->format('d.m.Y H:i') }} tarihinde değerlendirildi.</p>@endif
                    <form method="POST" action="{{ route('admin.moderation.reports.update', $report) }}" class="mt-4 grid gap-2 border-t border-[var(--fb-line)] pt-4 sm:grid-cols-[1fr_1fr_auto]">
                        @csrf @method('PUT')
                        <select name="status" aria-label="Rapor durumu" class="fb-editor-select">@foreach ($statusLabels as $value => $label)<option value="{{ $value }}" @selected($report->status === $value)>{{ $label }}</option>@endforeach</select>
                        <select name="comment_status" aria-label="Yorum görünürlüğü" class="fb-editor-select"><option value="visible" @selected($report->comment->status === 'visible')>Yorumu görünür tut</option><option value="hidden" @selected($report->comment->status === 'hidden')>Yorumu gizle</option></select>
                        <button type="submit" class="fb-button fb-button-primary">Kaydet</button>
                    </form>
                </article>
            @empty
                <div class="fb-empty">Bu listede rapor yok.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $reports->links() }}</div>
    </div>
@endsection
