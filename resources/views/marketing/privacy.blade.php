@extends('layouts.fresh')

@php
    $content = <<<'MARKDOWN'
        ## Hangi verileri tutuyoruz?

        - **Hesap:** ad, e-posta adresi ve geri döndürülemez biçimde şifrelenmiş parola.
        - **İçerik:** yazıların, yorumların, tepkilerin, kaydettiklerin ve okuma geçmişin.
        - **Güvenlik:** açık oturumların IP adresi ve tarayıcı bilgisi, hesap ve yönetim işlemlerinin etkinlik kaydı.
        - **Ziyaret:** hangi sayfanın ne zaman açıldığı. Bu kayıtlar 90 gün sonra silinir.

        ## Neden tutuyoruz?

        Hesabını çalıştırmak, güvenliğini korumak ve hangi yazıların okunduğunu görmek için. Verilerini satmıyor, reklam için kullanmıyoruz.

        ## Çerezler ve tarayıcı kaydı

        Yalnızca zorunlu çerezler kullanılır: oturum, form güvenliği (CSRF) ve istersen "beni hatırla". Tema, yazı boyutu ve kaydedilmemiş taslağın tarayıcında saklanır.

        ## Üçüncü taraflar

        Yoruma GIF eklemek istediğinde arama GIPHY üzerinden yapılır. Push bildirimlerini açarsan bildirimler tarayıcının kendi bildirim servisiyle iletilir.

        ## Hakların

        6698 sayılı KVKK kapsamında verilerine erişebilir, düzeltebilir ve silinmesini isteyebilirsin. Ayarlar sayfasından bilgilerini güncelleyebilir, verilerini indirebilir veya hesabını silebilirsin. Soruların için iletişim formunu kullan.
        MARKDOWN;
@endphp

@section('title', 'KVKK aydınlatma metni · Fresh Blogs')
@section('description', 'Fresh Blogs hangi kişisel verileri neden tutar, haklarını nasıl kullanırsın?')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Aydınlatma metni</h1><p class="fb-page-lede">Verilerini neden tuttuğumuzu ve haklarını kısaca anlatır.</p></div></header>
        <div class="fb-prose">{!! \App\Models\Post::renderMarkdown($content) !!}</div>
    </main>
@endsection
