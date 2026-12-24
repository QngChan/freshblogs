@extends('layouts.fresh')

@section('title', 'Kontrol merkezi · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header">
            <div><span class="fb-mono-label">Kontrol merkezi / 01</span><h1 class="fb-page-title">Merhaba, {{ $user->name }}.</h1><p class="fb-page-lede">Fresh Blogs’taki fikirlerini, yazılarını ve hesabındaki son hareketleri tek bir sakin çalışma alanından takip et.</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('feed') }}" class="fb-button">Akışı keşfet <span aria-hidden="true">↗</span></a><a href="{{ route('posts.create') }}" class="fb-button fb-button-primary">Yeni yazı <span aria-hidden="true">＋</span></a></div>
        </header>

        <div class="fb-stat-grid">
            @foreach ([['Yazılarım', $stats['total_posts'], 'Toplam içerik'], ['Yayında', $stats['published_posts'], 'Okurla buluşan'], ['Görüntülenme', number_format($stats['total_views']), 'Toplam erişim'], ['Beğeni', number_format($stats['total_reactions']), 'Yazı etkileşimi'], ['Yorum', number_format($stats['total_comments']), 'Topluluk katkısı']] as [$label, $value, $hint])
                <div class="fb-stat"><span>{{ $label }} / {{ $hint }}</span><strong>{{ $value }}</strong></div>
            @endforeach
        </div>

        <div class="fb-layout-grid">
            <section class="fb-main-column">
                <div class="fb-section-row"><div><span class="fb-mono-label">İçerik alanın</span><h2>Son yazılarım</h2></div><a href="{{ route('authors.show', $user) }}" class="fb-inline-link text-xs">Profilimi gör ↗</a></div>
                <div class="fb-post-list">
                    @forelse ($myPosts as $post)
                        <a href="{{ $post->isPublished() ? route('posts.show', $post) : route('posts.edit', $post) }}" class="fb-post-card"><span class="fb-feed-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span><h3>{{ $post->title }}</h3><span class="fb-post-card-meta"><span>{{ $post->created_at?->format('d.m.Y') }}</span><span>{{ number_format($post->views) }} görüntülenme</span><span>{{ $post->reactions_count }} beğeni</span><span>{{ $post->comments_count }} yorum</span></span></span><span class="fb-card-arrow" aria-hidden="true">{{ $post->status === 'published' ? '↗' : '…' }}</span></a>
                    @empty
                        <div class="fb-empty"><strong>Henüz bir yazın yok.</strong><p>İlk fikrini yayınlayarak Fresh Blogs akışını başlat.</p><a href="{{ route('posts.create') }}" class="fb-button fb-button-primary mt-5">İlk yazını oluştur ↗</a></div>
                    @endforelse
                </div>

                <div class="fb-section-row"><div><span class="fb-mono-label">Topluluk</span><h2>Senin için seçtiklerimiz</h2></div><a href="{{ route('feed') }}" class="fb-inline-link text-xs">Keşfete git ↗</a></div>
                <div class="fb-post-list">
                    @forelse ($discoverPosts as $post)
                        <a href="{{ route('posts.show', $post) }}" class="fb-post-card"><span class="fb-feed-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span><h3>{{ $post->title }}</h3><span class="fb-post-card-meta"><span>{{ $post->author->name }}</span><span>{{ number_format($post->views) }} okunma</span><span>{{ $post->comments_count }} yorum</span></span></span><span class="fb-card-arrow" aria-hidden="true">↗</span></a>
                    @empty
                        <div class="fb-empty"><strong>Şu an keşfedilecek yayın bulunmuyor.</strong></div>
                    @endforelse
                </div>
            </section>

            <aside class="fb-side-column">
                <section class="fb-panel"><h2 class="fb-panel-title"><span>Bildirimler</span><a href="{{ route('notifications.index') }}">Tümü ↗</a></h2><div class="fb-note-list">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('notifications.index') }}" class="fb-note"><small>{{ $announcement->pivot->read_at ? 'Okundu' : 'Yeni' }}</small><strong class="mt-1 block text-sm">{{ $announcement->title }}</strong><p>{{ $announcement->body }}</p></a>
                    @empty
                        <p class="text-sm text-[var(--fb-muted)]">Yeni bildirimin yok.</p>
                    @endforelse
                </div></section>
                <section class="fb-panel"><h2 class="fb-panel-title"><span>Mesajlar</span><a href="{{ route('account.messages') }}">Tümü ↗</a></h2><div class="fb-note-list">
                    @forelse ($messages as $message)
                        <a href="{{ route('account.messages') }}" class="fb-note"><small>{{ $message->status === 'closed' ? 'Yanıtlandı' : 'Açık' }} · {{ $message->created_at?->diffForHumans() }}</small><strong class="mt-1 block text-sm">{{ $message->subject }}</strong></a>
                    @empty
                        <p class="text-sm text-[var(--fb-muted)]">Henüz mesajın yok.</p>
                    @endforelse
                </div></section>
                <section class="fb-panel"><h2 class="fb-panel-title"><span>Aktif oturum</span><a href="{{ route('account.sessions') }}">Yönet ↗</a></h2>
                    @forelse ($sessions as $session)
                        <div class="mt-4 border-b border-[var(--fb-line)] pb-3 last:border-0 last:pb-0"><strong class="block truncate text-sm">{{ $session->user_agent ?: 'Bilinmeyen cihaz' }}</strong><small class="mt-1 block text-[var(--fb-muted)]">{{ $session->ip_address ?: 'IP bilgisi yok' }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}</small>@if ($session->is_current)<span class="mt-2 inline-flex bg-[var(--fb-signal)] px-2 py-1 font-mono text-[10px] uppercase tracking-[.1em] text-[var(--fb-signal-ink)]">Bu cihaz</span>@endif</div>
                    @empty
                        <p class="mt-4 text-sm text-[var(--fb-muted)]">Aktif oturum bilgisi bulunamadı.</p>
                    @endforelse
                </section>
            </aside>
        </div>
    </main>
@endsection
