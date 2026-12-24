@extends('layouts.auth')

@section('title', 'Yeni şifre — Fresh Blogs')
@section('heading', 'Yeni şifreni belirle.')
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
            <input id="password" name="password" type="password" required autofocus autocomplete="new-password" class="fb-input">
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <div class="fb-field">
            <label for="password_confirmation">Şifre tekrarı</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="fb-input">
        </div>
        <button type="submit" class="fb-submit">Şifreyi güncelle <span aria-hidden="true">↗</span></button>
    </form>
@endsection
