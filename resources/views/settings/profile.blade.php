@extends('layouts.fresh')

@section('title', 'Profil ayarları · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Hesap</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Profil ayarları</h1>
    <p class="mt-3 text-sm text-[#6e6e73]">Adını ve e-posta adresini güncelle.</p>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-8 space-y-6 rounded-3xl border border-black/10 bg-white p-6 dark:border-white/10 dark:bg-white/5">
        @csrf
        @method('PATCH')
        <div>
            <label for="name" class="text-sm font-medium">Ad</label>
            <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
            @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="text-sm font-medium">E-posta adresi</label>
            <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="username" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
            @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <button class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white hover:bg-[#095d43]">Değişiklikleri kaydet</button>
    </form>

    @if ($mustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
        <div class="mt-6 rounded-3xl border border-amber-500/30 bg-amber-500/10 p-5 text-sm">
            E-posta adresin henüz doğrulanmadı.
            @if ($status === 'verification-link-sent')
                <p class="mt-2 font-medium text-[#0b6e4f]">Yeni doğrulama bağlantısı gönderildi.</p>
            @endif
        </div>
    @endif

    <section class="mt-8 rounded-3xl border border-red-500/20 bg-red-500/5 p-6">
        <h2 class="text-lg font-semibold">Hesabı sil</h2>
        <p class="mt-2 text-sm text-[#6e6e73]">Bu işlem hesabını ve hesabına bağlı verileri kalıcı olarak kaldırır.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-wrap gap-3">
            @csrf
            @method('DELETE')
            <input type="password" name="password" required autocomplete="current-password" placeholder="Mevcut parolan" class="rounded-full border border-black/10 bg-white px-4 py-3 text-sm outline-none focus:border-red-600 dark:border-white/10 dark:bg-transparent" />
            <button class="rounded-full bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">Hesabımı sil</button>
        </form>
        @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </section>
</main>
@endsection
