@extends('layouts.fresh')

@php
    $contentLines = preg_split('/\r\n|\r|\n/', $post->body);
    $toc = collect($contentLines)
        ->filter(fn (string $line): bool => str_starts_with(trim($line), '## '))
        ->map(fn (string $line): array => ['title' => trim(substr(trim($line), 3)), 'id' => 'toc-'.str(trim(substr(trim($line), 3)))->slug()]);
@endphp

@section('title', $post->title.' — Fresh Blogs')

@section('content')
    <main class="fb-reading-page" data-reading-page>
        <article class="fb-reading-article">
            <a href="{{ route('feed') }}" class="fb-reading-back">← Akışa dön</a>
            <header class="fb-reading-header">
                <div class="fb-tag-list mt-0">@foreach ($post->categories as $category)<a href="{{ route('feed', ['category' => $category->slug]) }}" class="fb-tag">{{ $category->name }}</a>@endforeach</div>
                <h1>{{ $post->title }}</h1>
                @if ($post->excerpt)<p class="fb-reading-excerpt">{{ $post->excerpt }}</p>@endif
                <div class="fb-reading-meta"><a href="{{ route('authors.show', $post->author) }}" class="fb-inline-link">{{ $post->author->name }}</a><span>{{ $post->published_at?->format('d.m.Y') }}</span><span>{{ $post->read_time_minutes }} dk okuma</span><span>{{ number_format($post->views) }} görüntülenme</span></div>
                <div class="fb-reading-actions">
                    @auth
                        @if (! auth()->user()->is($post->author))<form method="POST" action="{{ route('authors.follow', $post->author) }}">@csrf<button class="fb-button" type="submit">Yazarı takip et ↗</button></form>@endif
                    @endauth
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('posts.show', $post)) }}" target="_blank" rel="noopener" class="fb-button">LinkedIn ↗</a><a href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.show', $post)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="fb-button">X ↗</a>
                </div>
                <div class="fb-reading-actions">
                    @auth
                        <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="up"><button class="fb-button {{ $currentReaction === 'up' ? 'bg-[var(--fb-signal)] text-[var(--fb-signal-ink)]' : '' }}" type="submit">↑ Faydalı</button></form>
                        <form method="POST" action="{{ route('posts.reaction', $post) }}">@csrf<input type="hidden" name="reaction" value="down"><button class="fb-button {{ $currentReaction === 'down' ? 'border-red-500 text-red-600' : '' }}" type="submit">↓ Katılmıyorum</button></form>
                        <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">@csrf<button class="fb-button" type="submit">{{ $isBookmarked ? '✓ Kayıtlarda' : '＋ Okuma listesine kaydet' }}</button></form>
                    @else
                        <a href="{{ route('login') }}" class="fb-button">Etkileşim için giriş yap ↗</a>
                    @endauth
                </div>
            </header>

            @if ($post->cover_image)<figure class="fb-reading-cover"><img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }} kapak görseli"></figure>@endif
            @if ($post->images->isNotEmpty())<div class="mt-4 grid gap-3 sm:grid-cols-2">@foreach ($post->images as $image)<figure class="border border-[var(--fb-line-strong)]"><img src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="{{ $image->alt ?: $post->title.' görseli' }}" class="h-full max-h-80 w-full object-cover"></figure>@endforeach</div>@endif
            @if ($toc->isNotEmpty())<nav aria-label="İçindekiler" class="fb-reading-toc"><span class="fb-mono-label">İçindekiler</span><ol>@foreach ($toc as $item)<li><a href="#{{ $item['id'] }}">{{ $loop->iteration }}. {{ $item['title'] }}</a></li>@endforeach</ol></nav>@endif
            @include('posts.poll', ['poll' => $post->poll])

            <div class="mt-8 flex items-center gap-3"><div class="h-px flex-1 bg-[var(--fb-line-strong)]"><div data-reading-progress class="h-full w-0 bg-[var(--fb-signal-ink)] transition-[width]"></div></div><span data-reading-percent class="fb-mono-label">0%</span></div>
            <div class="fb-reading-content" data-reading-content>
                @php($inCode = false)
                @foreach ($contentLines as $line)
                    @if (trim($line) === '```')
                        @php($inCode = ! $inCode)
                        @if ($inCode)<pre data-code-block class="fb-reading-code"><code>@else</code></pre>@endif
                    @elseif ($inCode){{ $line }}
                    @elseif (str_starts_with(trim($line), '## '))
                        @php($heading = trim(substr(trim($line), 3)))<h2 id="toc-{{ str($heading)->slug() }}">{{ $heading }}</h2>
                    @elseif (trim($line) === '')<div class="h-3"></div>
                    @else<p class="whitespace-pre-wrap">{{ $line }}</p>
                    @endif
                @endforeach
                @if ($inCode)</code></pre>@endif
            </div>

            <section class="fb-comments">
                <div class="flex items-end justify-between gap-4"><div><span class="fb-mono-label">Akış / Yanıtlar</span><h2 class="mt-2 text-2xl font-normal tracking-[-.06em]">Yorumlar ({{ $post->comments->count() }})</h2></div></div>
                @auth
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="fb-comment-form" data-giphy-form>@csrf<textarea name="body" minlength="2" maxlength="500" rows="4" placeholder="Bu yazı hakkında ne düşünüyorsun?"></textarea>@include('posts.partials.giphy-picker')@error('body')<p class="fb-form-error">{{ $message }}</p>@enderror @error('giphy_id')<p class="fb-form-error">{{ $message }}</p>@enderror<button class="fb-button fb-button-primary mt-3" type="submit">Yorum gönder ↗</button></form>
                @else
                    <p class="fb-status mt-4"><a href="{{ route('login') }}" class="fb-inline-link">Giriş yap</a> ve düşünceni paylaş.</p>
                @endauth
                <div class="mt-5">
                    @forelse ($post->comments as $comment)
                        <div id="comment-{{ $comment->id }}" class="fb-comment"><div class="fb-comment-head"><span>{{ $comment->user->name }} @if ($comment->is_best)<span class="bg-[var(--fb-signal)] px-2 py-1 font-mono text-[10px] uppercase text-[var(--fb-signal-ink)]">En iyi yanıt</span>@endif</span><time>{{ $comment->created_at?->diffForHumans() }}</time></div><p class="fb-comment-body">{{ $comment->body }}</p>@if ($comment->giphy_id)<img src="https://media.giphy.com/media/{{ $comment->giphy_id }}/giphy.gif" alt="Yorum GIF'i" loading="lazy">@endif
                            @auth
                                <div class="mt-3 flex flex-wrap gap-3"><form method="POST" action="{{ route('comments.reaction', $comment) }}">@csrf<input type="hidden" name="reaction" value="up"><button class="fb-inline-link text-xs" type="submit">↑ Faydalı</button></form><form method="POST" action="{{ route('comments.report', $comment) }}">@csrf<input type="hidden" name="reason" value="other"><button class="text-xs text-[var(--fb-muted)]" type="submit">Raporla</button></form>@if (auth()->id() === $post->user_id || auth()->user()->canManageContent())<form method="POST" action="{{ route('comments.best', $comment) }}">@csrf<button class="fb-inline-link text-xs" type="submit">En iyi yanıt yap</button></form>@endif</div>
                                <form method="POST" action="{{ route('comments.store', $post) }}" class="fb-comment-reply" data-giphy-form>@csrf<input type="hidden" name="parent_id" value="{{ $comment->id }}"><textarea name="body" minlength="2" maxlength="500" rows="2" placeholder="Yanıt yaz..."></textarea>@include('posts.partials.giphy-picker')<button class="fb-button mt-2" type="submit">Yanıtla ↗</button></form>
                            @endauth
                            @foreach ($comment->replies as $reply)<div id="comment-{{ $reply->id }}" class="fb-comment-reply"><div class="fb-comment-head"><span>{{ $reply->user->name }}</span><time>{{ $reply->created_at?->diffForHumans() }}</time></div><p class="fb-comment-body">{{ $reply->body }}</p>@if ($reply->giphy_id)<img src="https://media.giphy.com/media/{{ $reply->giphy_id }}/giphy.gif" alt="Yanıt GIF'i" loading="lazy">@endif</div>@endforeach
                        </div>
                    @empty
                        <p class="fb-empty">Henüz yorum yok. İlk düşünceyi sen bırak.</p>
                    @endforelse
                </div>
            </section>
        </article>
        <div class="fb-reading-toolbar" data-reading-toolbar role="toolbar" aria-label="Okuma ayarları"><span class="fb-reading-toolbar-progress" data-reading-percent>0%</span><div class="fb-reading-toolbar-group"><button type="button" data-font-size="smaller" aria-label="Yazıyı küçült">A−</button><span data-reading-size-label>Aa</span><button type="button" data-font-size="larger" aria-label="Yazıyı büyüt">A+</button></div><div class="fb-reading-toolbar-group"><button type="button" data-reading-width="narrow">Dar</button><button type="button" data-reading-width="balanced">Dengeli</button><button type="button" data-reading-width="wide">Geniş</button></div><button type="button" data-reading-mode aria-pressed="false">Okuma modu</button></div>
    </main>
