@extends('layouts.admin')

@section('title', 'Etkinlik günlüğü · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Etkinlik günlüğü</h1></div></header>
        <form method="GET" class="fb-ops-filter">
            <label class="fb-ops-filter-search"><span>Ara</span><input type="search" name="q" value="{{ request('q') }}" class="fb-input" placeholder="Açıklama, kullanıcı veya IP"></label>
            <label><span>İşlem</span><select name="action" class="fb-input"><option value="">Tümü</option>@foreach ($actions as $action)<option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>@endforeach</select></label>
            <label><span>Başlangıç</span><input type="date" name="from" value="{{ request('from') }}" class="fb-input"></label>
            <label><span>Bitiş</span><input type="date" name="to" value="{{ request('to') }}" class="fb-input"></label>
            <button type="submit" class="fb-button">Filtrele</button>
        </form>
        @if ($logs->isEmpty())
            <div class="fb-empty mt-6"><strong>Kayıt bulunamadı.</strong></div>
        @else
            <div class="fb-ops-table-wrap mt-6"><table class="fb-ops-table">
                <thead><tr><th scope="col">Tarih</th><th scope="col">Açıklama</th><th scope="col">Kullanıcı</th><th scope="col" class="is-optional">İşlem</th><th scope="col" class="is-optional">IP</th></tr></thead>
                <tbody>@foreach ($logs as $log)<tr><td class="is-nowrap">{{ $log->created_at->format('d.m.Y H:i') }}</td><td>{{ $log->description }}</td><td>{{ $log->user?->name ?? 'Sistem' }}</td><td class="is-optional"><code>{{ $log->action }}</code></td><td class="is-optional">{{ $log->ip_address ?? '—' }}</td></tr>@endforeach</tbody>
            </table></div>
            <div class="mt-6">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
