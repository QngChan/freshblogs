@extends('layouts.fresh')

@section('title', 'İletişim · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Bize yaz</h1><p class="fb-page-lede">Önerini, sorununu veya geri bildirimini gönder. {{ auth()->check() ? 'Yanıtımızı Mesajlarım sayfasında göreceksin.' : 'Yanıtımızı bıraktığın e-posta adresine göndeririz.' }}</p></div></header>
        <form method="POST" action="{{ route('contact.store') }}" class="fb-panel mt-8 grid gap-5">
            @csrf
            @guest
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="fb-field"><label for="name">Ad soyad</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="fb-input">@error('name')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    <div class="fb-field"><label for="email">E-posta</label><input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="191" autocomplete="email" class="fb-input">@error('email')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                </div>
            @endguest
            <div class="fb-field"><label for="subject">Konu</label><input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="180" class="fb-input">@error('subject')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
            <div class="fb-field"><label for="body">Mesajın</label><textarea id="body" name="body" rows="8" required minlength="10" maxlength="5000" class="fb-input resize-y leading-7">{{ old('body') }}</textarea>@error('body')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
            <button type="submit" class="fb-button fb-button-primary w-fit">Mesajı gönder</button>
        </form>
    </main>
@endsection
