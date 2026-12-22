@extends('layouts.fresh')

@section('title', 'Arşiv · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-4xl px-4 py-10 sm:px-6 lg:px-10"><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs arşivi</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Tüm yazılar.</h1><p class="mt-3 text-sm text-[#6e6e73]">Yeni fikirlerden geçmiş notlara kadar Fresh Blogs arşivi.</p><div class="mt-8 divide-y divide-black/10 rounded-3xl border border-black/10 bg-white px-6 sm:px-8">@forelse ($posts as $post)<article class="py-5"><p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#0b6e4f]">{{ $post->published_at?->format('F Y') }}</p><h2 class="mt-2 text-xl font-semibold"><a href="{{ route('posts.show', $post) }}" class="hover:text-[#0b6e4f]">{{ $post->title }}</a></h2><p class="mt-2 text-sm text-[#6e6e73]">{{ $post->author->name }} · {{ $post->read_time_minutes }} dk okuma</p></article>@empty<p class="py-8 text-sm text-[#6e6e73]">Arşiv henüz boş.</p>@endforelse</div><div class="mt-6">{{ $posts->links() }}</div></main>
@endsection
