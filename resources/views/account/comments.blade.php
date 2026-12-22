@extends('layouts.fresh')

@section('title', 'Yorumlarım · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Hesabın</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Yorumlarım</h1>
    <div class="mt-8 divide-y divide-black/10 rounded-3xl border border-black/10 bg-white px-6">
        @forelse ($comments as $comment)
            <article class="py-5">
                <a href="{{ route('posts.show', $comment->post) }}#comment-{{ $comment->id }}" class="font-semibold hover:text-[#0b6e4f]">{{ $comment->post->title }}</a>
                <p class="mt-2 text-sm leading-6 text-[#515154]">{{ $comment->body ?: 'GIF yorumu' }}</p>
                <time class="mt-2 block text-xs text-[#6e6e73]">{{ $comment->created_at?->diffForHumans() }}</time>
            </article>
        @empty
            <p class="py-8 text-sm text-[#6e6e73]">Henüz yorum yapmadın.</p>
        @endforelse
        <div class="py-5">{{ $comments->links() }}</div>
    </div>
</main>
@endsection
