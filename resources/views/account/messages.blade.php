@extends('layouts.fresh')

@section('title', 'Mesajlarım · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><h1 class="fb-page-title">Mesajlarım</h1></div><a href="{{ route('contact.create') }}" class="fb-button fb-button-primary">Yeni mesaj</a></header><div class="mt-8 grid gap-3">@forelse ($messages as $message)<article class="fb-panel"><div class="flex flex-wrap items-start justify-between gap-4"><div><h2 class="text-lg font-semibold">{{ $message->subject }}</h2><p class="fb-page-count">{{ $message->created_at?->format('d.m.Y H:i') }}</p></div><span class="fb-tag">{{ ['open' => 'Açık', 'in_progress' => 'İnceleniyor', 'closed' => 'Yanıtlandı'][$message->status] ?? $message->status }}</span></div><p class="mt-4 whitespace-pre-line text-sm leading-7 text-[var(--fb-muted)]">{{ $message->body }}</p>@if ($message->reply)<div class="mt-5 bg-[var(--fb-faint)] p-4"><span class="fb-label font-semibold">Yönetim yanıtı</span><p class="mt-2 whitespace-pre-line text-sm leading-7">{{ $message->reply }}</p></div>@endif</article>@empty<div class="fb-empty"><strong>Henüz mesaj göndermedin.</strong><p>Bir konu varsa bize yazabilirsin.</p></div>@endforelse</div><div class="mt-6">{{ $messages->links() }}</div></main>
@endsection
