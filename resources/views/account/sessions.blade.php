@extends('layouts.fresh')

@section('title', 'Oturumlar · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Hesap güvenliği</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Açık oturumlar</h1>
    <p class="mt-3 text-sm text-[#6e6e73]">Hesabının hangi cihazlarda açık olduğunu kontrol et.</p>

    <div class="mt-8 divide-y divide-black/10 rounded-3xl border border-black/10 bg-white px-6">
        @forelse ($sessions as $session)
            <div class="flex flex-wrap items-center justify-between gap-4 py-5">
                <div>
                    <p class="font-semibold">{{ $session->user_agent ?: 'Bilinmeyen cihaz' }}</p>
                    <p class="mt-1 text-xs text-[#6e6e73]">
                        {{ $session->ip_address ?: 'IP bilgisi yok' }} ·
                        {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                    </p>
                </div>

                @if ($session->is_current)
                    <span class="rounded-full bg-[#0b6e4f]/10 px-3 py-1.5 text-xs font-semibold text-[#0b6e4f]">Bu cihaz</span>
                @else
                    <form method="POST" action="{{ route('account.sessions.destroy', $session->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-semibold text-red-600">Kapat</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="py-8 text-sm text-[#6e6e73]">Açık oturum bulunamadı.</p>
        @endforelse
    </div>
</main>
@endsection
