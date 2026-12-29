@extends('layouts.fresh')

@section('title', 'Oturumlar · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Açık oturumlar</h1><p class="fb-page-lede">Hesabının hangi cihazlarda açık olduğunu kontrol et.</p></div>
            @if ($sessions->count() > 1)
                <form method="POST" action="{{ route('account.sessions.destroy-others') }}">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Diğer oturumları kapat</button></form>
            @endif
        </header>
        @include('settings.partials.tabs')
        <div class="fb-panel mt-8 grid divide-y divide-[var(--fb-line)]">
            @forelse ($sessions as $session)
                <div class="flex flex-wrap items-center justify-between gap-4 py-4">
                    <div class="min-w-0"><p class="font-medium" title="{{ $session->user_agent }}">{{ $session->device }}</p><p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $session->ip_address ?: 'IP bilgisi yok' }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}</p></div>
                    @if ($session->is_current)
                        <span class="fb-tag fb-tag-signal">Bu cihaz</span>
                    @else
                        <form method="POST" action="{{ route('account.sessions.destroy', $session->id) }}">@csrf @method('DELETE')<button type="submit" class="fb-text-button fb-text-danger">Kapat</button></form>
                    @endif
                </div>
            @empty
                <div class="fb-empty"><strong>Açık oturum bulunamadı.</strong></div>
            @endforelse
        </div>
    </main>
@endsection
