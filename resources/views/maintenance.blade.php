<!doctype html>
<html lang="tr" class="bg-[#f5f5f7]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fresh Blogs kısa bir mola veriyor</title>
    @vite('resources/css/app.css')
</head>
<body class="grid min-h-svh place-items-center px-6 text-[#1d1d1f]">
    <main class="max-w-xl text-center">
        <div class="fresh-orbit mx-auto mb-8 size-32" aria-hidden="true"><div class="fresh-orbit-core"></div></div>
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#0b6e4f]">Fresh Blogs</p>
        <h1 class="mt-4 text-4xl font-semibold tracking-[-0.05em] sm:text-5xl">Birazdan yeniden buradayız.</h1>
        <p class="mt-5 text-base leading-7 text-[#6e6e73]">Sitemizi daha iyi bir okuma deneyimi için güncelliyoruz. Yönetim ekibi çalışırken içerikler kısa bir süreliğine kapalı.</p>
        <a href="{{ route('login') }}" class="mt-8 inline-flex rounded-full bg-[#1d1d1f] px-5 py-3 text-sm font-semibold text-white">Yönetici girişi</a>
    </main>
</body>
</html>
