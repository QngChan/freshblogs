@extends('layouts.fresh')

@section('title', 'Profil ayarları · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Profil ayarları</h1><p class="fb-page-lede">Adını ve e-posta adresini güncelle.</p></div><a href="{{ route('authors.show', auth()->user()) }}" class="fb-button">Herkese açık profilim</a></header>
        @include('settings.partials.tabs')
        <div class="fb-settings-stack">
            @if ($mustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="fb-status">E-posta adresin henüz doğrulanmadı. <a href="{{ route('verification.notice') }}" class="fb-inline-link">Şimdi doğrula</a></div>
            @endif
            <form method="POST" action="{{ route('profile.update') }}" class="fb-settings-panel fb-form">
                @csrf @method('PATCH')
                <h2>Profil bilgileri</h2>
                <div class="fb-field"><label for="name">Ad soyad</label><input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255" autocomplete="name" class="fb-input">@error('name')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <div class="fb-field"><label for="email">E-posta adresi</label><input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="191" autocomplete="username" class="fb-input">@error('email')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <button type="submit" class="fb-button fb-button-primary w-fit">Değişiklikleri kaydet</button>
            </form>
            <section class="fb-settings-panel">
                <h2>Verilerimi indir</h2>
                <p>Profilin, yazıların, yorumların, mesajların ve okuma geçmişin tek bir JSON dosyasında.</p>
                <a href="{{ route('account.export') }}" class="fb-button mt-5" download>Verilerimi indir</a>
            </section>
            <section class="fb-settings-panel">
                <h2 class="mt-2">Hesabı sil</h2>
                <p>Hesabın, yazıların ve yorumların kalıcı olarak silinir. Bu işlem geri alınamaz.</p>
                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-wrap gap-2" onsubmit="return confirm('Hesabın ve tüm verilerin kalıcı olarak silinecek. Emin misin?')">@csrf @method('DELETE')<input type="password" name="password" required autocomplete="current-password" placeholder="Mevcut şifren" aria-label="Mevcut şifren" class="fb-input max-w-xs"><button type="submit" class="fb-button fb-button-danger">Hesabımı sil</button></form>
                @error('password')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
            </section>
        </div>
    </main>
@endsection
