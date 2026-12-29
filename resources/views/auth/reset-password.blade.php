@extends('layouts.auth')

@section('title', 'Yeni şifre — Fresh Blogs')
@section('heading', 'Yeni şifreni belirle')
@section('description', 'Hesabını güvenli tutmak için yeni bir şifre seç.')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="fb-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="fb-field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" value="{{ $email }}" readonly class="fb-input">
            @error('email')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password">Yeni şifre</label>
            <div class="fb-password"><input id="password" name="password" type="password" required autofocus autocomplete="new-password" class="fb-input"><button type="button" data-password-toggle="password" aria-pressed="false">Göster</button></div>
            <p class="fb-hint">{{ app()->isProduction() ? 'En az 12 karakter; büyük ve küçük harf, rakam ve sembol içermeli.' : 'En az 8 karakter.' }}</p>
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password_confirmation">Şifre tekrarı</label>
            <div class="fb-password"><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="fb-input"><button type="button" data-password-toggle="password_confirmation" aria-pressed="false">Göster</button></div>
        </div>
        <button type="submit" class="fb-submit">Şifreyi güncelle</button>
    </form>
@endsection
