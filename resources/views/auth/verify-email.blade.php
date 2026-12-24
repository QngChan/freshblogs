@extends('layouts.fresh')

@section('title', 'E-posta doğrulama · Fresh Blogs')

@section('content')
<main class="mx-auto flex min-h-[calc(100svh-65px)] max-w-xl items-center px-4 py-10 sm:px-6">
    <section class="w-full rounded-3xl border border-black/10 bg-white p-8 text-center dark:border-white/10 dark:bg-white/5">
        <p class="text-sm font-semibold text-[#0b6e4f]">Fresh Blogs hesabın</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-0.05em]">E-posta adresini doğrula</h1>
        <p class="mt-4 text-sm leading-6 text-[#515154]">Hesabını ve güvenlik ayarlarını kullanabilmek için e-posta adresine gönderdiğimiz bağlantıyı aç.</p>
        @if ($status === 'verification-link-sent')
            <p class="mt-4 rounded-2xl bg-[#0b6e4f]/10 px-4 py-3 text-sm font-medium text-[#0b6e4f]">Yeni doğrulama bağlantısı gönderildi.</p>
        @endif
        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button class="min-h-11 rounded-full bg-black px-5 py-3 text-sm font-semibold text-white dark:bg-white dark:text-black">Doğrulama bağlantısını gönder</button>
        </form>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="text-sm font-semibold text-[#515154] hover:text-black dark:text-white/70 dark:hover:text-white">Çıkış yap</button>
        </form>
    </section>
</main>
@endsection
