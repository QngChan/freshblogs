@extends('layouts.auth')

@section('title', 'Giriş yap — Fresh Blogs')
@section('heading', 'Tekrar hoş geldin.')
@section('description', 'Fresh Blogs akışına kaldığın yerden devam et.')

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
            <input id="password" name="password" type="password" required autocomplete="current-password" class="fb-input">
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <label class="fb-checkbox"><input type="checkbox" name="remember"> Beni hatırla</label>
        <button type="submit" class="fb-submit">Giriş yap <span aria-hidden="true">↗</span></button>
    </form>
    <p class="fb-auth-alt">Hesabın yok mu? <a href="{{ route('register') }}" class="fb-inline-link">Kayıt ol</a></p>
@endsection
