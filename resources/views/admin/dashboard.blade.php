@extends('layouts.admin')

@section('title', 'Yönetim özeti · Fresh Blogs')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs yönetimi</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Genel bakış</h1></div>
    <p class="text-sm text-[#6e6e73]">Bugünkü içerik ve topluluk özeti</p>
</div>
<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ([['Kullanıcı', $stats['users']], ['Toplam yazı', $stats['posts']], ['Yayındaki yazı', $stats['publishedPosts']], ['Yorum', $stats['comments']], ['Açık mesaj', $stats['openMessages']]] as [$label, $value])
        <div class="rounded-3xl border border-black/10 bg-white p-5"><p class="text-sm text-[#6e6e73]">{{ $label }}</p><p class="mt-3 text-3xl font-semibold tracking-tight">{{ number_format($value, 0, ',', '.') }}</p></div>
    @endforeach
</div>
<section class="mt-8 rounded-3xl border border-black/10 bg-white p-5 sm:p-7">
    <div class="flex items-center justify-between gap-4"><h2 class="text-xl font-semibold">Son yazılar</h2><a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-[#0b6e4f]">Tümünü gör →</a></div>
    <div class="mt-5 divide-y divide-black/10">
        @forelse ($recentPosts as $post)
            <div class="flex flex-wrap items-center justify-between gap-3 py-4"><div><a href="{{ route('posts.show', $post) }}" class="font-semibold hover:text-[#0b6e4f]">{{ $post->title }}</a><p class="mt-1 text-sm text-[#6e6e73]">{{ $post->author->name }} · {{ $post->status === 'published' ? 'Yayında' : 'Taslak' }}</p></div><span class="text-sm text-[#6e6e73]">{{ $post->created_at->format('d.m.Y') }}</span></div>
        @empty
            <p class="py-6 text-sm text-[#6e6e73]">Henüz yazı bulunmuyor.</p>
        @endforelse
    </div>
</section>
@endsection
