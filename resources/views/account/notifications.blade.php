@extends('layouts.fresh')

@section('title', 'Bildirimler · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Hesabın</p>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Bildirimler</h1>
            <p class="mt-3 text-sm text-[#6e6e73]">Fresh Blogs duyurularını ve yeni yazı bildirimlerini burada takip et.</p>
        </div>
        @if ($pushPublicKey)
            <button id="enable-push" type="button" data-public-key="{{ $pushPublicKey }}" data-subscribe-url="{{ route('push-subscriptions.store') }}" class="rounded-full bg-[#1d1d1f] px-4 py-2 text-sm font-semibold text-white">Tarayıcı bildirimlerini aç</button>
        @endif
    </div>
    <p id="push-status" class="mt-3 text-sm text-[#0b6e4f]" role="status"></p>
    <div class="mt-8 divide-y divide-black/10 rounded-3xl border border-black/10 bg-white px-5 sm:px-8">
        @forelse ($announcements as $announcement)
            <article class="py-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold">{{ $announcement->title }}</h2>
                        <p class="mt-2 text-sm leading-6 text-[#515154]">{{ $announcement->body }}</p>
                        @if ($announcement->action_url)
                            <a href="{{ $announcement->action_url }}" class="mt-3 inline-flex text-sm font-semibold text-[#0b6e4f]">{{ $announcement->action_text ?: 'Detaya git' }} →</a>
                        @endif
                    </div>
                    <div class="flex shrink-0 flex-col items-end gap-2">
                        @if (! $announcement->pivot->read_at)
                            <form method="POST" action="{{ route('notifications.read', $announcement) }}">
                                @csrf
                                <button class="whitespace-nowrap text-sm font-semibold text-[#0b6e4f]">Okundu işaretle</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $announcement) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-[#6e6e73]">Kaldır</button>
                        </form>
                    </div>
                </div>
                <time class="mt-3 block text-xs text-[#6e6e73]">{{ $announcement->published_at?->format('d.m.Y H:i') }}</time>
            </article>
        @empty
            <p class="py-8 text-sm text-[#6e6e73]">Henüz bildirimin yok.</p>
        @endforelse
        <div class="py-5">{{ $announcements->links() }}</div>
    </div>
</main>
@endsection

@push('scripts')
    @vite('resources/js/web-push.js')
@endpush
