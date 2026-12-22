@extends('layouts.admin')

@section('title', 'Yazı yönetimi · Fresh Blogs')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-medium text-[#0b6e4f]">İçerik yönetimi</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Yazılar</h1></div><a href="{{ route('posts.create') }}" class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">Yeni yazı</a></div>
<div class="mt-8 overflow-hidden rounded-3xl border border-black/10 bg-white">
    <div class="flex flex-wrap gap-2 border-b border-black/10 p-4 text-sm"><a href="{{ route('admin.posts.index') }}" class="rounded-full px-3 py-2 hover:bg-black/5">Tümü</a><a href="{{ route('admin.posts.index', ['status' => 'published']) }}" class="rounded-full px-3 py-2 hover:bg-black/5">Yayında</a><a href="{{ route('admin.posts.index', ['status' => 'draft']) }}" class="rounded-full px-3 py-2 hover:bg-black/5">Taslak</a></div>
    <div class="divide-y divide-black/10">
        @forelse ($posts as $post)
            <div class="flex flex-wrap items-center justify-between gap-4 p-5"><div class="min-w-0"><a href="{{ route('posts.show', $post) }}" class="font-semibold hover:text-[#0b6e4f]">{{ $post->title }}</a><p class="mt-1 truncate text-sm text-[#6e6e73]">{{ $post->author->name }} · {{ $post->categories->pluck('name')->join(', ') ?: 'Kategorisiz' }}</p></div><div class="flex items-center gap-4 text-sm"><span class="rounded-full bg-black/5 px-3 py-1.5">{{ $post->status === 'published' ? 'Yayında' : 'Taslak' }}</span><a href="{{ route('posts.edit', $post) }}" class="font-semibold text-[#0b6e4f]">Düzenle</a><form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Bu yazı silinsin mi?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Sil</button></form></div></div>
        @empty
            <p class="p-6 text-sm text-[#6e6e73]">Yazı bulunamadı.</p>
        @endforelse
    </div>
    <div class="border-t border-black/10 p-5">{{ $posts->links() }}</div>
</div>
@endsection
