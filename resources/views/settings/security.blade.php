@extends('layouts.fresh')

@section('title', 'Güvenlik ayarları · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Güvenlik ayarları</h1><p class="fb-page-lede">Şifreni, iki aşamalı doğrulamayı ve passkey’lerini yönet.</p></div></header>
        @include('settings.partials.tabs')
        @php($statusMessages = ['two-factor-authentication-enabled' => 'Kurulumu tamamlamak için aşağıdaki kodu uygulamana tanıt.', 'two-factor-authentication-confirmed' => 'İki aşamalı doğrulama açıldı. Kurtarma kodlarını şimdi kaydet.', 'two-factor-authentication-disabled' => 'İki aşamalı doğrulama kapatıldı.', 'recovery-codes-generated' => 'Kurtarma kodların yenilendi. Eski kodlar artık çalışmaz.'])
        @if (isset($statusMessages[session('status')]))<p class="fb-status mt-6" role="status">{{ $statusMessages[session('status')] }}</p>@endif
        <div class="fb-settings-stack">
            <form method="POST" action="{{ route('user-password.update') }}" class="fb-settings-panel fb-form">
                @csrf @method('PUT')
                <h2>Şifreyi güncelle</h2>
                <div class="fb-field"><label for="current_password">Mevcut şifre</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="fb-input">@error('current_password')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <div class="fb-field"><label for="password">Yeni şifre</label><input id="password" type="password" name="password" required autocomplete="new-password" class="fb-input">@error('password')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <div class="fb-field"><label for="password_confirmation">Yeni şifre tekrarı</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="fb-input"></div>
                <button type="submit" class="fb-button fb-button-primary w-fit">Şifreyi kaydet</button>
            </form>
            @if ($canManageTwoFactor)
                @include('settings.partials.two-factor')
            @endif
            @if ($canManagePasskeys)
                <section class="fb-settings-panel">
                    <h2>Passkey’ler</h2>
                    <p class="fb-panel-text">Şifre yazmadan; parmak izi, yüz tanıma veya cihaz PIN’i ile giriş yap.</p>
                    <div class="mt-5 divide-y divide-[var(--fb-line)]">
                        @forelse ($passkeys as $passkey)
                            <div class="flex flex-wrap items-center justify-between gap-4 py-4">
                                <div><p class="font-medium">{{ $passkey['name'] }}</p><p class="mt-1 text-xs text-[var(--fb-muted)]">Eklendi {{ $passkey['created_at_diff'] }} @if ($passkey['last_used_at_diff']) · Son kullanım {{ $passkey['last_used_at_diff'] }} @endif</p></div>
                                <form method="POST" action="{{ route('passkey.destroy', $passkey['id']) }}">@csrf @method('DELETE')<button type="submit" class="fb-text-button fb-text-danger">Kaldır</button></form>
                            </div>
                        @empty
                            <p class="py-2 text-sm text-[var(--fb-muted)]">Henüz passkey eklenmedi.</p>
                        @endforelse
                    </div>
                    <form id="passkey-register-form" class="mt-5 hidden border border-[var(--fb-line)] p-4"><label for="passkey-name" class="fb-editor-label">Passkey adı</label><input id="passkey-name" required maxlength="100" placeholder="Örn. Ev bilgisayarı" class="fb-input mt-2"><p id="passkey-error" class="fb-form-error mt-2" role="alert"></p><button type="submit" class="fb-button fb-button-primary mt-4">Passkey ekle</button></form>
                    <div class="mt-5"><button id="passkey-show-form" type="button" class="fb-button">Passkey ekle</button></div>
                    <p id="passkey-support" class="mt-3 hidden text-sm text-[var(--fb-muted)]">Bu tarayıcı passkey desteği sunmuyor.</p>
                </section>
            @endif
        </div>
    </main>
@endsection

@push('scripts')@vite('resources/js/features/passkey-register.js')@endpush
