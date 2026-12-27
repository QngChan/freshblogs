@extends('layouts.fresh')

@php
    $title = \App\Models\SiteSetting::value('about_title') ?: 'Fresh Blogs nedir?';
    $intro = \App\Models\SiteSetting::value('about_intro') ?: 'Teknoloji, tasarım ve üretkenlik üzerine yazıların yayınlandığı açık bir blog. Yazıları herkes okuyabilir, üye olan herkes yazabilir.';
    $content = \App\Models\SiteSetting::value('about_content') ?: <<<'MARKDOWN'
        ## Okumak

        Yazıları tarihe, haftanın ilgisine veya okunma sayısına göre sıralayabilir, kategori ve etikete göre süzebilirsin. Beğendiğin yazıyı okuma listene ekleyince kaldığın yer de saklanır.

        ## Yazmak

        Yazını Markdown ile hazırlar, taslak olarak saklar, istersen ileri bir tarihe planlarsın. Yazıya kapak görseli, galeri ve anket ekleyebilirsin.

        ## Tartışmak

        Yazılara yorum ve yanıt bırakabilir, yazarları takip edebilirsin. Kurallara uymayan yorumları raporladığında editörler inceler.
        MARKDOWN;
@endphp

@section('title', 'Hakkımızda · Fresh Blogs')
@section('description', str($intro)->limit(160))

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">{{ $title }}</h1><p class="fb-page-lede">{{ $intro }}</p></div><a href="{{ route('feed') }}" class="fb-button fb-button-primary">Yazıları oku</a></header>
        <section class="fb-layout-grid fb-about-grid">
            <div class="fb-main-column fb-prose fb-about-content">{!! \App\Models\Post::renderMarkdown($content) !!}</div>
            <aside class="fb-side-column"><div class="fb-panel"><h2 class="fb-panel-title"><span>Bir sorun mu var?</span></h2><p class="fb-panel-text">Öneri ve hata bildirimlerini iletişim formundan gönderebilirsin.</p><div class="mt-4 flex flex-wrap gap-2"><a href="{{ route('contact.create') }}" class="fb-button">Bize yaz</a>@guest<a href="{{ route('register') }}" class="fb-button fb-button-primary">Kayıt ol</a>@endguest</div></div></aside>
        </section>
    </main>
@endsection
