@extends('layouts.admin')

@section('title', 'Hata kayıtları · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Hata kayıtları</h1></div></header>
        <dl class="fb-ops-stats">
            @foreach ([['Açık', $openCount], ['Bugün', $todayCount], ['Toplam', $totalCount]] as [$label, $value])<div><dt>{{ $label }}</dt><dd><strong>{{ number_format($value, 0, ',', '.') }}</strong></dd></div>@endforeach
        </dl>
        <form method="GET" class="fb-ops-filter">
            <label class="fb-ops-filter-search"><span>Ara</span><input type="search" name="q" value="{{ request('q') }}" class="fb-input" placeholder="Mesaj, hata sınıfı veya adres"></label>
            <label><span>Durum</span><select name="status" class="fb-input"><option value="">Tümü</option><option value="open" @selected(request('status') === 'open')>Açık</option><option value="resolved" @selected(request('status') === 'resolved')>Çözüldü</option></select></label>
            <button type="submit" class="fb-button">Filtrele</button>
        </form>
        @if ($logs->isEmpty())
            <div class="fb-empty mt-6"><strong>Hata kaydı yok.</strong></div>
        @else
            <ul class="fb-ops-list">
                @foreach ($logs as $log)
                    <li @class(['is-unread' => $log->status === 'open'])>
                        <span class="fb-ops-dot" aria-hidden="true"></span>
                        <div><a href="{{ route('admin.logs.show', $log) }}"><h2>{{ str($log->message)->limit(180) }}</h2></a><p class="fb-ops-meta"><span>{{ class_basename($log->exception) }}</span><span>{{ $log->method }} {{ $log->route_name ?: parse_url((string) $log->url, PHP_URL_PATH) }}</span><span>{{ $log->created_at?->format('d.m.Y H:i') }}</span></p></div>
                        <span class="fb-tag">{{ $log->status === 'open' ? 'Açık' : 'Çözüldü' }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $logs->links() }}</div>
        @endif
        @if ($totalCount > $openCount)
            <form method="POST" action="{{ route('admin.logs.destroy-resolved') }}" class="fb-ops-actions" data-confirm="Çözülmüş tüm hata kayıtları silinsin mi?">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Çözülenleri temizle</button></form>
        @endif
    </div>
@endsection
