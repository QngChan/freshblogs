@extends('layouts.fresh')

@section('title', 'İletişim · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-2xl px-4 py-10 sm:px-6"><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs destek</p><h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Bize yaz.</h1><p class="mt-3 text-sm leading-6 text-[#6e6e73]">Önerini, sorunu veya geri bildirimini gönder. Mesajını hesabınla birlikte güvenli şekilde kaydediyoruz.</p><form method="POST" action="{{ route('contact.store') }}" class="mt-8 grid gap-5 rounded-3xl border border-black/10 bg-white p-6 sm:p-8">@csrf
    <div><label for="subject" class="text-sm font-semibold">Konu</label><input id="subject" name="subject" value="{{ old('subject') }}" required class="mt-2 min-h-12 w-full rounded-2xl border border-black/10 px-4 outline-none focus:border-[#0b6e4f]">@error('subject')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div><label for="body" class="text-sm font-semibold">Mesajın</label><textarea id="body" name="body" rows="8" required class="mt-2 w-full rounded-2xl border border-black/10 px-4 py-3 leading-7 outline-none focus:border-[#0b6e4f]">{{ old('body') }}</textarea>@error('body')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <button class="w-fit rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">Mesajı gönder</button>
</form></main>
@endsection
