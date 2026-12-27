@extends('layouts.admin')

@section('title', $announcement->title.' · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <a href="{{ route('admin.announcements.index', ['category' => $announcement->category]) }}" class="fb-reading-back"><x-icon name="arrow-left" /> Duyurulara dön</a>
        <header class="fb-page-header fb-ops-detail-header"><div><h1>{{ $announcement->title }}</h1><p class="fb-page-count">{{ $categories[$announcement->category] ?? $announcement->category }}, {{ $announcement->creator?->name }}</p></div></header>

        <dl class="fb-ops-stats">
            <div><dt>Durum</dt><dd><strong>{{ $announcement->isScheduled() ? 'Planlı' : ($announcement->isExpired() ? 'Bitti' : 'Yayında') }}</strong><small>{{ $announcement->published_at?->format('d.m.Y H:i') }}{{ $announcement->ends_at ? ' – '.$announcement->ends_at->format('d.m.Y H:i') : '' }}</small></dd></div>
            <div><dt>Okuyan</dt><dd><strong>{{ $readCount }}</strong><small>{{ $recipients->total() }} alıcıdan</small></dd></div>
            <div><dt>Push</dt><dd><strong>{{ $announcement->push_success_count }}</strong><small>@include('admin.announcements.push-status')</small></dd></div>
        </dl>
        @if ($announcement->push_error)
            <p class="fb-ops-notice" role="alert"><strong>Son push hatası:</strong> {{ $announcement->push_error }}</p>
        @endif

        <div class="fb-ops-columns">
            <section class="fb-panel">
                @if ($announcement->category === 'announcement')
                    <h2 class="fb-panel-title"><span>Duyuruyu düzenle</span></h2>
                    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="fb-form">
                        @csrf @method('PUT')
                        @include('admin.announcements.form')
                        <button type="submit" class="fb-button fb-button-primary w-fit">Değişiklikleri kaydet</button>
                    </form>
                @else
                    <h2 class="fb-panel-title"><span>Otomatik bildirim</span></h2>
                    <p class="fb-ops-body">{{ $announcement->body }}</p>
                    @if ($announcement->action_url)<a href="{{ $announcement->action_url }}" class="fb-inline-link">{{ $announcement->action_text ?: 'Bağlantıyı aç' }}</a>@endif
                @endif
                <div class="fb-ops-actions">
                    @if ($pushConfigured && ! $announcement->isExpired() && ! $announcement->isScheduled())
                        <form method="POST" action="{{ route('admin.announcements.push', $announcement) }}" data-confirm="Push bildirimi abone olan tüm alıcılara yeniden gönderilsin mi?">@csrf<button type="submit" class="fb-button">{{ $announcement->push_enabled ? 'Push’u yeniden gönder' : 'Push gönder' }}</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm="Duyuru herkesin bildirimlerinden silinsin mi?">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Sil</button></form>
                </div>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Alıcılar</span><small>{{ $readCount }}/{{ $recipients->total() }} okudu</small></h2>
                <ul class="fb-ops-ranking">
                    @forelse ($recipients as $recipient)
                        <li><a href="{{ route('admin.users.show', $recipient) }}">{{ $recipient->name }}</a><small>{{ $recipient->pivot->read_at ? 'Okudu · '.\Illuminate\Support\Carbon::parse($recipient->pivot->read_at)->format('d.m.Y H:i') : 'Okumadı' }}{{ $recipient->pivot->deleted_at ? ' · kaldırdı' : '' }}</small></li>
                    @empty
                        <li class="fb-ops-muted">Alıcı yok.</li>
                    @endforelse
                </ul>
                <div class="mt-4">{{ $recipients->links() }}</div>
            </section>
        </div>
    </div>
@endsection
