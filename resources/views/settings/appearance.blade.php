@extends('layouts.fresh')

@section('title', 'Görünüm ayarları · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Kişiselleştirme</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Görünüm ayarları</h1>
    <p class="mt-3 text-sm text-[#6e6e73]">Fresh Blogs'un açık veya koyu görünümünü seç.</p>
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <button type="button" data-theme-choice="light" class="rounded-3xl border border-black/10 bg-white p-5 text-left hover:border-[#0b6e4f] dark:border-white/10 dark:bg-white/5"><span class="block text-sm font-semibold">Açık</span><span class="mt-2 block text-xs text-[#6e6e73]">Gündüz görünümü</span></button>
        <button type="button" data-theme-choice="dark" class="rounded-3xl border border-black/10 bg-[#101312] p-5 text-left text-white hover:border-[#63d8b5] dark:border-white/10"><span class="block text-sm font-semibold">Koyu</span><span class="mt-2 block text-xs text-white/60">Gece görünümü</span></button>
        <button type="button" data-theme-choice="system" class="rounded-3xl border border-black/10 bg-gradient-to-br from-white to-[#101312] p-5 text-left hover:border-[#0b6e4f] dark:border-white/10"><span class="block text-sm font-semibold">Sistem</span><span class="mt-2 block text-xs text-[#515154]">Cihaz tercihini kullan</span></button>
    </div>
</main>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-theme-choice]').forEach((button) => {
            button.addEventListener('click', () => {
                const choice = button.dataset.themeChoice;
                if (choice === 'system') {
                    localStorage.removeItem('theme');
                    document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
                } else {
                    localStorage.theme = choice;
                    document.documentElement.classList.toggle('dark', choice === 'dark');
                }
            });
        });
    </script>
@endpush
