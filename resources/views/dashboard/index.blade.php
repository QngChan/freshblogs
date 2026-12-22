@extends('layouts.fresh')

@section('title', 'Kontrol merkezi · Fresh Blogs')

@section('content')
<main class="min-h-[calc(100svh-65px)] px-4 py-8 sm:px-6 lg:px-10">
    <div class="mx-auto max-w-7xl">
        <section class="min-w-0">
            <header class="flex flex-col gap-5 border-b border-black/10 pb-8 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-[#0b6e4f]">Genel bakış</p>
                    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em] sm:text-5xl">Merhaba, {{ $user->name }}.</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-[#515154]">Fresh Blogs'taki fikirlerini, yazılarını ve hesabındaki son hareketleri tek bir yerden takip et.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('feed') }}" class="inline-flex min-h-11 items-center rounded-full border border-black/10 px-4 text-sm font-semibold">Akışı keşfet</a>
                    <a href="{{ route('posts.create') }}" class="inline-flex min-h-11 items-center rounded-full bg-[#0b6e4f] px-4 text-sm font-semibold text-white">Yazı oluştur</a>
                </div>
            </header>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                @foreach ([['Yazılarım', $stats['total_posts'], 'Toplam içerik'], ['Yayında', $stats['published_posts'], 'Okuyucularla buluşan'], ['Görüntülenme', number_format($stats['total_views']), 'Toplam erişim'], ['Beğeni', number_format($stats['total_reactions']), 'Yazı etkileşimi'], ['Yorum', number_format($stats['total_comments']), 'Topluluk katkısı']] as [$label, $value, $hint])
                    <div class="rounded-3xl border border-black/10 bg-white p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#6e6e73]">{{ $label }}</p>
                        <p class="mt-4 text-3xl font-semibold tracking-[-0.05em]">{{ $value }}</p>
                        <p class="mt-1 text-xs text-[#6e6e73]">{{ $hint }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 grid gap-8 xl:grid-cols-[minmax(0,1.25fr)_minmax(280px,.75fr)]">
                <section>
                    <div class="flex items-end justify-between gap-4">
                        <div><p class="text-sm font-medium text-[#0b6e4f]">İçerik alanın</p><h2 class="mt-1 text-2xl font-semibold tracking-[-0.04em]">Son yazılarım</h2></div>
                        <a href="{{ route('authors.show', $user) }}" class="text-sm font-semibold text-[#0b6e4f]">Profilimi gör →</a>
                    </div>
                    <div class="mt-4 grid gap-3">
                        @forelse ($myPosts as $post)
                            <article class="rounded-3xl border border-black/10 bg-white p-5">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0"><p class="text-xs text-[#6e6e73]">{{ $post->created_at?->format('d.m.Y') }}</p><h3 class="mt-1 truncate text-lg font-semibold"><a href="{{ $post->isPublished() ? route('posts.show', $post) : route('posts.edit', $post) }}" class="hover:text-[#0b6e4f]">{{ $post->title }}</a></h3></div>
                                    <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $post->status === 'published' ? 'bg-[#0b6e4f]/10 text-[#0b6e4f]' : 'bg-black/5 text-[#515154]' }}">{{ $post->status === 'published' ? 'Yayında' : ($post->status === 'archived' ? 'Arşivde' : 'Taslak') }}</span>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-4 text-xs text-[#6e6e73]"><span>{{ number_format($post->views) }} görüntülenme</span><span>{{ $post->reactions_count }} beğeni</span><span>{{ $post->comments_count }} yorum</span></div>
                            </article>
                        @empty
                            <div class="rounded-3xl border border-dashed border-black/20 bg-white p-8 text-center"><p class="font-semibold">Henüz bir yazın yok.</p><p class="mt-2 text-sm text-[#6e6e73]">İlk fikrini yayınlayarak Fresh Blogs akışını başlat.</p><a href="{{ route('posts.create') }}" class="mt-4 inline-flex rounded-full bg-[#0b6e4f] px-4 py-2.5 text-sm font-semibold text-white">İlk yazını oluştur</a></div>
                        @endforelse
                    </div>
                </section>

                <aside class="grid content-start gap-4">
                    <div class="rounded-3xl border border-black/10 bg-white p-5">
                        <div class="flex items-center justify-between gap-3"><h2 class="font-semibold">Bildirimler</h2><a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-[#0b6e4f]">Tümü</a></div>
                        <div class="mt-4 grid gap-4">
                            @forelse ($announcements as $announcement)
                                <a href="{{ route('notifications.index') }}" class="block border-b border-black/10 pb-3 last:border-0 last:pb-0"><div class="flex gap-2"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $announcement->pivot->read_at ? 'bg-black/15' : 'bg-[#0b6e4f]' }}"></span><div><p class="text-sm font-semibold">{{ $announcement->title }}</p><p class="mt-1 line-clamp-2 text-xs leading-5 text-[#6e6e73]">{{ $announcement->body }}</p></div></div></a>
                            @empty
                                <p class="text-sm text-[#6e6e73]">Yeni bildirimin yok.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl border border-black/10 bg-white p-5">
                        <div class="flex items-center justify-between gap-3"><h2 class="font-semibold">Mesajlar</h2><a href="{{ route('account.messages') }}" class="text-xs font-semibold text-[#0b6e4f]">Tümü</a></div>
                        <div class="mt-4 grid gap-3">
                            @forelse ($messages as $message)
                                <a href="{{ route('account.messages') }}" class="rounded-2xl bg-black/5 p-3"><div class="flex items-center justify-between gap-2"><p class="truncate text-sm font-semibold">{{ $message->subject }}</p><span class="shrink-0 text-[10px] font-semibold text-[#6e6e73]">{{ $message->status === 'closed' ? 'Yanıtlandı' : 'Açık' }}</span></div><p class="mt-1 text-xs text-[#6e6e73]">{{ $message->created_at?->diffForHumans() }}</p></a>
                            @empty
                                <p class="text-sm text-[#6e6e73]">Henüz mesajın yok.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>

            <section class="mt-8">
                <div class="flex items-end justify-between gap-4"><div><p class="text-sm font-medium text-[#0b6e4f]">Topluluk</p><h2 class="mt-1 text-2xl font-semibold tracking-[-0.04em]">Senin için seçtiklerimiz</h2></div><a href="{{ route('feed') }}" class="text-sm font-semibold text-[#0b6e4f]">Keşfete git →</a></div>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @forelse ($discoverPosts as $post)
                        <a href="{{ route('posts.show', $post) }}" class="group overflow-hidden rounded-3xl border border-black/10 bg-white"><div class="h-32 overflow-hidden bg-[#0b6e4f]/10">@if ($post->cover_image)<img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@else<div class="h-full w-full bg-[radial-gradient(circle_at_30%_20%,#63d8b5,transparent_35%),linear-gradient(135deg,#0b6e4f,#10231c)]"></div>@endif</div><div class="p-4"><p class="text-xs text-[#6e6e73]">{{ $post->author->name }} · {{ number_format($post->views) }} okunma</p><h3 class="mt-2 line-clamp-2 font-semibold leading-5 group-hover:text-[#0b6e4f]">{{ $post->title }}</h3><p class="mt-2 text-xs text-[#6e6e73]">{{ $post->comments_count }} yorum</p></div></a>
                    @empty
                        <p class="text-sm text-[#6e6e73]">Şu an keşfedilecek yayın bulunmuyor.</p>
                    @endforelse
                </div>
            </section>

            <section class="mt-8 rounded-3xl border border-black/10 bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-4"><div><p class="text-sm font-medium text-[#0b6e4f]">Hesap güvenliği</p><h2 class="mt-1 text-xl font-semibold">Aktif oturumun</h2></div><a href="{{ route('account.sessions') }}" class="text-sm font-semibold text-[#0b6e4f]">Oturumları yönet →</a></div>
                @forelse ($sessions as $session)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-black/5 p-4"><div><p class="text-sm font-semibold">{{ $session->user_agent ?: 'Bilinmeyen cihaz' }}</p><p class="mt-1 text-xs text-[#6e6e73]">{{ $session->ip_address ?: 'IP bilgisi yok' }} · {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}</p></div>@if ($session->is_current)<span class="rounded-full bg-[#0b6e4f]/10 px-3 py-1.5 text-xs font-semibold text-[#0b6e4f]">Bu cihaz</span>@endif</div>
                @empty
                    <p class="mt-4 text-sm text-[#6e6e73]">Aktif oturum bilgisi bulunamadı.</p>
                @endforelse
            </section>
        </section>
    </div>
</main>
@endsection
