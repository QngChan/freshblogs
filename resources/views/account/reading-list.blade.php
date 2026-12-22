@extends('layouts.fresh')

@section('title', $title.' · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-medium text-[#0b6e4f]">Hesabın</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">{{ $title }}</h1></div><div class="flex gap-2 text-sm"><a href="{{ route('reading.saved') }}" class="rounded-full px-3 py-2 hover:bg-black/5">Kayıtlar</a><a href="{{ route('reading.history') }}" class="rounded-full px-3 py-2 hover:bg-black/5">Geçmiş</a></div></div><div class="mt-8 grid gap-4">@forelse ($items as $item)<article class="rounded-3xl border border-black/10 bg-white p-5"><p class="text-xs text-[#6e6e73]">{{ $item->post->author->name }} · {{ ($item->last_read_at ?? $item->created_at)?->diffForHumans() }}</p><h2 class="mt-2 text-xl font-semibold"><a href="{{ route('posts.show', $item->post) }}" class="hover:text-[#0b6e4f]">{{ $item->post->title }}</a></h2><p class="mt-2 text-sm text-[#6e6e73]">{{ $item->post->excerpt }}</p></article>@empty<p class="rounded-3xl border border-black/10 bg-white p-6 text-sm text-[#6e6e73]">{{ $emptyMessage }}</p>@endforelse</div><div class="mt-6">{{ $items->links() }}</div></main>
@endsection
