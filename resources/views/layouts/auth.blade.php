<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fresh Blogs')</title>
    @include('layouts.partials.icons')
    @fonts
    @vite('resources/css/app.css')
    @include('layouts.partials.preferences')
</head>
<body class="fb-body">
    <main class="fb-auth-shell">
        <section class="fb-auth-side" aria-label="Fresh Blogs">
            <div class="fb-auth-side-top"><a href="{{ route('home') }}" class="fb-wordmark">@include('layouts.partials.brand')</a><button type="button" data-theme-toggle class="fb-theme-toggle" aria-label="Temayı değiştir"><x-icon name="contrast" /></button></div>
            <x-mascot :line="trim($__env->yieldContent('mascot', 'Merhaba, ben Fidan.'))" />
        </section>
        <section class="fb-auth-form">
            <div class="fb-auth-form-inner">
                <div class="fb-auth-heading"><h1>@yield('heading')</h1><p>@yield('description')</p></div>
                <div class="fb-auth-content">@yield('content')</div>
                <div class="fb-auth-foot"><a href="{{ route('feed') }}">Üye olmadan oku</a><a href="{{ route('privacy') }}">Aydınlatma metni</a></div>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Gizle' : 'Göster';
            button.setAttribute('aria-pressed', String(show));
            button.dispatchEvent(new CustomEvent('passwordtoggle', { bubbles: true }));
        }));
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => { const dark = document.documentElement.classList.toggle('dark'); localStorage.theme = dark ? 'dark' : 'light'; }));
    </script>
    @vite('resources/js/features/mascot.js')
    @stack('scripts')
</body>
</html>
