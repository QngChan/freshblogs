<nav class="fb-toolbar-links mt-6" aria-label="Ayar sayfaları">
    @foreach (['profile.edit' => 'Profil', 'security.edit' => 'Güvenlik', 'appearance.edit' => 'Görünüm', 'account.sessions' => 'Oturumlar'] as $routeName => $label)
        <a href="{{ route($routeName) }}" class="fb-toolbar-link {{ request()->routeIs($routeName) ? 'is-active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