@push('scripts')
    @vite('resources/js/giphy-comment-picker.js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const page = document.querySelector('[data-reading-page]'); const content = document.querySelector('[data-reading-content]'); const bars = document.querySelectorAll('[data-reading-progress]'); const percents = document.querySelectorAll('[data-reading-percent]'); const modeButtons = document.querySelectorAll('[data-reading-mode]'); if (!page || !content) return;
            const update = () => { const start = content.getBoundingClientRect().top + window.scrollY; const total = Math.max(content.offsetHeight - window.innerHeight, 1); const progress = Math.min(100, Math.max(0, ((window.scrollY - start) / total) * 100)); bars.forEach((bar) => { bar.style.width = `${progress}%`; }); percents.forEach((label) => { label.textContent = `${Math.round(progress)}%`; }); }; update(); window.addEventListener('scroll', update, {passive: true});
            const sizes = ['1rem', '1.125rem', '1.25rem']; let index = Math.min(2, Math.max(0, Number(localStorage.getItem('freshblogs_font_size') || 1))); content.style.fontSize = sizes[index]; const updateSizeLabel = () => document.querySelectorAll('[data-reading-size-label]').forEach((label) => { label.textContent = ['Küçük', 'Standart', 'Büyük'][index]; });
            const setMode = (active) => { page.dataset.readingModeActive = active ? 'true' : 'false'; modeButtons.forEach((button) => { button.setAttribute('aria-pressed', String(active)); button.textContent = active ? 'Okuma modundan çık' : 'Okuma modu'; }); }; document.querySelectorAll('[data-font-size]').forEach((button) => button.addEventListener('click', () => { index = button.dataset.fontSize === 'smaller' ? Math.max(0, index - 1) : Math.min(2, index + 1); content.style.fontSize = sizes[index]; localStorage.setItem('freshblogs_font_size', index); updateSizeLabel(); update(); })); document.querySelectorAll('[data-reading-width]').forEach((button) => button.addEventListener('click', () => { page.dataset.readingWidth = button.dataset.readingWidth; localStorage.setItem('freshblogs_reading_width', button.dataset.readingWidth); })); modeButtons.forEach((button) => button.addEventListener('click', () => setMode(page.dataset.readingModeActive !== 'true'))); const savedWidth = localStorage.getItem('freshblogs_reading_width'); page.dataset.readingWidth = ['narrow', 'balanced', 'wide'].includes(savedWidth) ? savedWidth : 'balanced'; updateSizeLabel(); document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && page.dataset.readingModeActive === 'true') setMode(false); }); document.querySelectorAll('[data-code-block]').forEach((block) => { const button = document.createElement('button'); button.type = 'button'; button.textContent = 'Kopyala'; button.className = 'absolute right-3 top-3 border border-white/30 bg-white/10 px-3 py-1 text-xs text-white'; button.addEventListener('click', async () => { await navigator.clipboard.writeText(block.innerText); button.textContent = 'Kopyalandı'; setTimeout(() => { button.textContent = 'Kopyala'; }, 1200); }); block.appendChild(button); });
        });
    </script>
@endpush
@endsection
