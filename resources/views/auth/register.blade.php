@extends('layouts.auth')

@section('title', 'Kayıt ol — Fresh Blogs')
@section('heading', 'Kayıt ol')
@section('description', 'Yazı yayınlamak ve yorum yapmak için bir hesap yeterli.')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="name">Ad soyad</label>
            <input id="name" name="name" type="text" maxlength="255" value="{{ old('name') }}" required autofocus autocomplete="name" class="fb-input">
            @error('name')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="fb-input">
            @error('email')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password">Şifre</label>
            <div class="fb-password"><input id="password" name="password" type="password" required autocomplete="new-password" class="fb-input"><button type="button" data-password-toggle="password" aria-pressed="false">Göster</button></div>
            <p class="fb-hint">{{ app()->isProduction() ? 'En az 12 karakter; büyük ve küçük harf, rakam ve sembol içermeli.' : 'En az 8 karakter.' }}</p>
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password_confirmation">Şifre tekrarı</label>
            <div class="fb-password"><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="fb-input"><button type="button" data-password-toggle="password_confirmation" aria-pressed="false">Göster</button></div>
        </div>
        <button type="submit" class="fb-submit">Kayıt ol</button>
    </form>
    <p class="fb-auth-alt">Zaten hesabın var mı? <a href="{{ route('login') }}" class="fb-inline-link">Giriş yap</a></p>
@endsection
