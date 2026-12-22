@extends('layouts.fresh')

@section('title', 'Fresh Blogs hakkında')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-4xl px-4 py-16 sm:px-6 lg:py-24">
    <p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs</p>
    <h1 class="mt-3 max-w-3xl text-5xl font-semibold tracking-[-0.06em] sm:text-7xl">Taze fikirler, sakin bir akış.</h1>
    <p class="mt-8 max-w-2xl text-lg leading-8 text-[#515154]">Fresh Blogs; teknoloji, tasarım ve üretkenlik üzerine yazıları keşfetmek, kendi fikrini yayımlamak ve iyi sorular etrafında konuşmak için tasarlandı.</p>
    <div class="mt-12 grid gap-4 sm:grid-cols-3"><div class="rounded-3xl border border-black/10 bg-white p-6"><p class="text-sm font-semibold">Keşfet</p><p class="mt-2 text-sm leading-6 text-[#6e6e73]">Sıralanabilir akışta yeni ve ilham veren yazıları bul.</p></div><div class="rounded-3xl border border-black/10 bg-white p-6"><p class="text-sm font-semibold">Üret</p><p class="mt-2 text-sm leading-6 text-[#6e6e73]">Taslaklarını sakla, yazını yayımla ve okurlarınla konuş.</p></div><div class="rounded-3xl border border-black/10 bg-white p-6"><p class="text-sm font-semibold">Bağ kur</p><p class="mt-2 text-sm leading-6 text-[#6e6e73]">Yazarları takip et, yazıları kaydet ve topluluğa katkı ver.</p></div></div>
</main>
@endsection
