@extends('layouts.admin')

@section('title', 'Yazı yönetimi · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Yazılar</h1><p class="fb-page-count">{{ $posts->total() }} yazı</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('admin.posts.export', request()->only(['q', 'status', 'category'])) }}" class="fb-button">CSV indir</a><a href="{{ route('posts.create') }}" class="fb-button fb-button-primary">Yeni yazı</a></div>
        </header>

        <nav class="fb-toolbar-links mt-6" aria-label="Yayın durumuna göre süz">
            @foreach (['' => 'Tümü', 'published' => 'Yayında', 'scheduled' => 'Planlandı', 'draft' => 'Taslak', 'archived' => 'Arşiv'] as $value => $label)
                <a href="{{ route('admin.posts.index', array_filter([...request()->only(['q', 'category']), 'status' => $value])) }}" class="fb-toolbar-link {{ request('status', '') === $value ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('admin.posts.index') }}" class="fb-filter mt-3" role="search">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Başlık veya yazar ara" aria-label="Başlık veya yazar ara" class="fb-input">
            <select name="category" aria-label="Kategori" class="fb-input">
                <option value="">Tüm kategoriler</option>
                @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(request()->integer('category') === $category->id)>{{ $category->name }}</option>@endforeach
            </select>
            <button type="submit" class="fb-button">Süz</button>
            @if (request('q') || request('category'))<a href="{{ route('admin.posts.index', array_filter(['status' => request('status')])) }}" class="fb-button">Temizle</a>@endif
        </form>

        <div class="fb-post-list mt-5">
            @forelse ($posts as $post)
                <article class="fb-post-card">
                    
                    <div>
                        <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                        <div class="fb-post-card-meta">
                            <span class="fb-status-tag" data-status="{{ $post->statusLabel() }}">{{ $post->statusLabel() }}@if ($post->published_at) · {{ $post->published_at->format('d.m.Y H:i') }}@endif</span>
                            <span>{{ $post->author->name }}</span>
                            <span>{{ $post->categories->pluck('name')->join(', ') ?: 'Kategorisiz' }}</span>
                            <span>{{ number_format($post->views, 0, ',', '.') }} görüntülenme</span>
                            <span>{{ $post->comments_count }} yorum</span>
                        </div>
                        <div class="fb-row-actions">
                            <a href="{{ route('posts.edit', $post) }}">Düzenle</a>
                            <form method="POST" action="{{ route('admin.posts.toggle', $post) }}">@csrf<button type="submit">{{ $post->status === 'published' ? ($post->isScheduled() ? 'Planı iptal et' : 'Yayından kaldır') : 'Yayınla' }}</button></form>
                            @unless ($post->isPublished())
                                <details>
                                    <summary>{{ $post->isScheduled() ? 'Tarihi değiştir' : 'Planla' }}</summary>
                                    <form method="POST" action="{{ route('admin.posts.schedule', $post) }}">@csrf<input type="datetime-local" name="published_at" required value="{{ $post->isScheduled() ? $post->published_at->format('Y-m-d\TH:i') : '' }}" min="{{ now()->format('Y-m-d\TH:i') }}" aria-label="Yayın tarihi ve saati" class="fb-input"><button type="submit" class="fb-button">Planla</button></form>
                                </details>
                            @endunless
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Bu yazı yorumları ve görselleriyle birlikte silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="is-danger">Sil</button></form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="fb-empty">Bu süzgece uyan yazı bulunamadı.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $posts->links() }}</div>
    </div>
@endsection
