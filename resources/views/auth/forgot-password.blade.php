@extends('layouts.auth')
@section('title', 'Şifre sıfırla — Fresh Blogs')
@section('heading', 'Şifreni yenile.')
@section('description', 'E-posta adresini yaz, şifre yenileme bağlantısını gönderelim.')
@section('content')
@if (session('status'))<div class="mb-5 rounded-2xl bg-[#0b6e4f]/10 px-4 py-3 text-sm text-[#0b6e4f]">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}" class="grid gap-5">@csrf<div><label for="email" class="text-sm font-semibold">E-posta</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 min-h-12 w-full rounded-2xl border border-black/10 bg-white px-4 outline-none focus:border-[#0b6e4f] dark:border-white/10 dark:bg-white/5">@error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div><button type="submit" class="min-h-12 rounded-full bg-[#0b6e4f] px-6 text-sm font-semibold text-white">Bağlantı gönder</button></form><p class="mt-6 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-[#0b6e4f] dark:text-[#63d8b5]">Girişe dön</a></p>
@endsection
