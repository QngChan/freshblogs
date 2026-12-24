@extends('layouts.auth')

@section('title', 'Şifre sıfırla — Fresh Blogs')
@section('heading', 'Şifreni yenile.')
@section('description', 'E-posta adresini yaz, şifre yenileme bağlantısını gönderelim.')

@section('content')
    @if (session('status'))
        <div class="fb-status" role="status">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="email">E-posta</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="fb-input">
            @error('email')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="fb-submit">Bağlantı gönder <span aria-hidden="true">↗</span></button>
    </form>
    <p class="fb-auth-alt"><a href="{{ route('login') }}" class="fb-inline-link">Girişe dön</a></p>
@endsection
