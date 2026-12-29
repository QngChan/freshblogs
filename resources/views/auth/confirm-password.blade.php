@extends('layouts.auth')

@section('title', 'Şifreni doğrula · Fresh Blogs')
@section('heading', 'Şifreni doğrula')
@section('description', 'Güvenlik ayarlarını değiştirmeden önce sen olduğundan emin olmamız gerekiyor.')

@section('content')
    <form method="POST" action="{{ route('password.confirm.store') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="password">Şifre</label>
            <div class="fb-password"><input id="password" name="password" type="password" required autofocus autocomplete="current-password" class="fb-input"><button type="button" data-password-toggle="password" aria-pressed="false">Göster</button></div>
            @error('password')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="fb-submit">Devam et</button>
    </form>
    <p class="fb-auth-alt"><a href="{{ route('security.edit') }}" class="fb-inline-link">Güvenlik ayarlarına dön</a></p>
@endsection
