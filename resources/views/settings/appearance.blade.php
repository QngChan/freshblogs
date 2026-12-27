@extends('layouts.fresh')

@section('title', 'Görünüm ayarları · Fresh Blogs')

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Görünüm ayarları</h1><p class="fb-page-lede">Tema ve animasyon tercihlerin bu tarayıcıda saklanır.</p></div></header>
        @include('settings.partials.tabs')
        @foreach ([
            'theme' => ['Tema', [['light', 'Açık', 'Beyaz zemin, koyu yazı'], ['dark', 'Koyu', 'Koyu yeşil zemin, açık yazı'], ['system', 'Sistem', 'Cihazının ayarını izler']]],
            'motion' => ['Animasyonlar', [['full', 'Hepsi açık', 'Cihaz ayarı ne olursa olsun oynar'], ['off', 'Kapalı', 'Hiçbir şey hareket etmez'], ['system', 'Sistem', 'Cihazında kapalıysa kayma ve yakınlaşma durur']]],
        ] as $setting => [$title, $choices])
            <section class="mt-8">
                <h2 class="text-lg font-semibold">{{ $title }}</h2>
                <div class="fb-choice-grid" data-setting="{{ $setting }}">
                    @foreach ($choices as [$value, $label, $hint])
                        <button type="button" data-choice="{{ $value }}" aria-pressed="false" class="fb-choice"><strong>{{ $label }}</strong><span>{{ $hint }}</span></button>
                    @endforeach
                </div>
            </section>
        @endforeach
    </main>
@endsection

@push('scripts')
    <script>
        (() => {
            const groups = document.querySelectorAll('[data-setting]');
            const markSelected = () => groups.forEach((group) => group.querySelectorAll('[data-choice]').forEach((button) =>
                button.setAttribute('aria-pressed', String(button.dataset.choice === (localStorage.getItem(group.dataset.setting) ?? 'system')))));
            groups.forEach((group) => group.addEventListener('click', (event) => {
                const choice = event.target.closest('[data-choice]')?.dataset.choice;
                if (!choice) return;
                if (choice === 'system') localStorage.removeItem(group.dataset.setting);
                else localStorage.setItem(group.dataset.setting, choice);
                window.applyPreferences();
                markSelected();
            }));
            document.addEventListener('click', (event) => { if (event.target.closest('[data-theme-toggle]')) setTimeout(markSelected); });
            markSelected();
        })();
    </script>
@endpush
