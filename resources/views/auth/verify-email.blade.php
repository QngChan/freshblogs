@extends('layouts.fresh')

@section('title', 'E-posta doğrulama · Fresh Blogs')

@section('content')
    <main class="fb-simple-page">
        <section class="fb-simple-panel">
            <h1>E-posta adresini doğrula</h1>
            <p>Güvenlik ayarlarını kullanabilmek için <strong>{{ auth()->user()->email }}</strong> adresine gönderdiğimiz bağlantıyı aç. Okumaya ve yazmaya şimdiden devam edebilirsin.</p>
            @if ($status === 'verification-link-sent')
                <p class="fb-status" role="status">Yeni doğrulama bağlantısı gönderildi.</p>
            @endif
            <form method="POST" action="{{ route('verification.send') }}" class="fb-form">
                @csrf
                <button type="submit" class="fb-submit">Bağlantıyı yeniden gönder</button>
            </form>
            @if (app()->isLocal() && config('mail.default') === 'log')
                <div class="fb-local-note">
                    <span class="fb-label">Yerel kurulum</span>
                    <p>Bu bilgisayarda e-posta sunucusu yok; iletiler <code>storage/logs/laravel.log</code> dosyasına yazılır. Bağlantıyı oradan açabilir veya doğrulamayı buradan tamamlayabilirsin.</p>
                    <form method="POST" action="{{ route('verification.local') }}">@csrf<button type="submit" class="fb-button">E-postamı şimdi doğrula</button></form>
                </div>
            @endif
            <p class="fb-auth-alt"><a href="{{ route('dashboard') }}" class="fb-inline-link">Şimdilik geç</a></p>
        </section>
    </main>
@endsection
