@extends('layouts.auth')

@section('title', 'Giriş yap — Fresh Blogs')
@section('heading', 'Giriş yap')
@section('description', 'E-posta adresin ve şifrenle devam et.')

@section('content')
    @if (session('status'))
        <div class="fb-status" role="status">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="fb-input">
            @error('email')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <div class="fb-form-row"><label for="password">Şifre</label>@if ($canResetPassword)<a href="{{ route('password.request') }}" class="fb-inline-link text-xs">Şifremi unuttum</a>@endif</div>
            <div class="fb-password"><input id="password" name="password" type="password" required autocomplete="current-password" class="fb-input"><button type="button" data-password-toggle="password" aria-pressed="false">Göster</button></div>
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <label class="fb-checkbox"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Beni hatırla</label>
        <button type="submit" class="fb-submit">Giriş yap</button>
    </form>
    <div id="passkey-login" hidden>
        <p class="fb-divider">veya</p>
        <button type="button" class="fb-button w-full">Passkey ile giriş yap</button>
        <p class="fb-form-error mt-2" role="alert"></p>
    </div>
    <p class="fb-auth-alt">Hesabın yok mu? <a href="{{ route('register') }}" class="fb-inline-link">Kayıt ol</a></p>
@endsection

@push('scripts')@vite('resources/js/features/passkey-login.js')@endpush
