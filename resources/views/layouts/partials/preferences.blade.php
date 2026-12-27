{{-- Tema ve hareket tercihi, sayfa çizilmeden önce uygulanır. Hareket: full, off veya kayıt yoksa cihaz ayarı. --}}
<script>
    window.applyPreferences = () => {
        const matches = (query) => window.matchMedia(query).matches;
        const root = document.documentElement.classList;
        root.toggle('dark', localStorage.theme === 'dark' || (!('theme' in localStorage) && matches('(prefers-color-scheme: dark)')));
        root.toggle('no-motion', localStorage.motion === 'off');
        root.toggle('less-motion', localStorage.motion !== 'full' && matches('(prefers-reduced-motion: reduce)'));
    };
    window.applyPreferences();
</script>
