@extends('layouts.admin')

@section('title', 'Yasaklı kelimeler · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header">
            <div><h1 class="fb-page-title">Yasaklı kelimeler</h1><p class="fb-page-count">{{ count($words) }} özel kelime</p></div>
            <a href="{{ route('admin.comments.index') }}" class="fb-button">Yorumlara dön</a>
        </header>

        <form method="POST" action="{{ route('admin.banned-words.update') }}" class="fb-panel mt-8 grid gap-3">
            @csrf @method('PUT')
            <label for="words" class="text-sm font-semibold">Senin listen</label>
            <p class="text-xs leading-6 text-[var(--fb-muted)]">Her satıra bir kelime veya ifade yaz. Sonuna <code>*</code> eklersen ek almış hâlleri de engellenir: <code>reklam*</code>, “reklamlar” kelimesini de yakalar. Bu kelimeleri içeren yorumlar yayınlanmaz ve Engellenenler listesine düşer.</p>
            <textarea id="words" name="words" rows="10" maxlength="10000" class="fb-input text-sm leading-7">{{ old('words', implode("\n", $words)) }}</textarea>
            <button type="submit" class="fb-button fb-button-primary w-fit">Listeyi kaydet</button>
        </form>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">Hazır liste</h2>
            <p class="mt-2 text-xs leading-6 text-[var(--fb-muted)]">Projeyle gelen bu kelimeler her zaman denetlenir. Değiştirmek için <code>config/comment_moderation.php</code> dosyası düzenlenir.</p>
            <div class="mt-4 grid gap-2">
                @foreach ($defaults as $group)
                    <details class="fb-editor-card-box"><summary>{{ $group['label'] }} ({{ count($group['terms']) }})</summary><p class="mt-3 text-xs leading-6 text-[var(--fb-muted)]">{{ implode(', ', $group['terms']) }}</p></details>
                @endforeach
            </div>
        </section>
    </div>
@endsection
