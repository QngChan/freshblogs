@extends('layouts.fresh')

@section('title', 'Bildirimler · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Bildirimler</h1><p class="fb-page-lede">{{ $unreadCount ? $unreadCount.' okunmamış bildirimin var.' : 'Okunmamış bildirimin yok.' }}</p></div>
            <div class="fb-header-actions">
                @if ($unreadCount)
                    <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button type="submit" class="fb-button">Tümünü okundu say</button></form>
                @endif
                @if ($pushPublicKey)
                    <button id="push-toggle" type="button" data-public-key="{{ $pushPublicKey }}" data-url="{{ route('push-subscriptions.store') }}" class="fb-button fb-button-primary">Tarayıcı bildirimlerini aç</button>
                @endif
            </div>
        </header>
        <p id="push-status" class="fb-push-status" role="status"></p>
        <div class="fb-post-list mt-8">
            @forelse ($announcements as $announcement)
                @php($isUnread = $announcement->pivot->read_at === null)
                <article class="fb-post-card {{ $isUnread ? 'is-unread' : '' }}">
                    
                    <div>
                        <span class="fb-card-kicker">{{ $announcement->published_at?->diffForHumans() }}</span>
                        <h2>@if ($isUnread)<span class="fb-unread-dot" role="img" aria-label="Okunmadı"></span> @endif<a href="{{ route('notifications.open', $announcement) }}">{{ $announcement->title }}</a></h2>
                        <p class="whitespace-pre-line">{{ $announcement->body }}</p>
                        @if ($announcement->action_url)
                            <a href="{{ route('notifications.open', $announcement) }}" class="fb-inline-link mt-3 inline-block text-xs">{{ $announcement->action_text ?: 'Detaya git' }}</a>
                        @endif
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        @if ($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $announcement) }}">@csrf<button type="submit" class="fb-text-button">Okundu</button></form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $announcement) }}">@csrf @method('DELETE')<button type="submit" class="fb-text-button fb-text-muted">Kaldır</button></form>
                    </div>
                </article>
            @empty
                <div class="fb-empty"><strong>Henüz bildirimin yok.</strong><p>Yeni bir duyuru, yorum veya yanıt geldiğinde burada görünür.</p></div>
            @endforelse
        </div>
        <div class="mt-6">{{ $announcements->links() }}</div>
    </main>
@endsection

@push('scripts')@vite('resources/js/features/web-push.js')@endpush
