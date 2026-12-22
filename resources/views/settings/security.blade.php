@extends('layouts.fresh')

@section('title', 'Güvenlik ayarları · Fresh Blogs')

@section('content')
<main class="mx-auto min-h-[calc(100svh-65px)] max-w-3xl px-4 py-10 sm:px-6">
    <p class="text-sm font-medium text-[#0b6e4f]">Hesap güvenliği</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-[-0.05em]">Güvenlik ayarları</h1>
    <p class="mt-3 text-sm text-[#6e6e73]">Parolanı, iki aşamalı doğrulamayı ve passkey'lerini yönet.</p>

    <form method="POST" action="{{ route('user-password.update') }}" class="mt-8 space-y-6 rounded-3xl border border-black/10 bg-white p-6 dark:border-white/10 dark:bg-white/5">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-semibold">Parolayı güncelle</h2>
        <div>
            <label for="current_password" class="text-sm font-medium">Mevcut parola</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
            @error('current_password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="text-sm font-medium">Yeni parola</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
            @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="text-sm font-medium">Yeni parolayı doğrula</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
            @error('password_confirmation')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <button class="rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white hover:bg-[#095d43]">Parolayı kaydet</button>
    </form>

    @if ($canManageTwoFactor)
        <section class="mt-6 rounded-3xl border border-black/10 bg-white p-6 dark:border-white/10 dark:bg-white/5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold">İki aşamalı doğrulama</h2>
                    <p class="mt-2 text-sm text-[#6e6e73]">Hesabına girişte ikinci bir doğrulama katmanı ekle.</p>
                </div>
                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $twoFactorEnabled ? 'bg-[#0b6e4f]/10 text-[#0b6e4f]' : 'bg-black/5 text-[#6e6e73]' }}">{{ $twoFactorEnabled ? 'Açık' : 'Kapalı' }}</span>
            </div>
            <form method="POST" action="{{ $twoFactorEnabled ? route('two-factor.disable') : route('two-factor.enable') }}" class="mt-5">
                @csrf
                @if ($twoFactorEnabled) @method('DELETE') @endif
                <button class="rounded-full border border-black/10 px-5 py-3 text-sm font-semibold hover:bg-black/5 dark:border-white/10 dark:hover:bg-white/10">{{ $twoFactorEnabled ? 'İki aşamalı doğrulamayı kapat' : 'İki aşamalı doğrulamayı aç' }}</button>
            </form>
        </section>
    @endif

    @if ($canManagePasskeys)
        <section class="mt-6 rounded-3xl border border-black/10 bg-white p-6 dark:border-white/10 dark:bg-white/5">
            <h2 class="text-lg font-semibold">Passkey'ler</h2>
            <p class="mt-2 text-sm text-[#6e6e73]">Parola kullanmadan giriş yapabileceğin cihaz anahtarlarını yönet.</p>
            <div class="mt-5 divide-y divide-black/10 dark:divide-white/10">
                @forelse ($passkeys as $passkey)
                    <div class="flex flex-wrap items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                        <div>
                            <p class="font-semibold">{{ $passkey['name'] }}</p>
                            <p class="mt-1 text-xs text-[#6e6e73]">Eklendi {{ $passkey['created_at_diff'] }} @if ($passkey['last_used_at_diff']) · Son kullanım {{ $passkey['last_used_at_diff'] }} @endif</p>
                        </div>
                        <form method="POST" action="{{ route('passkey.destroy', $passkey['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm font-semibold text-red-600">Kaldır</button>
                        </form>
                    </div>
                @empty
                    <p class="py-5 text-sm text-[#6e6e73]">Henüz passkey eklenmedi.</p>
                @endforelse
            </div>
            <form id="passkey-register-form" class="mt-6 hidden rounded-2xl bg-black/[0.03] p-4 dark:bg-white/[0.05]">
                <label for="passkey-name" class="text-sm font-medium">Passkey adı</label>
                <input id="passkey-name" required placeholder="Örn. MacBook Pro" class="mt-2 w-full rounded-2xl border border-black/10 bg-transparent px-4 py-3 outline-none focus:border-[#0b6e4f] dark:border-white/10" />
                <p id="passkey-error" class="mt-2 text-sm text-red-600"></p>
                <button class="mt-4 rounded-full bg-[#0b6e4f] px-5 py-3 text-sm font-semibold text-white">Passkey ekle</button>
            </form>
            <button id="passkey-show-form" type="button" class="mt-6 rounded-full border border-black/10 px-5 py-3 text-sm font-semibold hover:bg-black/5 dark:border-white/10 dark:hover:bg-white/10">Passkey ekle</button>
            <p id="passkey-support" class="mt-3 hidden text-sm text-[#6e6e73]">Bu tarayıcı passkey desteği sunmuyor.</p>
        </section>
    @endif
</main>
@endsection

@push('scripts')
    @vite('resources/js/passkey-register.js')
@endpush
