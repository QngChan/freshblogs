@extends('layouts.fresh')

@php
    $contentLines = preg_split('/\r\n|\r|\n/', $post->body);
    $toc = collect($contentLines)
        ->filter(fn (string $line): bool => str_starts_with(trim($line), '## '))
        ->map(fn (string $line): array => [
            'title' => trim(substr(trim($line), 3)),
            'id' => 'toc-'.str(trim(substr(trim($line), 3)))->slug(),
        ]);
@endphp

@section('title', $post->title.' — Fresh Blogs')

@section('content')
<main class="reading-page min-h-[calc(100svh-65px)] px-4 py-8 sm:px-6 lg:px-10" data-reading-page>
    <div class="reading-progress-rail" aria-hidden="true"><div data-reading-progress-rail></div></div>
    <article class="reading-article mx-auto max-w-3xl">
        <a href="{{ route('feed') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-[#515154] hover:text-[#0b6e4f]">← Akışa dön</a>

        <header class="mt-12 border-b border-black/10 pb-8">
            <div class="flex flex-wrap gap-2">
                @foreach ($post->categories as $category)
                    <span class="rounded-full bg-[#0b6e4f]/10 px-3 py-1.5 text-xs font-semibold text-[#0b6e4f]">{{ $category->name }}</span>
                @endforeach
            </div>
            <h1 class="mt-5 text-4xl font-semibold leading-tight tracking-[-0.05em] sm:text-6xl">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mt-5 text-lg leading-8 text-[#515154]">{{ $post->excerpt }}</p>
            @endif
            <div class="mt-7 flex flex-wrap items-center gap-4 text-sm text-[#515154]">
                <a href="{{ route('authors.show', $post->author) }}" class="font-semibold text-[#1d1d1f] hover:text-[#0b6e4f]">{{ $post->author->name }}</a>
                <span>{{ $post->published_at?->format('d.m.Y') }}</span>
                <span>· {{ $post->read_time_minutes }} dk</span>
                <span>{{ $post->views }} görüntülenme</span>
            </div>
            <div class="mt-5 flex flex-wrap items-center gap-2">
                @auth
                    @if (! auth()->user()->is($post->author))
                        <form method="POST" action="{{ route('authors.follow', $post->author) }}">
                            @csrf
                            <button class="min-h-10 rounded-full border border-black/10 px-4 text-xs font-semibold">Yazarı takip et</button>
                        </form>
                    @endif
                @endauth
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('posts.show', $post)) }}" target="_blank" rel="noopener" class="min-h-10 rounded-full border border-black/10 px-4 py-2 text-xs font-semibold">LinkedIn’de paylaş</a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.show', $post)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="min-h-10 rounded-full border border-black/10 px-4 py-2 text-xs font-semibold">X’te paylaş</a>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @auth
                    <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="up"><button class="min-h-11 rounded-full border px-4 text-sm font-semibold {{ $currentReaction === 'up' ? 'border-[#0b6e4f] bg-[#0b6e4f]/10 text-[#0b6e4f]' : 'border-black/10' }}">↑ Faydalı</button></form>
                    <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="down"><button class="min-h-11 rounded-full border px-4 text-sm font-semibold {{ $currentReaction === 'down' ? 'border-red-500 bg-red-500/10 text-red-600' : 'border-black/10' }}">↓ Katılmıyorum</button></form>
                    <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">@csrf<button class="min-h-11 rounded-full border border-black/10 px-4 text-sm font-semibold">{{ $isBookmarked ? '✓ Kayıtlarda' : '＋ Okuma listesine kaydet' }}</button></form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-full border border-black/10 px-4 text-sm font-semibold">Etkileşim için giriş yap</a>
                @endauth
            </div>
        </header>

        @if ($post->cover_image)
            <figure class="mt-8 overflow-hidden rounded-3xl border border-black/10"><img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }} kapak görseli" class="max-h-[32rem] w-full object-cover"></figure>
        @endif
        @if ($post->images->isNotEmpty())
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($post->images as $image)
                    <figure class="overflow-hidden rounded-2xl border border-black/10"><img src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="{{ $image->alt ?: $post->title.' görseli' }}" class="h-full max-h-80 w-full object-cover"></figure>
                @endforeach
            </div>
        @endif
        @if ($toc->isNotEmpty())
            <nav aria-label="İçindekiler" class="mt-8 rounded-3xl border border-black/10 bg-white p-5"><h2 class="text-sm font-semibold">İçindekiler</h2><ol class="mt-3 grid gap-2 text-sm text-[#0b6e4f]">@foreach ($toc as $item)<li><a href="#{{ $item['id'] }}" class="hover:underline">{{ $loop->iteration }}. {{ $item['title'] }}</a></li>@endforeach</ol></nav>
        @endif
        @include('posts.poll', ['poll' => $post->poll])

        <div class="mt-8 flex items-center justify-between gap-3"><div class="h-1 flex-1 overflow-hidden rounded-full bg-black/10" aria-label="Okuma ilerlemesi"><div data-reading-progress class="h-full w-0 rounded-full bg-[#0b6e4f] transition-[width]"></div></div><div class="flex gap-1 text-xs"><button type="button" data-font-size="smaller" class="rounded-full border border-black/10 px-2 py-1">A−</button><button type="button" data-font-size="larger" class="rounded-full border border-black/10 px-2 py-1">A+</button><button type="button" data-reading-mode class="rounded-full border border-black/10 px-2 py-1">Okuma modu</button></div></div>
        <div class="reading-content mt-10 text-lg leading-9 text-[#1d1d1f]" data-reading-content>
            @php($inCode = false)
            @foreach ($contentLines as $line)
                @if (trim($line) === '```')
                    @php($inCode = ! $inCode)
                    @if ($inCode)<pre data-code-block class="relative my-6 overflow-x-auto rounded-2xl bg-[#1d1d1f] p-5 text-sm leading-6 text-white"><code>@else</code></pre>@endif
                @elseif ($inCode){{ $line }}
                @elseif (str_starts_with(trim($line), '## '))
                    @php($heading = trim(substr(trim($line), 3)))<h2 id="toc-{{ str($heading)->slug() }}" class="mb-3 mt-10 text-2xl font-semibold leading-tight tracking-tight">{{ $heading }}</h2>
                @elseif (trim($line) === '')<div class="h-4"></div>
                @else<p class="whitespace-pre-wrap">{{ $line }}</p>
                @endif
            @endforeach
            @if ($inCode)</code></pre>@endif
        </div>

        <section class="mt-16 border-t border-black/10 pt-8">
            <h2 class="text-xl font-semibold">◌ Yorumlar ({{ $post->comments->count() }})</h2>
            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-5 rounded-3xl bg-white p-5" data-giphy-form>
                    @csrf
                    <textarea name="body" minlength="2" maxlength="500" rows="4" class="w-full resize-y rounded-2xl border border-black/10 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0b6e4f]" placeholder="Bu yazı hakkında ne düşünüyorsun?"></textarea>
                    @include('posts.partials.giphy-picker')
                    @error('body')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    @error('giphy_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    <button class="mt-3 min-h-11 rounded-full bg-[#0b6e4f] px-5 text-sm font-semibold text-white">Yorum gönder</button>
                </form>
            @else
                <p class="mt-5 rounded-2xl bg-black/5 p-4 text-sm text-[#515154]"><a href="{{ route('login') }}" class="font-semibold text-[#0b6e4f]">Giriş yap</a> ve düşünceni paylaş.</p>
            @endauth

            <div class="mt-5 grid gap-3">
                @forelse ($post->comments as $comment)
                    <div id="comment-{{ $comment->id }}" class="rounded-2xl bg-white p-4">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold"><span>{{ $comment->user->name }} @if ($comment->is_best)<span class="rounded-full bg-[#0b6e4f]/10 px-2 py-1 text-[#0b6e4f]">En iyi yanıt</span>@endif</span><span class="font-normal text-[#6e6e73]">{{ $comment->created_at?->diffForHumans() }}</span></div>
                        <p class="mt-2 text-sm leading-6 text-[#515154]">{{ $comment->body }}</p>
                        @if ($comment->giphy_id)<img src="https://media.giphy.com/media/{{ $comment->giphy_id }}/giphy.gif" alt="Yorum GIF'i" loading="lazy" class="mt-3 max-h-64 rounded-2xl">@endif
                        @auth
                            <div class="mt-3 flex flex-wrap gap-3"><form method="POST" action="{{ route('comments.reaction', $comment) }}">@csrf<input type="hidden" name="reaction" value="up"><button class="text-xs font-semibold text-[#0b6e4f]">↑ Faydalı</button></form><form method="POST" action="{{ route('comments.report', $comment) }}">@csrf<input type="hidden" name="reason" value="other"><button class="text-xs font-semibold text-[#515154]">Raporla</button></form>@if (auth()->id() === $post->user_id || auth()->user()->canManageContent())<form method="POST" action="{{ route('comments.best', $comment) }}">@csrf<button class="text-xs font-semibold text-[#0b6e4f]">En iyi yanıt yap</button></form>@endif</div>
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4 border-l-2 border-black/10 pl-3" data-giphy-form>
                                @csrf
                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                <textarea name="body" minlength="2" maxlength="500" rows="2" class="w-full rounded-xl border border-black/10 px-3 py-2 text-sm" placeholder="Yanıt yaz..."></textarea>
                                @include('posts.partials.giphy-picker')
                                @error('giphy_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                                <button class="ml-2 mt-2 rounded-full border border-black/10 px-3 py-2 text-xs font-semibold">Yanıtla</button>
                            </form>
                        @endauth
                        @foreach ($comment->replies as $reply)
                            <div id="comment-{{ $reply->id }}" class="mt-4 border-l-2 border-[#0b6e4f]/30 pl-4"><p class="text-xs font-semibold">{{ $reply->user->name }}</p><p class="mt-1 text-sm leading-6 text-[#515154]">{{ $reply->body }}</p>@if ($reply->giphy_id)<img src="https://media.giphy.com/media/{{ $reply->giphy_id }}/giphy.gif" alt="Yanıt GIF'i" loading="lazy" class="mt-2 max-h-40 rounded-xl">@endif</div>
                        @endforeach
                    </div>
                @empty
                    <p class="text-sm text-[#515154]">Henüz yorum yok. İlk düşünceyi sen bırak.</p>
                @endforelse
            </div>
        </section>
    </article>
    <div class="reading-toolbar" data-reading-toolbar role="toolbar" aria-label="Okuma ayarları">
        <span class="reading-toolbar-progress" data-reading-percent>0%</span>
        <div class="reading-toolbar-group" aria-label="Metin boyutu">
            <button type="button" data-font-size="smaller" aria-label="Yazıyı küçült">A−</button>
            <span data-reading-size-label>Aa</span>
            <button type="button" data-font-size="larger" aria-label="Yazıyı büyüt">A+</button>
        </div>
        <div class="reading-toolbar-group" aria-label="İçerik genişliği">
            <button type="button" data-reading-width="narrow" aria-label="Dar içerik genişliği">Dar</button>
            <button type="button" data-reading-width="balanced" aria-label="Dengeli içerik genişliği">Dengeli</button>
            <button type="button" data-reading-width="wide" aria-label="Geniş içerik genişliği">Geniş</button>
        </div>
        <button type="button" class="reading-toolbar-exit" data-reading-mode aria-pressed="false">Okuma modundan çık</button>
    </div>
</main>

@push('scripts')
    @vite('resources/js/giphy-comment-picker.js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const page = document.querySelector('[data-reading-page]');
            const bar = document.querySelector('[data-reading-progress]');
            const rail = document.querySelector('[data-reading-progress-rail]');
            const percent = document.querySelector('[data-reading-percent]');
            const content = document.querySelector('[data-reading-content]');
            const modeButtons = document.querySelectorAll('[data-reading-mode]');
            if (!page || !content) return;
            const update = () => {
                const start = content.getBoundingClientRect().top + window.scrollY;
                const total = Math.max(content.offsetHeight - window.innerHeight, 1);
                const progress = Math.min(100, Math.max(0, ((window.scrollY - start) / total) * 100));
                if (bar) bar.style.width = `${progress}%`;
                if (rail) rail.style.width = `${progress}%`;
                if (percent) percent.textContent = `${Math.round(progress)}%`;
            };
            update();
            window.addEventListener('scroll', update, { passive: true });
            const sizes = ['1rem', '1.125rem', '1.25rem'];
            let index = Math.min(sizes.length - 1, Math.max(0, Number(localStorage.getItem('freshblogs_font_size') || 1)));
            content.style.fontSize = sizes[index];
            const updateSizeLabel = () => { document.querySelectorAll('[data-reading-size-label]').forEach((label) => { label.textContent = ['Küçük', 'Standart', 'Büyük'][index]; }); };
            const setMode = (active) => { page.dataset.readingModeActive = active ? 'true' : 'false'; modeButtons.forEach((button) => { button.setAttribute('aria-pressed', String(active)); button.textContent = active ? 'Okuma modundan çık' : 'Okuma modu'; }); if (active) window.scrollTo({ top: Math.max(0, content.getBoundingClientRect().top + window.scrollY - 32), behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); };
            document.querySelectorAll('[data-font-size]').forEach((button) => { button.addEventListener('click', () => { index = button.dataset.fontSize === 'smaller' ? Math.max(0, index - 1) : Math.min(sizes.length - 1, index + 1); content.style.fontSize = sizes[index]; localStorage.setItem('freshblogs_font_size', index); updateSizeLabel(); update(); }); });
            document.querySelectorAll('[data-reading-width]').forEach((button) => { button.addEventListener('click', () => { page.dataset.readingWidth = button.dataset.readingWidth; localStorage.setItem('freshblogs_reading_width', button.dataset.readingWidth); }); });
            modeButtons.forEach((button) => { button.addEventListener('click', () => { setMode(page.dataset.readingModeActive !== 'true'); }); });
            const savedWidth = localStorage.getItem('freshblogs_reading_width');
            page.dataset.readingWidth = ['narrow', 'balanced', 'wide'].includes(savedWidth) ? savedWidth : 'balanced';
            updateSizeLabel();
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && page.dataset.readingModeActive === 'true') setMode(false); });
            document.querySelectorAll('[data-code-block]').forEach((block) => { const button = document.createElement('button'); button.type = 'button'; button.textContent = 'Kopyala'; button.className = 'absolute right-3 top-3 rounded-full bg-white/15 px-3 py-1 text-xs text-white'; button.addEventListener('click', async () => { await navigator.clipboard.writeText(block.innerText); button.textContent = 'Kopyalandı'; setTimeout(() => { button.textContent = 'Kopyala'; }, 1200); }); block.appendChild(button); });
        });
    </script>
@endpush
@endsection
