@extends('layouts.fresh')

@section('title', 'E-posta doğrulama · Fresh Blogs')

@section('content')
    <main class="fb-simple-page">
        <section class="fb-simple-panel">
            <span class="fb-mono-label">HESAP / DOĞRULAMA</span>
            <h1>E-posta adresini doğrula.</h1>
            <p>Hesabını ve güvenlik ayarlarını kullanabilmek için e-posta adresine gönderdiğimiz bağlantıyı aç.</p>
            @if ($status === 'verification-link-sent')
                <p class="fb-status" role="status">Yeni doğrulama bağlantısı gönderildi.</p>
            @endif
            <form method="POST" action="{{ route('verification.send') }}" class="fb-form">
                @csrf
                <button type="submit" class="fb-submit">Doğrulama bağlantısını gönder <span aria-hidden="true">↗</span></button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="fb-inline-link text-sm">Çıkış yap</button>
            </form>
        </section>
    </main>
@endsection
