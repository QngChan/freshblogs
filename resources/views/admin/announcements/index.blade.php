@extends('layouts.admin')

@section('title', 'Duyurular · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Duyurular</h1><p class="fb-page-lede">{{ $subscriptionCount }} tarayıcı push bildirimlerine abone.</p></div></header>

        @unless ($pushConfigured)
            <p class="fb-ops-notice" role="alert"><strong>Push bildirimleri kapalı.</strong> VAPID anahtarları eksik; <code>php artisan webpush:keys</code> komutunu çalıştırıp siteyi yeniden başlat. Duyurular site içinde yine de görünür.</p>
        @endunless

        <details class="fb-ops-compose" @if ($errors->any() && old('title') !== null) open @endif>
            <summary class="fb-button fb-button-primary">Yeni duyuru yaz</summary>
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="fb-settings-panel fb-form">
                @csrf
                @include('admin.announcements.form', ['announcement' => null])
                <button type="submit" class="fb-button fb-button-primary w-fit">Duyuruyu yayınla</button>
            </form>
        </details>

        <nav class="fb-ops-tabs" aria-label="Bildirim türü">
            @foreach ($categories as $key => $label)
                <a href="{{ route('admin.announcements.index', ['category' => $key]) }}" @class(['is-active' => $category === $key]) @if ($category === $key) aria-current="page" @endif>{{ $label }} <small>{{ $categoryCounts[$key] ?? 0 }}</small></a>
            @endforeach
        </nav>
        <form method="GET" class="fb-ops-filter">
            <input type="hidden" name="category" value="{{ $category }}">
            <label class="fb-ops-filter-search"><span>Ara</span><input type="search" name="q" value="{{ request('q') }}" class="fb-input" placeholder="Başlıkta ara"></label>
            <label><span>Durum</span><select name="status" class="fb-input"><option value="">Tümü</option>@foreach (['active' => 'Yayında', 'scheduled' => 'Planlı', 'expired' => 'Süresi dolmuş'] as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></label>
            <button type="submit" class="fb-button">Filtrele</button>
        </form>

        @if ($announcements->isEmpty())
            <div class="fb-empty mt-6"><strong>Burada bildirim yok.</strong><p>Filtreyi temizle veya yeni bir duyuru yaz.</p></div>
        @else
            <form id="bulk-delete" method="POST" action="{{ route('admin.announcements.bulk-destroy') }}" data-confirm="Seçilen duyurular herkesin bildirimlerinden silinsin mi?" class="fb-ops-bulk">
                @csrf @method('DELETE')
                <label class="fb-checkbox"><input type="checkbox" data-select-all> Tümünü seç</label>
                <button type="submit" class="fb-button fb-button-danger" disabled>Seçilenleri sil</button>
            </form>
            <ul class="fb-ops-list">
                @foreach ($announcements as $announcement)
                    <li>
                        <input type="checkbox" name="ids[]" value="{{ $announcement->id }}" form="bulk-delete" aria-label="Seç: {{ $announcement->title }}">
                        <div>
                            <a href="{{ route('admin.announcements.show', $announcement) }}"><h2>{{ $announcement->title }}</h2></a>
                            <p>{{ str($announcement->body)->limit(160) }}</p>
                            <p class="fb-ops-meta">
                                <span>{{ $announcement->published_at?->format('d.m.Y H:i') }}</span>
                                <span>{{ $announcement->read_count }}/{{ $announcement->recipients_count }} okudu</span>
                                @include('admin.announcements.push-status')
                            </p>
                        </div>
                        <span class="fb-tag">{{ $announcement->isScheduled() ? 'Planlı' : ($announcement->isExpired() ? 'Süresi doldu' : 'Yayında') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $announcements->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        const boxes = [...document.querySelectorAll('[name="ids[]"]')];
        const selectAll = document.querySelector('[data-select-all]');
        const deleteButton = document.querySelector('#bulk-delete button');
        const refresh = () => {
            const count = boxes.filter((box) => box.checked).length;
            deleteButton.disabled = count === 0;
            deleteButton.textContent = count ? `Seçilenleri sil (${count})` : 'Seçilenleri sil';
            selectAll.checked = count === boxes.length;
        };
        boxes.forEach((box) => box.addEventListener('change', refresh));
        selectAll?.addEventListener('change', () => { boxes.forEach((box) => { box.checked = selectAll.checked; }); refresh(); });
    </script>
@endpush
