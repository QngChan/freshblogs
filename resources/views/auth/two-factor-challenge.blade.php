@extends('layouts.auth')

@section('title', 'İki aşamalı doğrulama · Fresh Blogs')
@section('heading', 'Girişini doğrula.')
@section('description', 'Kimliğini doğrulamak için uygulamandaki 6 haneli kodu veya kurtarma kodlarından birini gir.')

@section('content')
    <form method="POST" action="{{ route('two-factor.login.store') }}" class="fb-form">
        @csrf
        <div class="fb-field">
            <label for="code">Doğrulama kodu</label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required class="fb-input text-center text-xl tracking-[0.3em]">
            @error('code')<p class="fb-form-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="fb-submit">Devam et <span aria-hidden="true">↗</span></button>
    </form>
@endsection
