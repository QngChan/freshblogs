@extends('layouts.fresh')

@section('title', 'Mesajlarım · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs destek</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Mesajlarım</h1></div>
        <a href="{{ route('contact.create') }}" class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">Yeni mesaj</a>
    </div>
    <div class="mt-8 grid gap-4">
        @forelse ($messages as $message)
            <article class="rounded-3xl border border-black/10 bg-white p-6">
                <div class="flex flex-wrap items-start justify-between gap-4"><h2 class="font-semibold">{{ $message->subject }}</h2><span class="rounded-full bg-black/5 px-3 py-1.5 text-xs font-semibold">{{ $message->status === 'closed' ? 'Yanıtlandı' : 'Açık' }}</span></div>
                <p class="mt-4 whitespace-pre-line text-sm leading-6 text-[#515154]">{{ $message->body }}</p>
                @if ($message->reply)
                    <div class="mt-5 rounded-2xl bg-[#0b6e4f]/10 p-4"><p class="text-xs font-semibold text-[#0b6e4f]">Yönetim yanıtı</p><p class="mt-2 whitespace-pre-line text-sm leading-6">{{ $message->reply }}</p></div>
                @endif
                <time class="mt-4 block text-xs text-[#6e6e73]">{{ $message->created_at?->format('d.m.Y H:i') }}</time>
            </article>
        @empty
            <p class="rounded-3xl border border-black/10 bg-white p-6 text-sm text-[#6e6e73]">Henüz mesaj göndermedin.</p>
        @endforelse
        <div>{{ $messages->links() }}</div>
    </div>
</main>
@endsection
