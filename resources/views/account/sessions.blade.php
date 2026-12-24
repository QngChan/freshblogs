@extends('layouts.fresh')

@section('title', 'Oturumlar · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Hesap güvenliği / Oturumlar</span><h1 class="fb-page-title">Açık oturumlar.</h1><p class="fb-page-lede">Hesabının hangi cihazlarda açık olduğunu kontrol et.</p></div></header><div class="fb-panel mt-8 p-0">@forelse ($sessions as $session)<div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--fb-line)] p-5 last:border-0"><div><p class="font-medium">{{ $session->user_agent ?: 'Bilinmeyen cihaz' }}</p><p class="mt-1 text-xs text-[var(--fb-muted)]">{{ $session->ip_address ?: 'IP bilgisi yok' }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}</p></div>@if ($session->is_current)<span class="fb-tag bg-[var(--fb-signal)] text-[var(--fb-signal-ink)]">Bu cihaz</span>@else<form method="POST" action="{{ route('account.sessions.destroy', $session->id) }}">@csrf @method('DELETE')<button type="submit" class="text-sm text-red-600">Kapat</button></form>@endif</div>@empty<div class="fb-empty"><strong>Açık oturum bulunamadı.</strong></div>@endforelse</div></main>
@endsection
