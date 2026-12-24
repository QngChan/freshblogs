@extends('layouts.auth')

@section('title', 'Kayıt ol — Fresh Blogs')
@section('heading', 'Fresh Blogs’a katıl.')
@section('description', 'Kendi yazılarını yayınla, yeni fikirleri keşfet.')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="name">Ad soyad</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="fb-input">
            @error('name')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="fb-input">
            @error('email')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password">Şifre</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="fb-input">
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password_confirmation">Şifre tekrarı</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="fb-input">
        </div>
        <button type="submit" class="fb-submit">Hesap oluştur <span aria-hidden="true">↗</span></button>
    </form>
    <p class="fb-auth-alt">Zaten hesabın var mı? <a href="{{ route('login') }}" class="fb-inline-link">Giriş yap</a></p>
@endsection
