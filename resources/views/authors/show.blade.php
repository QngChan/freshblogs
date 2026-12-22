@extends('layouts.fresh')

@section('title', $author->name.' · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-4xl px-4 py-10 sm:px-6 lg:px-10">
    <section class="rounded-3xl border border-black/10 bg-white p-6 sm:p-8"><div class="flex flex-wrap items-center justify-between gap-5"><div><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs yazarı</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">{{ $author->name }}</h1><p class="mt-3 text-sm text-[#6e6e73]">{{ $followersCount }} takipçi · {{ $author->posts()->published()->count() }} yayınlanmış yazı</p></div>@auth @if (! auth()->user()->is($author))<form method="POST" action="{{ route('authors.follow', $author) }}">@csrf<button class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">{{ $isFollowing ? 'Takibi bırak' : 'Takip et' }}</button></form>@endif @endauth</div></section>
    <section class="mt-8 grid gap-4">@forelse ($posts as $post)<article class="rounded-3xl border border-black/10 bg-white p-6"><div class="flex flex-wrap gap-2">@foreach ($post->categories as $category)<span class="rounded-full bg-[#0b6e4f]/10 px-3 py-1 text-xs font-semibold text-[#0b6e4f]">{{ $category->name }}</span>@endforeach</div><h2 class="mt-4 text-2xl font-semibold tracking-tight"><a href="{{ route('posts.show', $post) }}" class="hover:text-[#0b6e4f]">{{ $post->title }}</a></h2><p class="mt-2 text-sm leading-6 text-[#6e6e73]">{{ $post->excerpt }}</p><p class="mt-4 text-xs text-[#6e6e73]">{{ $post->published_at?->format('d.m.Y') }} · {{ $post->read_time_minutes }} dk okuma</p></article>@empty<p class="rounded-3xl border border-black/10 bg-white p-6 text-sm text-[#6e6e73]">Bu yazar henüz yayın yapmadı.</p>@endforelse</section><div class="mt-6">{{ $posts->links() }}</div>
</main>
@endsection
