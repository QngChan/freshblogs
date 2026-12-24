@extends('layouts.fresh')

@section('title', 'İletişim · Fresh Blogs')

@section('content')
    <main class="fb-page"><header class="fb-page-header"><div><span class="fb-mono-label">Fresh Blogs / İletişim</span><h1 class="fb-page-title">Bize yaz.</h1><p class="fb-page-lede">Önerini, sorunu veya geri bildirimini gönder. Mesajını hesabınla birlikte güvenli şekilde kaydediyoruz.</p></div></header><form method="POST" action="{{ route('contact.store') }}" class="fb-panel mt-8 grid gap-5">@csrf<div class="fb-field"><label for="subject">Konu</label><input id="subject" name="subject" value="{{ old('subject') }}" required class="fb-input">@error('subject')<p class="fb-form-error">{{ $message }}</p>@enderror</div><div class="fb-field"><label for="body">Mesajın</label><textarea id="body" name="body" rows="8" required class="fb-input resize-y leading-7">{{ old('body') }}</textarea>@error('body')<p class="fb-form-error">{{ $message }}</p>@enderror</div><button type="submit" class="fb-button fb-button-primary w-fit">Mesajı gönder ↗</button></form></main>
@endsection
