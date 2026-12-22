@extends('layouts.auth')

@section('title', 'İki aşamalı doğrulama · Fresh Blogs')

@section('content')
<div class="mx-auto w-full max-w-md"><p class="text-sm font-medium text-[#0b6e4f]">Fresh Blogs güvenliği</p><h1 class="mt-3 text-4xl font-semibold tracking-[-0.05em]">Girişini doğrula.</h1><p class="mt-3 text-sm leading-6 text-[#515154]">Kimliğini doğrulamak için uygulamandaki 6 haneli kodu veya kurtarma kodlarından birini gir.</p><form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-8 grid gap-5 rounded-3xl border border-black/10 bg-white p-6">@csrf<div><label for="code" class="text-sm font-semibold">Doğrulama kodu</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required class="mt-2 min-h-12 w-full rounded-2xl border border-black/10 px-4 text-center text-xl tracking-[0.3em] outline-none focus:border-[#0b6e4f]">@error('code')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div><button class="min-h-12 rounded-full bg-[#0b6e4f] px-5 text-sm font-semibold text-white">Devam et</button></form></div>
@endsection
