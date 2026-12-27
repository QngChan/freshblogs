@extends('layouts.auth')

@section('title', 'İki aşamalı doğrulama · Fresh Blogs')
@section('heading', 'Girişini doğrula')
@section('description', 'Doğrulama uygulamandaki 6 haneli kodu gir.')

@section('content')
    <form method="POST" action="{{ route('two-factor.login.store') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="code">Doğrulama kodu</label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required autofocus class="fb-input fb-input-code">
            @error('code')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="fb-submit">Devam et</button>
    </form>
    <details class="fb-details mt-6" @if ($errors->has('recovery_code')) open @endif>
        <summary>Telefonuma erişemiyorum, kurtarma kodu kullanacağım</summary>
        <form method="POST" action="{{ route('two-factor.login.store') }}" class="fb-form mt-4">
            @csrf
            <div class="fb-field">
                <label for="recovery_code">Kurtarma kodu</label>
                <input id="recovery_code" name="recovery_code" autocomplete="off" required class="fb-input">
                @error('recovery_code')<p class="fb-form-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="fb-submit">Kurtarma koduyla gir</button>
        </form>
    </details>
    <p class="fb-auth-alt"><a href="{{ route('login') }}" class="fb-inline-link">Girişe dön</a></p>
@endsection
